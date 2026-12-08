<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJenisBantuanRequest;
use App\Http\Requests\UpdateJenisBantuanRequest;
use App\Models\JenisBantuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JenisBantuanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        return view('jenis-bantuan.index', [
            'jenisBantuan' => JenisBantuan::query()
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($query) use ($search): void {
                        $query->where('nama_bantuan', 'like', "%{$search}%")
                            ->orWhere('sumber_bantuan', 'like', "%{$search}%");
                    });
                })
                ->when($status === 'aktif', fn ($query) => $query->where('status_aktif', true))
                ->when($status === 'tidak_aktif', fn ($query) => $query->where('status_aktif', false))
                ->orderBy('nama_bantuan')
                ->get(),
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function edit(JenisBantuan $jenisBantuan): View
    {
        return view('jenis-bantuan.edit', [
            'jenisBantuan' => $jenisBantuan,
        ]);
    }

    public function store(StoreJenisBantuanRequest $request): RedirectResponse
    {
        JenisBantuan::create($request->validated());

        return to_route('jenis-bantuan.index')->with('success', 'Jenis bantuan berhasil ditambahkan.');
    }

    public function update(UpdateJenisBantuanRequest $request, JenisBantuan $jenisBantuan): RedirectResponse
    {
        $jenisBantuan->update($request->validated());

        return to_route('jenis-bantuan.index')->with('success', 'Jenis bantuan berhasil diperbarui.');
    }

    public function toggleStatus(JenisBantuan $jenisBantuan): RedirectResponse
    {
        $jenisBantuan->update([
            'status_aktif' => ! $jenisBantuan->status_aktif,
        ]);

        $message = $jenisBantuan->status_aktif
            ? 'Jenis bantuan berhasil diaktifkan.'
            : 'Jenis bantuan berhasil dinonaktifkan.';

        return to_route('jenis-bantuan.index')->with('success', $message);
    }
}
