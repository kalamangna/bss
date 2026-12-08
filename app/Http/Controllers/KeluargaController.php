<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKeluargaRequest;
use App\Http\Requests\StoreKeluargaDesilDtsnRequest;
use App\Http\Requests\UpdateKeluargaRequest;
use App\Models\KeluargaDesilDtsn;
use App\Models\Keluarga;
use App\Models\DesilDtsn;
use App\Models\Wilayah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KeluargaController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'lingkungan' => $request->query('lingkungan'),
            'rw' => $request->query('rw'),
            'rt' => $request->query('rt'),
            'status' => null,
        ];

        $query = Keluarga::query()
            ->with('wilayah')
            ->join('wilayah', 'keluarga.wilayah_id', '=', 'wilayah.id')
            ->select('keluarga.*');

        if ($filters['search'] !== '') {
            $search = '%'.$filters['search'].'%';
            $query->where(function ($familyQuery) use ($search) {
                $familyQuery
                    ->where('keluarga.no_kk', 'like', $search)
                    ->orWhere('keluarga.nama_kepala_keluarga', 'like', $search)
                    ->orWhere('wilayah.lingkungan', 'like', $search)
                    ->orWhere('wilayah.rw', 'like', $search)
                    ->orWhere('wilayah.rt', 'like', $search);
            });
        }

        if ($filters['lingkungan']) {
            $query->where('wilayah.lingkungan', $filters['lingkungan']);
        }

        if ($filters['rw']) {
            $query->where('wilayah.rw', $filters['rw']);
        }

        if ($filters['rt']) {
            $query->where('wilayah.rt', $filters['rt']);
        }

        if ($filters['status'] !== null && $filters['status'] !== '') {
            $query->where('keluarga.status_aktif', $filters['status'] === 'aktif');
        }

        $keluarga = $query->orderBy('keluarga.no_kk')->get()->map(function ($item) {
            $item->anggota_count = $item->penduduk()->count();
            return $item;
        });

        $lingkunganOptions = Wilayah::query()
            ->select('lingkungan')
            ->whereNotNull('lingkungan')
            ->where('lingkungan', '!=', '')
            ->distinct()
            ->orderBy('lingkungan')
            ->pluck('lingkungan');

        $rwOptions = Wilayah::query()
            ->when($filters['lingkungan'], fn ($query) => $query->where('lingkungan', $filters['lingkungan']))
            ->select('rw')
            ->whereNotNull('rw')
            ->where('rw', '!=', '')
            ->distinct()
            ->orderBy('rw')
            ->pluck('rw');

        $rtOptions = Wilayah::query()
            ->when($filters['lingkungan'], fn ($query) => $query->where('lingkungan', $filters['lingkungan']))
            ->when($filters['rw'], fn ($query) => $query->where('rw', $filters['rw']))
            ->select('rt')
            ->whereNotNull('rt')
            ->where('rt', '!=', '')
            ->distinct()
            ->orderBy('rt')
            ->pluck('rt');

        return view('keluarga.index', [
            'keluarga' => $keluarga,
            'filters' => $filters,
            'lingkunganOptions' => $lingkunganOptions,
            'rwOptions' => $rwOptions,
            'rtOptions' => $rtOptions,
            'wilayahOptions' => Wilayah::query()
                ->select(['lingkungan', 'rw', 'rt'])
                ->whereNotNull('lingkungan')
                ->where('lingkungan', '!=', '')
                ->whereNotNull('rw')
                ->where('rw', '!=', '')
                ->whereNotNull('rt')
                ->where('rt', '!=', '')
                ->distinct()
                ->orderBy('lingkungan')
                ->orderBy('rw')
                ->orderBy('rt')
                ->get(),
        ]);
    }

    public function desilIndex(Request $request): View
    {
        $tahun = (int) $request->query('tahun', 2026);
        $triwulan = (int) $request->query('triwulan', 3);
        $desil = $request->query('desil');
        $search = trim((string) $request->query('search', ''));

        $query = Keluarga::query()
            ->with([
                'wilayah',
                'desilDtsn' => fn ($desilQuery) => $desilQuery
                    ->where('tahun', $tahun)
                    ->where('triwulan', $triwulan)
                    ->with('desil'),
            ])
            ->join('wilayah', 'keluarga.wilayah_id', '=', 'wilayah.id')
            ->select('keluarga.*');

        if ($search !== '') {
            $value = '%'.$search.'%';
            $query->where(function ($familyQuery) use ($value) {
                $familyQuery
                    ->where('keluarga.no_kk', 'like', $value)
                    ->orWhere('keluarga.nama_kepala_keluarga', 'like', $value)
                    ->orWhere('wilayah.lingkungan', 'like', $value)
                    ->orWhere('wilayah.rw', 'like', $value)
                    ->orWhere('wilayah.rt', 'like', $value);
            });
        }

        $keluarga = $query->orderBy('keluarga.no_kk')->get()->map(function (Keluarga $item) use ($desil) {
            $item->desil_periode = $item->desilDtsn->first();
            return $item;
        });

        if ($desil) {
            $keluarga = $keluarga->filter(fn (Keluarga $item) => (string) $item->desil_periode?->master_desil_dtsn_id === (string) $desil)->values();
        }

        $distribution = collect(range(1, 10))->mapWithKeys(fn (int $nilai) => [
            $nilai => $keluarga->filter(fn (Keluarga $item) => $item->desil_periode?->desil?->nilai === $nilai)->count(),
        ]);

        $periodOptions = KeluargaDesilDtsn::query()
            ->select(['tahun', 'triwulan'])
            ->distinct()
            ->orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->get();
        if (! $periodOptions->contains(fn ($period) => $period->tahun === $tahun && $period->triwulan === $triwulan)) {
            $periodOptions->push((object) ['tahun' => $tahun, 'triwulan' => $triwulan]);
        }

        return view('desil-dtsn.index', [
            'keluarga' => $keluarga,
            'distribution' => $distribution,
            'desilOptions' => DesilDtsn::query()->where('status_aktif', true)->orderBy('nilai')->get(),
            'periodOptions' => $periodOptions,
            'filters' => compact('tahun', 'triwulan', 'desil', 'search'),
        ]);
    }

    public function desilShow(Keluarga $keluarga): View
    {
        return view('desil-dtsn.show', [
            'keluarga' => $keluarga->load(['wilayah', 'desilDtsn.desil', 'desilDtsn.petugas']),
            'desilOptions' => DesilDtsn::query()->where('status_aktif', true)->orderBy('nilai')->get(),
        ]);
    }

    public function create(): View
    {
        return view('keluarga.create', [
            'wilayah' => Wilayah::query()
                ->where('status_aktif', true)
                ->orderBy('lingkungan')
                ->orderBy('rw')
                ->orderBy('rt')
                ->get(),
        ]);
    }

    public function show(Keluarga $keluarga): View
    {
        return view('keluarga.show', [
            'keluarga' => $keluarga->load([
                'wilayah',
                'penduduk',
                'rumah',
                'ekonomiKeluarga',
                'kesehatanKeluarga',
                'penerimaBantuan.jenisBantuan',
                'pendataan',
                'desilDtsn.desil',
            ]),
            'desilOptions' => DesilDtsn::query()->where('status_aktif', true)->orderBy('nilai')->get(),
        ]);
    }

    public function storeDesil(StoreKeluargaDesilDtsnRequest $request, Keluarga $keluarga): RedirectResponse
    {
        $validated = $request->validated();
        $desil = KeluargaDesilDtsn::query()->firstOrNew([
            'keluarga_id' => $keluarga->id,
            'tahun' => $validated['tahun'],
            'triwulan' => $validated['triwulan'],
        ]);
        $desil->fill([
            ...$validated,
            'keluarga_id' => $keluarga->id,
            'ditetapkan_oleh' => Auth::id(),
        ])->save();

        $redirectRoute = $request->input('context') === 'desil' ? 'desil-dtsn.show' : 'keluarga.show';
        $message = $desil->wasRecentlyCreated
            ? 'Desil DTSN keluarga berhasil ditambahkan.'
            : 'Desil DTSN keluarga berhasil diperbarui.';

        return to_route($redirectRoute, $keluarga)->with('success', $message);
    }

    public function edit(Keluarga $keluarga): View
    {
        return view('keluarga.edit', [
            'keluarga' => $keluarga,
            'wilayah' => Wilayah::query()
                ->where('status_aktif', true)
                ->orderBy('lingkungan')
                ->orderBy('rw')
                ->orderBy('rt')
                ->get(),
        ]);
    }

    public function store(StoreKeluargaRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $personData = [
            'kewarganegaraan' => $validated['kewarganegaraan_kepala'] ?? null,
            'nama_ayah' => $validated['nama_ayah_kepala'] ?? null,
            'nama_ibu' => $validated['nama_ibu_kepala'] ?? null,
            'tempat_lahir' => $validated['tempat_lahir_kepala'] ?? null,
            'pendidikan_terakhir' => $validated['pendidikan_terakhir_kepala'] ?? null,
            'status_pendidikan' => $validated['status_pendidikan_kepala'] ?? null,
            'disabilitas' => $validated['disabilitas_kepala'] ?? false,
            'jenis_disabilitas' => $validated['jenis_disabilitas_kepala'] ?? null,
            'memiliki_bpjs' => $validated['memiliki_bpjs_kepala'] ?? false,
            'tinggal_bersama' => $validated['tinggal_bersama_kepala'] ?? true,
        ];
        $familyKeys = [
            'no_kk',
            'nik_kepala_keluarga',
            'nama_kepala_keluarga',
            'tanggal_lahir_kepala',
            'jenis_kelamin_kepala',
            'agama_kepala',
            'status_perkawinan_kepala',
            'pekerjaan_kepala',
            'status_pekerjaan_kepala',
            'penghasilan_kepala',
            'alamat_lengkap',
            'wilayah_id',
            'jumlah_anggota',
            'status_aktif',
        ];
        $keluarga = Keluarga::create(collect($validated)->only($familyKeys)->all());
        $keluarga->syncKepalaKeluargaPenduduk($personData);

        return to_route('keluarga.index')->with('success', 'Data keluarga berhasil ditambahkan.');
    }

    public function update(UpdateKeluargaRequest $request, Keluarga $keluarga): RedirectResponse
    {
        $validated = $request->validated();
        $keluarga->update($validated);
        $keluarga->syncKepalaKeluargaPenduduk([
            'kewarganegaraan' => $validated['kewarganegaraan_kepala'] ?? null,
            'nama_ayah' => $validated['nama_ayah_kepala'] ?? null,
            'nama_ibu' => $validated['nama_ibu_kepala'] ?? null,
            'tempat_lahir' => $validated['tempat_lahir_kepala'] ?? null,
            'pendidikan_terakhir' => $validated['pendidikan_terakhir_kepala'] ?? null,
            'status_pendidikan' => $validated['status_pendidikan_kepala'] ?? null,
            'disabilitas' => $validated['disabilitas_kepala'] ?? false,
            'jenis_disabilitas' => $validated['jenis_disabilitas_kepala'] ?? null,
            'memiliki_bpjs' => $validated['memiliki_bpjs_kepala'] ?? false,
            'tinggal_bersama' => $validated['tinggal_bersama_kepala'] ?? true,
        ]);

        return to_route('keluarga.index')->with('success', 'Data keluarga berhasil diperbarui.');
    }

    public function destroy(Keluarga $keluarga): RedirectResponse
    {
        if ($keluarga->status_aktif) {
            $keluarga->update(['status_aktif' => false]);

            return to_route('keluarga.index')->with('success', 'Data keluarga berhasil dinonaktifkan.');
        }

        DB::transaction(function () use ($keluarga): void {
            $pendudukIds = $keluarga->penduduk()->pluck('id');

            DB::table('dokumen')->where('keluarga_id', $keluarga->id)->delete();
            DB::table('kesehatan_penduduk')->whereIn('penduduk_id', $pendudukIds)->delete();
            DB::table('dokumen')->whereIn('penduduk_id', $pendudukIds)->delete();
            DB::table('penduduk')->whereIn('id', $pendudukIds)->delete();
            DB::table('keluarga_rumah')->where('keluarga_id', $keluarga->id)->delete();
            DB::table('ekonomi_keluarga')->where('keluarga_id', $keluarga->id)->delete();
            DB::table('penerima_bantuan')->where('keluarga_id', $keluarga->id)->delete();
            DB::table('kesehatan_keluarga')->where('keluarga_id', $keluarga->id)->delete();
            DB::table('pendataan')->where('keluarga_id', $keluarga->id)->delete();
            DB::table('keluarga_desil_dtsn')->where('keluarga_id', $keluarga->id)->delete();

            $keluarga->delete();
        });

        return to_route('keluarga.index')->with('success', 'Data keluarga berhasil dihapus permanen.');
    }
}
