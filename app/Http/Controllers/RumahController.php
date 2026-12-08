<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRumahRequest;
use App\Http\Requests\UpdateRumahRequest;
use App\Models\Keluarga;
use App\Models\Rumah;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RumahController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request('search', ''));

        return view('rumah.index', [
            'rumah' => Rumah::query()
                ->whereHas('keluarga')
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($query) use ($search): void {
                        $query->whereHas('keluarga', function ($query) use ($search): void {
                            $query->where('no_kk', 'like', "%{$search}%")
                                ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%")
                                ->orWhereHas('penduduk', function ($query) use ($search): void {
                                    $query->where('nik', 'like', "%{$search}%")
                                        ->orWhere('nama_lengkap', 'like', "%{$search}%");
                                });
                        });
                    });
                })
                ->withCount('keluarga')
                ->with('keluarga.penduduk')
                ->latest()
                ->get(),
            'search' => $search,
            'keluarga' => Keluarga::query()
                ->where('status_aktif', true)
                ->orderBy('no_kk')
                ->get(),
        ]);
    }

    public function show(Rumah $rumah): View
    {
        return view('rumah.show', [
            'rumah' => $rumah->load('keluarga.wilayah', 'keluarga.penduduk'),
        ]);
    }

    public function edit(Rumah $rumah): View
    {
        return view('rumah.edit', [
            'rumah' => $rumah->load('keluarga.wilayah'),
            'keluarga' => Keluarga::query()
                ->where('status_aktif', true)
                ->orderBy('no_kk')
                ->get(),
        ]);
    }

    public function store(StoreRumahRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $keluargaIds = $data['keluarga_ids'] ?? [];
        unset($data['keluarga_ids']);

        foreach (['foto_tampak_depan', 'foto_tampak_samping', 'foto_tampak_dalam'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('rumah', 'public');
            }
        }

        $rumah = Rumah::create($data);
        $rumah->keluarga()->sync($keluargaIds);

        return to_route('rumah.index')->with('success', 'Data rumah berhasil ditambahkan.');
    }

    public function update(UpdateRumahRequest $request, Rumah $rumah): RedirectResponse
    {
        $data = $request->validated();
        $keluargaIds = $data['keluarga_ids'] ?? [];
        unset($data['keluarga_ids']);

        foreach (['foto_tampak_depan', 'foto_tampak_samping', 'foto_tampak_dalam'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('rumah', 'public');
            }
        }

        $rumah->update($data);
        $rumah->keluarga()->sync($keluargaIds);

        return to_route('rumah.show', $rumah)->with('success', 'Data rumah berhasil diperbarui.');
    }

    public function destroy(Rumah $rumah): RedirectResponse
    {
        $rumah->keluarga()->detach();
        $rumah->delete();

        return to_route('rumah.index')->with('success', 'Data rumah berhasil dihapus.');
    }

}
