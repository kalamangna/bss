<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class GaleriController extends Controller
{
    public function index(): View
    {
        return view('galeri.index', [
            'galeris' => Galeri::query()->with('fotos')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('galeri.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, true);
        $files = $data['fotos'];
        $storedPaths = $this->storePhotos($files);

        try {
            DB::transaction(function () use ($data, $storedPaths): void {
                unset($data['fotos']);
                $galeri = Galeri::query()->create([
                    ...$data,
                    'gambar' => $storedPaths[0],
                ]);
                $this->createPhotoRecords($galeri, $storedPaths);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPhotosOrFail($storedPaths, $exception);
            throw $exception;
        }

        return to_route('admin.galeri.index')->with('success', 'Dokumentasi galeri berhasil ditambahkan.');
    }

    public function show(Galeri $galeri): View
    {
        return view('galeri.show', ['galeri' => $galeri->load('fotos')]);
    }

    public function edit(Galeri $galeri): View
    {
        return view('galeri.edit', ['galeri' => $galeri->load('fotos')]);
    }

    public function update(Request $request, Galeri $galeri): RedirectResponse
    {
        $data = $this->validatedData($request, false);
        $newFiles = $data['fotos'] ?? [];
        unset($data['fotos']);
        $previousPaths = $newFiles === []
            ? []
            : $galeri->fotos()->pluck('path_file')->all();
        $storedPaths = $newFiles === [] ? [] : $this->storePhotos($newFiles);

        try {
            DB::transaction(function () use ($galeri, $data, $storedPaths): void {
                if ($storedPaths !== []) {
                    $galeri->fotos()->delete();
                    $data['gambar'] = $storedPaths[0];
                }

                $galeri->update($data);

                if ($storedPaths !== []) {
                    $this->createPhotoRecords($galeri, $storedPaths);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPhotosOrFail($storedPaths, $exception);
            throw $exception;
        }

        if ($storedPaths !== []) {
            $this->deleteStoredPhotosOrFail($previousPaths);
        }

        return to_route('admin.galeri.show', $galeri)->with('success', 'Dokumentasi galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        $paths = $galeri->fotos()->pluck('path_file')->all();
        if ($paths === []) {
            $paths[] = $galeri->gambar;
        }
        $galeri->delete();

        $this->deleteStoredPhotosOrFail($paths);

        return to_route('admin.galeri.index')->with('success', 'Dokumentasi galeri berhasil dihapus.');
    }

    private function validatedData(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'fotos' => [$imageRequired ? 'required' : 'nullable', 'array', 'min:1', 'max:3'],
            'fotos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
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
                $path = $file->store('galeri', 'public');
                if (! $path) {
                    throw new RuntimeException('Foto galeri gagal disimpan ke penyimpanan.');
                }
                $paths[] = $path;
            }
        } catch (Throwable $exception) {
            $this->deleteStoredPhotosOrFail($paths, $exception);
            throw $exception;
        }

        return $paths;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function createPhotoRecords(Galeri $galeri, array $paths): void
    {
        $galeri->fotos()->createMany(array_map(
            static fn (string $path, int $index): array => [
                'path_file' => $path,
                'urutan' => $index + 1,
            ],
            $paths,
            array_keys($paths),
        ));
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteStoredPhotosOrFail(array $paths, ?Throwable $previous = null): void
    {
        foreach (array_unique($paths) as $path) {
            if (! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('Foto galeri gagal dihapus dari penyimpanan: '.Str::limit($path, 120), 0, $previous);
            }
        }
    }
}
