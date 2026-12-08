<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEkonomiKeluargaRequest;
use App\Http\Requests\UpdateEkonomiKeluargaRequest;
use App\Models\EkonomiKeluarga;
use App\Models\Keluarga;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EkonomiKeluargaController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request('search', ''));

        return view('ekonomi-keluarga.index', [
            'ekonomi' => EkonomiKeluarga::query()
                ->when($search !== '', function ($query) use ($search): void {
                    $query->whereHas('keluarga', function ($query) use ($search): void {
                        $query->where('no_kk', 'like', "%{$search}%")
                            ->orWhere('nik_kepala_keluarga', 'like', "%{$search}%")
                            ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%")
                            ->orWhereHas('penduduk', function ($query) use ($search): void {
                                $query->where('nik', 'like', "%{$search}%")
                                    ->orWhere('nama_lengkap', 'like', "%{$search}%");
                            });
                    });
                })
                ->with('keluarga')
                ->latest()
                ->get(),
            'search' => $search,
            'keluarga' => Keluarga::query()
                ->where('status_aktif', true)
                ->whereDoesntHave('ekonomiKeluarga')
                ->orderBy('no_kk')
                ->get(),
        ]);
    }

    public function show(EkonomiKeluarga $ekonomiKeluarga): View
    {
        return view('ekonomi-keluarga.show', [
            'ekonomi' => $ekonomiKeluarga->load('keluarga.wilayah'),
        ]);
    }

    public function edit(EkonomiKeluarga $ekonomiKeluarga): View
    {
        return view('ekonomi-keluarga.edit', [
            'ekonomi' => $ekonomiKeluarga->load('keluarga.wilayah'),
        ]);
    }

    public function store(StoreEkonomiKeluargaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (EkonomiKeluarga::query()->where('keluarga_id', $data['keluarga_id'])->exists()) {
            return back()
                ->withErrors(['keluarga_id' => 'Keluarga tersebut sudah memiliki data ekonomi.'])
                ->withInput();
        }

        EkonomiKeluarga::create($data);

        return to_route('ekonomi-keluarga.index')->with('success', 'Data ekonomi keluarga berhasil ditambahkan.');
    }

    public function update(UpdateEkonomiKeluargaRequest $request, EkonomiKeluarga $ekonomiKeluarga): RedirectResponse
    {
        $ekonomiKeluarga->update($request->validated());

        return to_route('ekonomi-keluarga.show', $ekonomiKeluarga)->with('success', 'Data ekonomi keluarga berhasil diperbarui.');
    }
}
