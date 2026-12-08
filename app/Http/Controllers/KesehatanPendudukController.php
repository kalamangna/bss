<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKesehatanPendudukRequest;
use App\Http\Requests\UpdateKesehatanPendudukRequest;
use App\Models\KesehatanPenduduk;
use App\Models\Penduduk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KesehatanPendudukController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request('search', ''));
        $healthRecords = KesehatanPenduduk::query()
            ->whereHas('penduduk', function ($query) use ($search): void {
                $query->when($search !== '', function ($query) use ($search): void {
                    $query->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->with('penduduk')
            ->latest()
            ->get();
        $familyFollowupKey = fn (KesehatanPenduduk $record): string => $record->penduduk_id.'-'.$record->kategori_khusus;
        $isAutomaticFamilyFollowup = fn (KesehatanPenduduk $record): bool => $record->keterangan === 'Tindak lanjut dari profil kesehatan keluarga.'
            && in_array($record->kategori_khusus, ['BAYI_BALITA', 'LANSIA'], true);
        $manualFollowupKeys = $healthRecords
            ->filter(fn (KesehatanPenduduk $record): bool => in_array($record->kategori_khusus, ['BAYI_BALITA', 'LANSIA'], true) && ! $isAutomaticFamilyFollowup($record))
            ->mapWithKeys(fn (KesehatanPenduduk $record): array => [$familyFollowupKey($record) => true]);
        $healthHistories = $healthRecords
            ->reject(fn (KesehatanPenduduk $record): bool => $isAutomaticFamilyFollowup($record) && $manualFollowupKeys->has($familyFollowupKey($record)))
            ->unique(function (KesehatanPenduduk $record): string {
                $isFamilyFollowup = $record->keterangan === 'Tindak lanjut dari profil kesehatan keluarga.'
                    && in_array($record->kategori_khusus, ['BAYI_BALITA', 'LANSIA'], true);

                return $isFamilyFollowup
                    ? 'family-followup-'.$record->penduduk_id.'-'.$record->kategori_khusus
                    : 'history-'.$record->id;
            })
            ->values();

        return view('kesehatan-penduduk.index', [
            'kesehatan' => $healthHistories,
            'selectedPenduduk' => old('penduduk_id')
                ? Penduduk::query()->with('keluarga.wilayah')->find(old('penduduk_id'))
                : null,
            'search' => $search,
        ]);
    }

    public function searchResidents(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));

        if (mb_strlen($search) < 2) {
            return response()->json(['data' => []]);
        }

        $residents = Penduduk::query()
            ->where('status_aktif', true)
            ->where(function ($query) use ($search): void {
                $query->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            })
            ->with('keluarga.wilayah')
            ->orderBy('nama_lengkap')
            ->limit(20)
            ->get();

        return response()->json([
            'data' => $residents->map(fn (Penduduk $resident): array => [
                'id' => $resident->id,
                'name' => $resident->nama_lengkap,
                'nik' => $resident->nik,
                'age' => $resident->tanggal_lahir?->age,
                'gender' => strtolower(trim((string) $resident->jenis_kelamin)),
                'label' => implode(' · ', array_filter([
                    $resident->nama_lengkap.' - '.$resident->nik,
                    $resident->keluarga?->no_kk ? 'KK '.$resident->keluarga->no_kk : null,
                    $resident->keluarga?->wilayah
                        ? $resident->keluarga->wilayah->lingkungan.', RW '.$resident->keluarga->wilayah->rw.', RT '.$resident->keluarga->wilayah->rt
                        : null,
                ])),
            ]),
        ]);
    }

    public function show(KesehatanPenduduk $kesehatanPenduduk): View
    {
        return view('kesehatan-penduduk.show', [
            'kesehatan' => $kesehatanPenduduk->load('penduduk.keluarga.wilayah'),
            'search' => trim((string) request('search', '')),
        ]);
    }

    public function edit(KesehatanPenduduk $kesehatanPenduduk): View
    {
        return view('kesehatan-penduduk.edit', [
            'kesehatan' => $kesehatanPenduduk->load('penduduk'),
            'search' => trim((string) request('search', '')),
        ]);
    }

    public function store(StoreKesehatanPendudukRequest $request): RedirectResponse
    {
        KesehatanPenduduk::create($request->validated());

        return to_route('kesehatan-penduduk.index')->with('success', 'Riwayat kesehatan penduduk berhasil ditambahkan.');
    }

    public function update(UpdateKesehatanPendudukRequest $request, KesehatanPenduduk $kesehatanPenduduk): RedirectResponse
    {
        $data = $request->validated();
        $category = $data['kategori_khusus'] ?? null;

        if ($category !== 'IBU_HAMIL') {
            $data = array_merge($data, [
                'status_kehamilan' => null,
                'usia_kehamilan' => null,
                'pemeriksaan_kehamilan' => null,
                'tempat_pemeriksaan' => null,
            ]);
        }

        if ($category !== 'BAYI_BALITA') {
            $data['indikasi_stunting'] = false;
        }

        $kesehatanPenduduk->update($data);
        $search = trim((string) $request->input('search', ''));

        return to_route('kesehatan-penduduk.show', array_filter([
            'kesehatanPenduduk' => $kesehatanPenduduk,
            'search' => $search ?: null,
        ]))->with('success', 'Riwayat kesehatan penduduk berhasil diperbarui.');
    }
}
