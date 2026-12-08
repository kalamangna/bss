<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LaporBongki;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PublicLaporBongkiController extends Controller
{
    public function index(): View
    {
        return view('public.lapor-bongki.index', [
            'categories' => LaporBongki::CATEGORIES,
        ]);
    }

    public function submitted(): View|RedirectResponse
    {
        $submission = session('lapor_bongki_submission');

        if (! is_array($submission)) {
            return to_route('public.lapor-bongki.index');
        }

        return view('public.lapor-bongki.submitted', ['submission' => $submission]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelapor' => ['required', 'string', 'max:150'],
            'nik_pelapor' => ['required', 'regex:/^[0-9]{16}$/D'],
            'nomor_telepon' => ['required', 'string', 'max:30'],
            'alamat_pelapor' => ['required', 'string', 'max:1000'],
            'kategori' => ['required', Rule::in(LaporBongki::CATEGORIES)],
            'lokasi' => ['required', 'string', 'max:255'],
            'uraian' => ['required', 'string', 'max:5000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $trackingCode = 'LB-'.now()->format('Ymd').'-'.Str::upper(Str::random(10));
        $trackingHash = hash('sha256', $trackingCode);
        $photoPath = null;

        try {
            if ($request->hasFile('foto')) {
                $photoPath = $request->file('foto')->store('lapor-bongki/'.now()->format('Y/m'), 'private_uploads');
                if (! $photoPath) {
                    throw new RuntimeException('Foto bukti gagal disimpan.');
                }
            }

            $report = DB::transaction(function () use ($validated, $trackingCode, $trackingHash, $photoPath, $request): LaporBongki {
                $report = LaporBongki::query()->create([
                    'kode_laporan' => $trackingCode,
                    ...$validated,
                    'kode_pelacakan_hash' => $trackingHash,
                    'foto_path' => $photoPath,
                    'status' => 'MENUNGGU',
                ]);

                $report->histories()->create([
                    'status_sebelumnya' => null,
                    'status' => 'MENUNGGU',
                    'catatan_publik' => 'Laporan berhasil diterima dan menunggu verifikasi petugas.',
                    'created_at' => now(),
                ]);

                AuditLog::query()->create([
                    'action' => 'CREATE',
                    'table_name' => 'lapor_bongki',
                    'record_id' => $report->id,
                    'new_values' => ['status' => $report->status, 'kategori' => $report->kategori],
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'created_at' => now(),
                ]);

                $recipientIds = User::query()
                    ->where('status', true)
                    ->whereHas('role.permissions', fn ($query) => $query->where('permissions.name', 'complaints.view'))
                    ->whereHas('role.permissions', fn ($query) => $query->where('permissions.name', 'notifications.view'))
                    ->pluck('users.id');

                foreach ($recipientIds as $recipientId) {
                    SystemNotification::query()->create([
                        'user_id' => $recipientId,
                        'title' => 'Laporan Lapor Bongki baru',
                        'message' => 'Laporan baru kategori '.$report->kategori.' menunggu tindak lanjut.',
                        'action_url' => route('lapor-bongki-admin.show', $report),
                    ]);
                }

                return $report;
            });
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('private_uploads')->delete($photoPath);
            }

            throw $exception;
        }

        session()->flash('lapor_bongki_submission', [
            'kode' => $trackingCode,
            'waktu' => $report->created_at->format('d-m-Y H:i'),
            'kategori' => $report->kategori,
        ]);

        return to_route('public.lapor-bongki.submitted');
    }

    public function status(): View
    {
        return view('public.lapor-bongki.status');
    }

    public function checkStatus(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:40'],
        ]);

        $report = LaporBongki::query()
            ->with(['histories' => fn ($query) => $query->orderBy('created_at')])
            ->where('kode_pelacakan_hash', hash('sha256', Str::upper(trim($validated['kode']))))
            ->first();

        if (! $report) {
            return back()
                ->withErrors(['kode' => 'Kode laporan tidak ditemukan. Periksa kembali kode yang Anda masukkan.'])
                ->withInput();
        }

        return view('public.lapor-bongki.status-result', ['report' => $report]);
    }
}
