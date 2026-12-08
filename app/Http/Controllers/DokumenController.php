<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArsipDokumenRequest;
use App\Models\ArsipDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Filesystem\FilesystemAdapter;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class DokumenController extends Controller
{
    public function index(): View
    {
        $filters = request()->validate([
            'judul' => ['nullable', 'string', 'max:255'],
            'jenis' => ['nullable', 'string', 'max:100'],
            'nomor' => ['nullable', 'string', 'max:100'],
            'tahun' => ['nullable', 'integer', 'min:1900', 'max:'.now()->year],
        ]);
        $query = ArsipDokumen::query()->with('uploader');

        foreach (['judul', 'jenis', 'nomor'] as $field) {
            if (filled($filters[$field] ?? null)) {
                $query->where($field, 'like', '%'.$filters[$field].'%');
            }
        }

        if (filled($filters['tahun'] ?? null)) {
            $query->where('tahun', $filters['tahun']);
        }

        return view('dokumen.index', [
            'arsip' => $query->latest()->paginate(12)->withQueryString(),
            'filters' => $filters,
            'jenisArsip' => ArsipDokumen::query()->select('jenis')->distinct()->orderBy('jenis')->pluck('jenis'),
        ]);
    }

    public function store(StoreArsipDokumenRequest $request): RedirectResponse
    {
        $file = $request->file('file');
        $path = $file->store('arsip-dokumen', 'private_archives');

        if (! $path) {
            throw new \RuntimeException('Berkas arsip gagal disimpan ke penyimpanan.');
        }

        try {
            DB::transaction(fn () => ArsipDokumen::create([
                ...$request->safe()->except('file'),
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
                'mime_type' => $file->getMimeType(),
                'ukuran_file' => $file->getSize(),
                'uploaded_by' => $request->user()->id,
            ]));
        } catch (Throwable $exception) {
            try {
                Storage::disk('private_archives')->delete($path);
            } catch (Throwable $cleanupException) {
                Log::error('Gagal membersihkan file arsip setelah penyimpanan metadata gagal.', [
                    'path' => $path,
                    'exception' => $cleanupException,
                ]);
            }

            throw $exception;
        }

        return to_route('dokumen.index')->with('success', 'Arsip dokumen berhasil diunggah.');
    }

    public function preview(ArsipDokumen $arsipDokumen): BinaryFileResponse
    {
        abort_unless($arsipDokumen->canPreview(), 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('private_archives');
        abort_unless($disk->exists($arsipDokumen->path_file), 404);

        $response = response()->file($disk->path($arsipDokumen->path_file), [
            'Content-Type' => $arsipDokumen->mime_type,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setPrivate();
        $response->headers->addCacheControlDirective('no-store');

        return $response;
    }

    public function download(ArsipDokumen $arsipDokumen): StreamedResponse
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('private_archives');
        abort_unless($disk->exists($arsipDokumen->path_file), 404);

        return $disk->download($arsipDokumen->path_file, $arsipDokumen->nama_file);
    }

    public function destroy(ArsipDokumen $arsipDokumen): RedirectResponse
    {
        DB::transaction(function () use ($arsipDokumen): void {
            $arsipDokumen->delete();

            /** @var FilesystemAdapter $disk */
            $disk = Storage::disk('private_archives');
            if ($disk->exists($arsipDokumen->path_file) && ! $disk->delete($arsipDokumen->path_file)) {
                throw new \RuntimeException('Berkas arsip gagal dihapus dari penyimpanan.');
            }
        });

        return to_route('dokumen.index')->with('success', 'Arsip dokumen berhasil dihapus.');
    }
}
