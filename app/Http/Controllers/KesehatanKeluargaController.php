<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKesehatanKeluargaRequest;
use App\Http\Requests\UpdateKesehatanKeluargaRequest;
use App\Models\Keluarga;
use App\Models\KesehatanKeluarga;
use App\Models\KesehatanPenduduk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KesehatanKeluargaController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request('search', ''));
        $healthProfiles = KesehatanKeluarga::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('keluarga', function ($query) use ($search): void {
                    $query->where('nik_kepala_keluarga', 'like', "%{$search}%")
                        ->orWhere('no_kk', 'like', "%{$search}%")
                        ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%");
                });
            })
            ->with(['keluarga.penduduk' => fn ($query) => $query->where('status_aktif', true)->with('kesehatan')])
            ->latest()
            ->get();
        $healthProfiles->each(fn (KesehatanKeluarga $profile) => $this->setResidentCounts($profile));

        return view('kesehatan-keluarga.index', [
            'kesehatan' => $healthProfiles,
            'search' => $search,
            'keluarga' => Keluarga::query()->with('penduduk')->where('status_aktif', true)->whereDoesntHave('kesehatanKeluarga')->orderBy('no_kk')->get(),
        ]);
    }

    public function show(KesehatanKeluarga $kesehatanKeluarga): View
    {
        $kesehatanKeluarga->load([
            'keluarga.wilayah',
            'keluarga.penduduk' => fn ($query) => $query->where('status_aktif', true)->with('kesehatan'),
        ]);
        $this->setResidentCounts($kesehatanKeluarga);

        return view('kesehatan-keluarga.show', [
            'kesehatan' => $kesehatanKeluarga,
        ]);
    }

    public function edit(KesehatanKeluarga $kesehatanKeluarga): View
    {
        return view('kesehatan-keluarga.edit', [
            'kesehatan' => $kesehatanKeluarga->load('keluarga.wilayah', 'keluarga.penduduk.kesehatan'),
        ]);
    }

    public function store(StoreKesehatanKeluargaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (KesehatanKeluarga::query()->where('keluarga_id', $data['keluarga_id'])->exists()) {
            return back()->withErrors(['keluarga_id' => 'Keluarga tersebut sudah memiliki data kesehatan keluarga.'])->withInput();
        }

        $familyHealthData = collect($data)->only([
            'keluarga_id',
            'ada_bayi_balita',
            'terdata_posyandu',
            'rutin_posyandu',
            'ada_ibu_hamil',
            'butuh_pendampingan',
            'ada_lansia',
            'kondisi_lansia',
        ])->all();

        DB::transaction(function () use ($familyHealthData, $data): void {
            KesehatanKeluarga::create($familyHealthData);

            $this->createIndividualFollowups($data);
        });

        return to_route('kesehatan-keluarga.index')->with('success', 'Data kesehatan keluarga berhasil ditambahkan.');
    }

    public function update(UpdateKesehatanKeluargaRequest $request, KesehatanKeluarga $kesehatanKeluarga): RedirectResponse
    {
        $data = $request->validated();
        $familyHealthData = collect($data)->only([
            'ada_bayi_balita',
            'terdata_posyandu',
            'rutin_posyandu',
            'ada_ibu_hamil',
            'butuh_pendampingan',
            'ada_lansia',
            'kondisi_lansia',
        ])->all();

        DB::transaction(function () use ($kesehatanKeluarga, $familyHealthData, $data): void {
            $kesehatanKeluarga->update($familyHealthData);
            $this->createIndividualFollowups($data, true);
        });

        return to_route('kesehatan-keluarga.show', $kesehatanKeluarga)->with('success', 'Profil kesehatan keluarga berhasil diperbarui.');
    }

    private function createIndividualFollowups(array $data, bool $updating = false): void
    {
        foreach (array_unique($data['bayi_balita_penduduk_ids'] ?? []) as $pendudukId) {
            KesehatanPenduduk::firstOrCreate(
                ['penduduk_id' => $pendudukId, 'kategori_khusus' => 'BAYI_BALITA'],
                ['keterangan' => 'Tindak lanjut dari profil kesehatan keluarga.'],
            );
        }

        foreach (array_unique($data['lansia_penduduk_ids'] ?? []) as $pendudukId) {
            KesehatanPenduduk::firstOrCreate(
                ['penduduk_id' => $pendudukId, 'kategori_khusus' => 'LANSIA'],
                ['keterangan' => 'Tindak lanjut dari profil kesehatan keluarga.'],
            );
        }

        foreach ($data['ibu_hamil_followups'] ?? [] as $followup) {
            $followupData = [
                'penduduk_id' => $followup['penduduk_id'],
                'kategori_khusus' => 'IBU_HAMIL',
                'status_kehamilan' => 'HAMIL',
                'usia_kehamilan' => $followup['usia_kehamilan'] ?? null,
                'pemeriksaan_kehamilan' => $followup['pemeriksaan_kehamilan'] ?? null,
                'tempat_pemeriksaan' => $followup['tempat_pemeriksaan'] ?? null,
                'keterangan' => 'Tindak lanjut dari profil kesehatan keluarga.',
            ];

            if ($updating && ! empty($followup['record_id'])) {
                $record = KesehatanPenduduk::query()
                    ->whereKey($followup['record_id'])
                    ->where('penduduk_id', $followup['penduduk_id'])
                    ->first();

                if (! $record) {
                    abort(422, 'Tindak lanjut kehamilan tidak sesuai dengan penduduk yang dipilih.');
                }

                $record->update($followupData);
                continue;
            }

            KesehatanPenduduk::create($followupData);
        }
    }

    private function setResidentCounts(KesehatanKeluarga $profile): void
    {
        $residents = $profile->keluarga->penduduk;
        $profile->setAttribute('bayi_balita_count', $residents
            ->filter(fn ($resident) => $resident->tanggal_lahir && $resident->tanggal_lahir->diffInMonths(now()) <= 60)
            ->count());
        $profile->setAttribute('ibu_hamil_count', $residents
            ->filter(fn ($resident) => $resident->kesehatan->contains(fn ($record) =>
                $record->kategori_khusus === 'IBU_HAMIL' && strtoupper((string) $record->status_kehamilan) === 'HAMIL'))
            ->count());
        $profile->setAttribute('lansia_count', $residents
            ->filter(fn ($resident) => ($resident->tanggal_lahir?->age ?? 0) >= 60)
            ->count());
    }
}
