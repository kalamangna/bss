<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PengumumanController extends Controller
{
    public function index(): View
    {
        return view('pengumuman.index', [
            'pengumumen' => Pengumuman::query()
                ->orderByDesc('tanggal_publish')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('pengumuman.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $imagePath = $this->storeImage($request);
        unset($data['gambar']);

        try {
            $pengumuman = DB::transaction(fn (): Pengumuman => Pengumuman::query()->create([
                ...$data,
                'slug' => $this->uniqueSlug($data['judul']),
                'gambar' => $imagePath,
            ]));
        } catch (Throwable $exception) {
            $this->deleteImageOrFail($imagePath, $exception);
            throw $exception;
        }

        return to_route('admin.pengumuman.show', $pengumuman)
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function show(Pengumuman $pengumuman): View
    {
        return view('pengumuman.show', compact('pengumuman'));
    }

    public function edit(Pengumuman $pengumuman): View
    {
        return view('pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $data = $this->validatedData($request);
        $previousImage = $request->hasFile('gambar') ? $pengumuman->gambar : null;
        $imagePath = $this->storeImage($request);
        unset($data['gambar']);

        try {
            DB::transaction(function () use ($data, $pengumuman, $imagePath): void {
                $data['slug'] = $this->uniqueSlug($data['judul'], $pengumuman->id);
                if ($imagePath !== null) {
                    $data['gambar'] = $imagePath;
                }

                $pengumuman->update($data);
            });
        } catch (Throwable $exception) {
            $this->deleteImageOrFail($imagePath, $exception);
            throw $exception;
        }

        if ($previousImage !== null) {
            $this->deleteImageOrFail($previousImage);
        }

        return to_route('admin.pengumuman.show', $pengumuman)
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $imagePath = $pengumuman->gambar;
        DB::transaction(fn () => $pengumuman->delete());
        $this->deleteImageOrFail($imagePath);

        return to_route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string', 'max:1000000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:draft,publish'],
            'tanggal_publish' => ['nullable', 'date_format:Y-m-d'],
        ]);
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }

        $path = $request->file('gambar')->store('pengumuman', 'public');
        if (! $path) {
            throw new RuntimeException('Gambar pengumuman gagal disimpan ke penyimpanan.');
        }

        return $path;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = substr(Str::slug($title) ?: 'pengumuman', 0, 250);
        $slug = $baseSlug;
        $suffix = 2;

        while (Pengumuman::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return $slug;
    }

    private function deleteImageOrFail(?string $path, ?Throwable $previous = null): void
    {
        if ($path !== null && ! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gambar pengumuman gagal dihapus dari penyimpanan: '.Str::limit($path, 120), 0, $previous);
        }
    }
}