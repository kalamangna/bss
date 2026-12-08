<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LaporBongki;
use App\Models\LaporBongkiHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporBongkiAdminController extends Controller
{
    private const TRANSITIONS = [
        'MENUNGGU' => ['DIPROSES', 'DITOLAK'],
        'DIPROSES' => ['SELESAI', 'DITOLAK'],
        'SELESAI' => [],
        'DITOLAK' => [],
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:'.implode(',', LaporBongki::STATUSES)],
            'kategori' => ['nullable', 'in:'.implode(',', LaporBongki::CATEGORIES)],
        ]);

        $counts = LaporBongki::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $reports = LaporBongki::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('nama_pelapor', 'like', '%'.$search.'%')
                        ->orWhere('nik_pelapor', 'like', '%'.$search.'%')
                        ->orWhere('lokasi', 'like', '%'.$search.'%')
                        ->orWhere('uraian', 'like', '%'.$search.'%');

                    $reportId = ltrim($search, '#');
                    if ($reportId !== '' && ctype_digit($reportId)) {
                        $query->orWhere('id', (int) $reportId);
                    }

                    $query->orWhere('kode_pelacakan_hash', hash('sha256', strtoupper(trim($search))));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['kategori'] ?? null, fn (Builder $query, string $category) => $query->where('kategori', $category))
            ->with(['histories' => fn ($query) => $query
                ->whereNotNull('user_id')
                ->whereNotNull('catatan_publik')
                ->orderByDesc('created_at')
                ->orderByDesc('id')])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('lapor-bongki-admin.index', [
            'reports' => $reports,
            'counts' => $counts,
            'filters' => $filters,
            'categories' => LaporBongki::CATEGORIES,
        ]);
    }

    public function show(LaporBongki $laporBongki): View
    {
        $laporBongki->load(['histories' => fn ($query) => $query->with('user')->orderByDesc('created_at')]);

        return view('lapor-bongki-admin.show', [
            'report' => $laporBongki,
            'nextStatuses' => self::TRANSITIONS[$laporBongki->status] ?? [],
        ]);
    }

    public function update(Request $request, LaporBongki $laporBongki): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', LaporBongki::STATUSES)],
            'catatan_publik' => ['nullable', 'string', 'max:2000'],
            'catatan_internal' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($laporBongki, $validated, $request): void {
            $report = LaporBongki::query()->lockForUpdate()->findOrFail($laporBongki->id);
            $oldStatus = $report->status;
            $statusChanged = $oldStatus !== $validated['status'];
            $nextStatuses = self::TRANSITIONS[$oldStatus] ?? [];

            if ($statusChanged && ! in_array($validated['status'], $nextStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status tersebut tidak sesuai alur tindak lanjut laporan.',
                ]);
            }

            $oldInternalNote = $report->catatan_internal;
            $report->update([
                'status' => $validated['status'],
                'catatan_internal' => $validated['catatan_internal'] ?? null,
            ]);

            $publicNote = trim((string) ($validated['catatan_publik'] ?? ''));
            if ($statusChanged || $publicNote !== '') {
                LaporBongkiHistory::query()->create([
                    'lapor_bongki_id' => $report->id,
                    'user_id' => $request->user()->id,
                    'status_sebelumnya' => $oldStatus,
                    'status' => $report->status,
                    'catatan_publik' => $publicNote === '' ? null : $publicNote,
                    'created_at' => now(),
                ]);
            }

            if ($statusChanged || $oldInternalNote !== $report->catatan_internal || $publicNote !== '') {
                AuditLog::query()->create([
                    'user_id' => $request->user()->id,
                    'action' => 'UPDATE',
                    'table_name' => 'lapor_bongki',
                    'record_id' => $report->id,
                    'old_values' => ['status' => $oldStatus, 'catatan_internal' => $oldInternalNote],
                    'new_values' => ['status' => $report->status, 'catatan_internal' => $report->catatan_internal],
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'created_at' => now(),
                ]);
            }
        });

        return to_route('lapor-bongki-admin.show', $laporBongki)
            ->with('success', 'Tindak lanjut laporan berhasil disimpan.');
    }

    public function downloadPhoto(LaporBongki $laporBongki): StreamedResponse
    {
        abort_unless($laporBongki->foto_path, 404);
        $disk = Storage::disk('private_uploads');
        abort_unless($disk->exists($laporBongki->foto_path), 404);

        return $disk->download($laporBongki->foto_path, 'bukti-laporan-'.$laporBongki->id.'.'.$this->extensionFor($laporBongki->foto_path));
    }

    public function previewPhoto(LaporBongki $laporBongki): BinaryFileResponse
    {
        abort_unless($laporBongki->foto_path, 404);
        $disk = Storage::disk('private_uploads');
        abort_unless($disk->exists($laporBongki->foto_path), 404);

        $mimeType = match ($this->extensionFor($laporBongki->foto_path)) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => abort(404),
        };
        $response = response()->file($disk->path($laporBongki->foto_path), [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setPrivate();
        $response->headers->addCacheControlDirective('no-store');

        return $response;
    }

    private function extensionFor(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) ? $extension : 'jpg';
    }
}
