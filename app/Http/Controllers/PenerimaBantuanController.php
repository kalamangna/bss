<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenerimaBantuanRequest;
use App\Http\Requests\UpdatePenerimaBantuanRequest;
use App\Models\JenisBantuan;
use App\Models\Keluarga;
use App\Models\PenerimaBantuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenerimaBantuanController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request('search', ''));

        return view('penerima-bantuan.index', [
            'penerima' => PenerimaBantuan::query()
                ->when($search !== '', function ($query) use ($search): void {
                    $query->whereHas('keluarga', function ($query) use ($search): void {
                        $query->where('no_kk', 'like', "%{$search}%")
                            ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%");
                    });
                })
                ->with(['keluarga', 'jenisBantuan'])
                ->latest()
                ->get()
                ->groupBy('keluarga_id')
                ->map(function ($recipients) {
                    $primary = $recipients->first();
                    $benefitNames = $recipients
                        ->pluck('jenisBantuan.nama_bantuan')
                        ->filter()
                        ->unique()
                        ->implode(' / ');
                    $primary->jenisBantuan->nama_bantuan = $benefitNames;

                    return $primary;
                })
                ->values(),
            'search' => $search,
            'keluarga' => Keluarga::query()->where('status_aktif', true)->orderBy('no_kk')->get(),
            'jenisBantuan' => JenisBantuan::query()->where('status_aktif', true)->orderBy('nama_bantuan')->get(),
        ]);
    }

    public function store(StorePenerimaBantuanRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $benefitIds = $validated['bantuan_ids'] ?? [$validated['jenis_bantuan_id']];
        unset($validated['bantuan_ids']);

        foreach ($benefitIds as $benefitId) {
            PenerimaBantuan::create([
                ...$validated,
                'jenis_bantuan_id' => $benefitId,
            ]);
        }

        return to_route('penerima-bantuan.index')->with('success', 'Penerima bantuan berhasil ditambahkan.');
    }

    public function edit(PenerimaBantuan $penerimaBantuan): View
    {
        $penerimaBantuan->load(['keluarga', 'jenisBantuan']);

        return view('penerima-bantuan.edit', [
            'penerima' => $penerimaBantuan,
            'activeBenefitIds' => PenerimaBantuan::query()
                ->where('keluarga_id', $penerimaBantuan->keluarga_id)
                ->where('status', 'AKTIF')
                ->pluck('jenis_bantuan_id')
                ->all(),
            'keluarga' => Keluarga::query()->where('status_aktif', true)->orderBy('no_kk')->get(),
            'jenisBantuan' => JenisBantuan::query()->where('status_aktif', true)->orderBy('nama_bantuan')->get(),
        ]);
    }

    public function update(UpdatePenerimaBantuanRequest $request, PenerimaBantuan $penerimaBantuan): RedirectResponse
    {
        $validated = $request->validated();
        $benefitIds = $validated['bantuan_ids'] ?? [$validated['jenis_bantuan_id']];
        unset($validated['bantuan_ids']);

        DB::transaction(function () use ($penerimaBantuan, $validated, $benefitIds): void {
            $penerimaBantuan->update([
                ...$validated,
                'jenis_bantuan_id' => $benefitIds[0],
            ]);

            foreach (array_slice($benefitIds, 1) as $benefitId) {
                PenerimaBantuan::firstOrCreate(
                    [
                        'keluarga_id' => $validated['keluarga_id'],
                        'jenis_bantuan_id' => $benefitId,
                        'status' => $validated['status'],
                    ],
                    collect($validated)->except('jenis_bantuan_id')->all(),
                );
            }
        });

        return to_route('penerima-bantuan.index')->with('success', 'Penerima bantuan berhasil diperbarui.');
    }

    public function destroy(PenerimaBantuan $penerimaBantuan): RedirectResponse
    {
        $penerimaBantuan->delete();

        return to_route('penerima-bantuan.index')->with('success', 'Data penerima bantuan berhasil dihapus.');
    }
}
