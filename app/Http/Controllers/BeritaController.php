<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class BeritaController extends Controller
{
    public function index(): View
    {
        return view('berita.index', [
            'beritas' => Berita::query()
                ->with('fotos')
                ->orderByDesc('tanggal_publish')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('berita.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $storedPaths = $this->storePhotos($data['fotos'] ?? []);
        unset($data['fotos']);

        try {
            $berita = DB::transaction(function () use ($data, $storedPaths): Berita {
                $berita = Berita::query()->create([
                    ...$data,
                    'slug' => $this->uniqueSlug($data['judul']),
                    'gambar' => $storedPaths[0] ?? null,
                ]);
                $this->createPhotoRecords($berita, $storedPaths);

                return $berita;
            });
        } catch (Throwable $exception) {
            $this->deletePhotosOrFail($storedPaths, $exception);
            throw $exception;
        }

        return to_route('admin.berita.show', $berita)
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(Berita $berita): View
    {
        return view('berita.show', ['berita' => $berita->load('fotos')]);
    }

    public function edit(Berita $berita): View
    {
        return view('berita.edit', ['berita' => $berita->load('fotos')]);
    }

    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $data = $this->validatedData($request);
        $newFiles = $data['fotos'] ?? [];
        unset($data['fotos']);
        $previousPaths = $newFiles === []
            ? []
            : $berita->fotos()->pluck('path_file')->all();
        if ($newFiles !== [] && $previousPaths === [] && $berita->gambar) {
            $previousPaths[] = $berita->gambar;
        }
        $storedPaths = $newFiles === [] ? [] : $this->storePhotos($newFiles);

        try {
            DB::transaction(function () use ($berita, $data, $storedPaths): void {
                $data['slug'] = $this->uniqueSlug($data['judul'], $berita->id);
                if ($storedPaths !== []) {
                    $berita->fotos()->delete();
                    $data['gambar'] = $storedPaths[0];
                }

                $berita->update($data);

                if ($storedPaths !== []) {
                    $this->createPhotoRecords($berita, $storedPaths);
                }
            });
        } catch (Throwable $exception) {
            $this->deletePhotosOrFail($storedPaths, $exception);
            throw $exception;
        }

        if ($storedPaths !== []) {
            $this->deletePhotosOrFail($previousPaths);
        }

        return to_route('admin.berita.show', $berita)
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $paths = $berita->fotos()->pluck('path_file')->all();
        if ($paths === [] && $berita->gambar) {
            $paths[] = $berita->gambar;
        }
        DB::transaction(fn () => $berita->delete());
        $this->deletePhotosOrFail($paths);

        return to_route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string', 'max:1000000'],
            'fotos' => ['nullable', 'array', 'min:1', 'max:3'],
            'fotos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:draft,publish'],
            'tanggal_publish' => ['nullable', 'date_format:Y-m-d'],
        ]);
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>  $files
     * @return array<int, string>
     */
    private function storePhotos(array $files): array
    {
        $paths = [];

        try {
            foreach ($files as $file) {
                $path = $file->store('berita', 'public');
                if (! $path) {
                    throw new RuntimeException('Foto berita gagal disimpan ke penyimpanan.');
                }
                $paths[] = $path;
            }
        } catch (Throwable $exception) {
            $this->deletePhotosOrFail($paths, $exception);
            throw $exception;
        }

        return $paths;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function createPhotoRecords(Berita $berita, array $paths): void
    {
        $berita->fotos()->createMany(array_map(
            static fn (string $path, int $index): array => [
                'path_file' => $path,
                'urutan' => $index + 1,
            ],
            $paths,
            array_keys($paths),
        ));
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = substr(Str::slug($title) ?: 'berita', 0, 240);
        $slug = $baseSlug;
        $suffix = 2;

        while (Berita::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return $slug;
    }

    private function deletePhotosOrFail(array $paths, ?Throwable $previous = null): void
    {
        foreach (array_unique($paths) as $path) {
            if (! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('Foto berita gagal dihapus dari penyimpanan: '.Str::limit($path, 120), 0, $previous);
            }
        }
    }
}
