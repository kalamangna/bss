<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendudukRequest;
use App\Http\Requests\UpdatePendudukRequest;
use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\Wilayah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendudukController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $agama = trim((string) $request->query('agama', ''));
        $statusPerkawinan = trim((string) $request->query('status_perkawinan', ''));
        $jenisKelamin = trim((string) $request->query('jenis_kelamin', ''));
        $ageMin = $request->has('age_min') ? $request->integer('age_min') : null;
        $ageMax = $request->has('age_max') ? $request->integer('age_max') : null;
        $ageUnknown = $request->boolean('age_unknown');
        $agamaUnknown = $request->boolean('agama_unknown');
        $statusPerkawinanUnknown = $request->boolean('status_perkawinan_unknown');
        $jenisKelaminUnknown = $request->boolean('jenis_kelamin_unknown');
        $statusAktif = $request->boolean('status_aktif');
        $families = Keluarga::query()->with('penduduk')->get();

        foreach ($families as $family) {
            if (blank($family->nik_kepala_keluarga) || blank($family->nama_kepala_keluarga)) {
                continue;
            }

            $hasHead = $family->penduduk()->where('hubungan_keluarga', 'Kepala Keluarga')->exists();

            if (! $hasHead) {
                $family->penduduk()->create([
                    'keluarga_id' => $family->id,
                    'nik' => $family->nik_kepala_keluarga,
                    'nama_lengkap' => $family->nama_kepala_keluarga,
                    'hubungan_keluarga' => 'Kepala Keluarga',
                    'jenis_kelamin' => $family->jenis_kelamin_kepala,
                    'tanggal_lahir' => $family->tanggal_lahir_kepala,
                    'agama' => $family->agama_kepala,
                    'status_perkawinan' => $family->status_perkawinan_kepala,
                    'pekerjaan_utama' => $family->pekerjaan_kepala,
                    'status_pekerjaan' => $family->status_pekerjaan_kepala,
                    'status_aktif' => $family->status_aktif,
                ]);
            }
        }

        return view('penduduk.index', [
            'penduduk' => Penduduk::query()
                ->with('keluarga')
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($query) use ($search): void {
                        $query->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhereHas('keluarga', function ($familyQuery) use ($search): void {
                                $familyQuery->where('no_kk', 'like', "%{$search}%");
                            });
                    });
                })
                ->when($agama !== '', fn ($query) => $query->where('agama', $agama))
                ->when($statusPerkawinan !== '', fn ($query) => $query->where('status_perkawinan', $statusPerkawinan))
                ->when($jenisKelamin !== '', fn ($query) => $query->where('jenis_kelamin', $jenisKelamin))
                ->when($ageMin !== null, fn ($query) => $query->whereDate('tanggal_lahir', '<=', now()->subYears($ageMin)))
                ->when($ageMax !== null, fn ($query) => $query->whereDate('tanggal_lahir', '>', now()->subYears($ageMax + 1)))
                ->when($ageUnknown, fn ($query) => $query->whereNull('tanggal_lahir'))
                ->when($agamaUnknown, fn ($query) => $query->where(fn ($query) => $query->whereNull('agama')->orWhere('agama', '')))
                ->when($statusPerkawinanUnknown, fn ($query) => $query->where(fn ($query) => $query->whereNull('status_perkawinan')->orWhere('status_perkawinan', '')))
                ->when($jenisKelaminUnknown, fn ($query) => $query->where(fn ($query) => $query->whereNull('jenis_kelamin')->orWhere('jenis_kelamin', '')))
                ->when($statusAktif, fn ($query) => $query->where('status_aktif', true))
                ->orderBy('nama_lengkap')
                ->get(),
            'keluarga' => Keluarga::query()
                ->where('status_aktif', true)
                ->orderBy('no_kk')
                ->get(),
            'search' => $search,
            'activeFilters' => array_filter([
                'agama' => $agama,
                'status_perkawinan' => $statusPerkawinan,
                'jenis_kelamin' => $jenisKelamin,
                'age_min' => $ageMin,
                'age_max' => $ageMax,
                'age_unknown' => $ageUnknown ? 'Tidak diketahui' : null,
                'agama_unknown' => $agamaUnknown ? 'Tidak diketahui' : null,
                'status_perkawinan_unknown' => $statusPerkawinanUnknown ? 'Tidak diketahui' : null,
                'jenis_kelamin_unknown' => $jenisKelaminUnknown ? 'Tidak diketahui' : null,
                'status_aktif' => $statusAktif ? 'Aktif' : null,
            ], fn ($value) => $value !== '' && $value !== null),
        ]);
    }

    public function map(Request $request): View
    {
        $penduduk = Penduduk::query()
            ->where('status_aktif', true)
            ->with(['keluarga.wilayah', 'keluarga.rumah', 'kesehatan'])
            ->orderBy('nama_lengkap')
            ->get();
        $canViewFullNik = in_array($request->user()?->role?->name, ['SUPER ADMIN', 'ADMIN'], true);

        $mapPoints = $penduduk->flatMap(function (Penduduk $person) use ($canViewFullNik): array {
            $family = $person->keluarga;
            $houses = $family?->rumah
                ->filter(fn ($house) => $house->latitude !== null && $house->longitude !== null)
                ->values();
            if ($houses === null || $houses->isEmpty()) {
                $houses = collect([null]);
            }
            $nik = (string) ($person->nik ?: '-');
            $noKk = (string) ($family?->no_kk ?: '-');
            $age = $person->tanggal_lahir?->age;
            $latestHealth = $person->kesehatan->sortByDesc('id')->first();
            $healthText = strtolower(trim(implode(' ', array_filter([
                $latestHealth?->kategori_khusus,
                $latestHealth?->status_kehamilan,
            ]))));
            $categories = match (true) {
                $age !== null && $age <= 5 => ['Bayi/Balita'],
                $age !== null && $age >= 60 => ['Lansia'],
                $age !== null && $age >= 18 => ['Dewasa'],
                default => [],
            };
            if (str_contains($healthText, 'hamil')) {
                $categories[] = 'Ibu Hamil';
            }

            return $houses->map(function ($house) use ($person, $family, $canViewFullNik, $nik, $noKk, $categories): array {
                return [
                    'id' => $person->id,
                    'name' => $person->nama_lengkap ?: 'Tanpa nama',
                    'nik' => $canViewFullNik || $nik === '-' ? $nik : substr($nik, 0, 4).'********'.substr($nik, -4),
                    'noKk' => $canViewFullNik || $noKk === '-' ? $noKk : substr($noKk, 0, 4).'********'.substr($noKk, -4),
                    'noKkSearchable' => $canViewFullNik ? $noKk : null,
                    'categories' => array_values(array_unique($categories)),
                    'gender' => $person->jenis_kelamin ?: 'Belum diisi',
                    'age' => $person->usiaLabel() ?: 'Belum diketahui',
                    'environment' => $family?->wilayah?->lingkungan ?: 'Belum diisi',
                    'rt' => $family?->wilayah?->rt ?: '-',
                    'rw' => $family?->wilayah?->rw ?: '-',
                    'locationStatus' => $house ? 'Sudah memiliki lokasi' : 'Belum memiliki lokasi',
                    'relationship' => $person->hubungan_keluarga ?: 'Belum diisi',
                    'latitude' => $house?->latitude !== null ? (float) $house->latitude : null,
                    'longitude' => $house?->longitude !== null ? (float) $house->longitude : null,
                    'housePhoto' => $house?->foto_tampak_depan ? url('storage/'.ltrim($house->foto_tampak_depan, '/')) : null,
                    'houseId' => $house?->id,
                    'houseDetailUrl' => $house ? route('rumah.show', $house) : null,
                    'familyId' => $family?->id,
                    'familyName' => $family?->nama_kepala_keluarga ?: 'Keluarga tanpa nama',
                    'mapProfileUrl' => route('penduduk.map-profile', $person),
                ];
            })->all();
        })->values();

        $wilayahFilters = collect(config('map-references.areas'))
            ->groupBy('environment')
            ->map(fn ($environmentRows) => $environmentRows
                ->groupBy('rw')
                ->map(fn ($rwRows) => $rwRows->pluck('rt')->unique()->sort()->values())
                ->sortKeys())
            ->sortKeys();

        Wilayah::query()
            ->where('status_aktif', true)
            ->get(['lingkungan', 'rw', 'rt'])
            ->each(function (Wilayah $wilayah) use ($wilayahFilters): void {
                $environment = strtoupper(trim((string) $wilayah->lingkungan));
                $environment = preg_replace('/^LINGKUNGAN\s+/i', '', $environment) ?? $environment;
                $rw = str_pad((string) ((int) $wilayah->rw), 3, '0', STR_PAD_LEFT);
                $rt = str_pad((string) ((int) $wilayah->rt), 3, '0', STR_PAD_LEFT);
                $rwRows = $wilayahFilters->get($environment, collect());
                $rtValues = $rwRows->get($rw, collect())->push($rt)->unique()->sort()->values();
                $rwRows->put($rw, $rtValues);
                $wilayahFilters->put($environment, $rwRows->sortKeys());
            });

        return view('penduduk.map', [
            'mapPoints' => $mapPoints,
            'totalResidents' => $penduduk->count(),
            'locatedResidents' => $mapPoints->filter(fn (array $point) => $point['latitude'] !== null && $point['longitude'] !== null)
                ->map(fn (array $point) => $point['latitude'].','.$point['longitude'])
                ->unique()
                ->count(),
            'lingkunganOptions' => $wilayahFilters->keys()->values(),
            'wilayahFilters' => $wilayahFilters,
        ]);
    }

    public function mapProfile(Request $request, Penduduk $penduduk): View
    {
        return view('penduduk.map-profile', [
            'penduduk' => $penduduk->load([
                'keluarga.wilayah',
                'keluarga.rumah',
                'keluarga.ekonomiKeluarga',
                'kesehatan',
                'dokumen',
            ]),
            'canViewFullNik' => in_array($request->user()?->role?->name, ['SUPER ADMIN', 'ADMIN'], true),
        ]);
    }

    public function create(): View
    {
        return view('penduduk.create', [
            'keluarga' => Keluarga::query()
                ->where('status_aktif', true)
                ->orderBy('no_kk')
                ->get(),
        ]);
    }

    public function show(Penduduk $penduduk): View
    {
        return view('penduduk.show', [
            'penduduk' => $penduduk->load(['keluarga.wilayah', 'keluarga.rumah', 'kesehatan', 'dokumen']),
        ]);
    }

    public function edit(Penduduk $penduduk): View
    {
        $penduduk->load(['keluarga.wilayah']);

        return view('penduduk.edit', [
            'penduduk' => $penduduk,
            'keluarga' => Keluarga::query()
                ->with('wilayah')
                ->where('status_aktif', true)
                ->orderBy('no_kk')
                ->get(),
            'lingkunganOptions' => \App\Models\Wilayah::query()
                ->select('lingkungan')
                ->whereNotNull('lingkungan')
                ->where('lingkungan', '!=', '')
                ->distinct()
                ->orderBy('lingkungan')
                ->pluck('lingkungan'),
            'rwOptions' => \App\Models\Wilayah::query()
                ->select('rw')
                ->whereNotNull('rw')
                ->where('rw', '!=', '')
                ->distinct()
                ->orderBy('rw')
                ->pluck('rw'),
            'rtOptions' => \App\Models\Wilayah::query()
                ->select('rt')
                ->whereNotNull('rt')
                ->where('rt', '!=', '')
                ->distinct()
                ->orderBy('rt')
                ->pluck('rt'),
            'selectedValues' => [
                'hubungan_keluarga' => old('hubungan_keluarga', $penduduk->hubungan_keluarga),
                'jenis_kelamin' => old('jenis_kelamin', $penduduk->jenis_kelamin ?? $penduduk->keluarga?->jenis_kelamin_kepala),
                'agama' => old('agama', $penduduk->agama ?? $penduduk->keluarga?->agama_kepala),
                'status_perkawinan' => old('status_perkawinan', $penduduk->status_perkawinan ?? $penduduk->keluarga?->status_perkawinan_kepala),
                'pendidikan_terakhir' => old('pendidikan_terakhir', $penduduk->pendidikan_terakhir),
                'status_pendidikan' => old('status_pendidikan', $penduduk->status_pendidikan),
                'lingkungan' => old('lingkungan', $penduduk->keluarga?->wilayah?->lingkungan),
                'rw' => old('rw', $penduduk->keluarga?->wilayah?->rw),
                'rt' => old('rt', $penduduk->keluarga?->wilayah?->rt),
            ],
        ]);
    }

    public function store(StorePendudukRequest $request): RedirectResponse
    {
        Penduduk::create($request->validated());

        return to_route('penduduk.index')->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    public function update(UpdatePendudukRequest $request, Penduduk $penduduk): RedirectResponse
    {
        $validated = $request->validated();
        $penduduk->update($validated);

        $keluargaId = $request->input('keluarga_id', $penduduk->keluarga_id);
        $keluarga = Keluarga::findOrFail($keluargaId);
        $keluarga->update([
            'alamat_lengkap' => $request->input('alamat_lengkap'),
        ]);

        return to_route('penduduk.index')->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function destroy(Penduduk $penduduk): RedirectResponse
    {
        if ($penduduk->keluarga?->status_aktif !== false) {
            return back()->withErrors(['penduduk' => 'Penduduk hanya dapat dihapus jika kartu keluarganya tidak aktif.']);
        }

        if ($penduduk->kesehatan()->exists() || $penduduk->dokumen()->exists()) {
            return back()->withErrors(['penduduk' => 'Penduduk tidak dapat dihapus karena masih memiliki histori kesehatan atau dokumen.']);
        }

        $penduduk->delete();

        return to_route('penduduk.index')->with('success', 'Data penduduk berhasil dihapus.');
    }
}
