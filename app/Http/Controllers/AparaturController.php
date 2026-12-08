<?php

namespace App\Http\Controllers;

use App\Models\Aparatur;
use App\Models\Jabatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Illuminate\View\View;
use Illuminate\Pagination\LengthAwarePaginator;

class AparaturController extends Controller
{
    public function index(): View
    {
        $jabatans = Jabatan::query()
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get(['id', 'nama', 'parent_id', 'urutan'])
            ->groupBy(fn (Jabatan $jabatan) => $jabatan->parent_id ?? 0);
        $jabatanOrder = [];
        $nextOrder = 0;
        $addPositionOrder = function (int $parentId) use (&$addPositionOrder, &$jabatanOrder, &$nextOrder, $jabatans): void {
            foreach ($jabatans->get($parentId, collect()) as $jabatan) {
                $jabatanOrder[$jabatan->id] = $nextOrder++;
                $addPositionOrder($jabatan->id);
            }
        };
        $addPositionOrder(0);

        $orderedAparatur = Aparatur::query()
            ->with('jabatan')
            ->get()
            ->sortBy(fn (Aparatur $pejabat): array => [
                $jabatanOrder[$pejabat->jabatan_id] ?? PHP_INT_MAX,
                $pejabat->urutan,
                $pejabat->nama_lengkap,
            ])
            ->values();
        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;

        return view('aparatur.index', [
            'aparatur' => new LengthAwarePaginator(
                $orderedAparatur->forPage($page, $perPage)->values(),
                $orderedAparatur->count(),
                $perPage,
                $page,
                [
                    'path' => request()->url(),
                    'query' => request()->query(),
                ],
            ),
        ]);
    }

    public function show(Aparatur $aparatur): View
    {
        return view('aparatur.show', [
            'aparatur' => $aparatur->load('jabatan'),
        ]);
    }

    public function create(): View
    {
        return view('aparatur.create', [
            'jabatans' => $this->availableJabatans(),
        ]);
    }

    public function edit(Aparatur $aparatur): View
    {
        return view('aparatur.edit', [
            'aparatur' => $aparatur,
            'jabatans' => $this->availableJabatans(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $foto = $data['foto'] ?? null;
        unset($data['foto']);

        if ($foto) {
            $data['foto_path'] = $foto->store('aparatur', 'public');
        }

        Aparatur::create($data);

        return to_route('aparatur.index')->with('success', 'Data aparatur berhasil ditambahkan.');
    }

    public function update(Request $request, Aparatur $aparatur): RedirectResponse
    {
        $data = $this->validatedData($request);
        $foto = $data['foto'] ?? null;
        unset($data['foto']);

        if ($foto) {
            $previousPhoto = $aparatur->foto_path;
            $data['foto_path'] = $foto->store('aparatur', 'public');
        }

        $aparatur->update($data);

        if ($foto && $previousPhoto) {
            Storage::disk('public')->delete($previousPhoto);
        }

        return to_route('aparatur.show', $aparatur)->with('success', 'Data aparatur berhasil diperbarui.');
    }

    public function destroy(Aparatur $aparatur): RedirectResponse
    {
        $photoPath = $aparatur->foto_path;
        $aparatur->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return to_route('aparatur.index')->with('success', 'Data aparatur berhasil dihapus.');
    }

    private function availableJabatans()
    {
        return Jabatan::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:30', $this->uniqueNipRule($request)],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'agama' => ['nullable', 'string', 'max:50'],
            'pendidikan_terakhir' => ['nullable', 'string', 'max:100'],
            'pangkat_golongan' => ['nullable', 'string', 'max:100'],
            'nomor_sk_pengangkatan' => ['nullable', 'string', 'max:255'],
            'nomor_sk_pemberhentian' => ['nullable', 'string', 'max:255'],
            'jabatan_id' => [
                'required',
                'integer',
                Rule::exists('jabatans', 'id')->where('status_aktif', true),
            ],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['required', 'integer', 'min:0', 'max:65535'],
            'status_aktif' => ['required', 'boolean'],
        ]);
    }

    private function uniqueNipRule(Request $request): Unique
    {
        $rule = Rule::unique('aparatur', 'nip');

        if ($request->route('aparatur') instanceof Aparatur) {
            $rule->ignore($request->route('aparatur')->id);
        }

        return $rule;
    }
}
