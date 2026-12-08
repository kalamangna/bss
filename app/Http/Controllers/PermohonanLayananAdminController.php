<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Aparatur;
use App\Models\DokumenPermohonanLayanan;
use App\Models\JenisLayananPublik;
use App\Models\PermohonanLayanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PermohonanLayananAdminController extends Controller
{
    private const STATUSES = ['MENUNGGU', 'DIPROSES', 'SELESAI', 'DITOLAK'];

    private const TRANSITIONS = [
        'MENUNGGU' => ['DIPROSES'],
        'DIPROSES' => ['SELESAI', 'DITOLAK'],
        'SELESAI' => [],
        'DITOLAK' => [],
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'jenis_layanan' => ['nullable', 'string', 'max:80'],
            'status' => ['nullable', 'in:MENUNGGU,DIPROSES,SELESAI,DITOLAK'],
            'pemohon' => ['nullable', 'in:bongki,luar'],
        ]);

        $counts = PermohonanLayanan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $permohonan = PermohonanLayanan::query()
            ->with('jenisLayanan')
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nomor_permohonan', 'like', '%'.$search.'%')
                        ->orWhere('nama_pemohon', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['jenis_layanan'] ?? null, fn ($query, string $slug) => $query->whereHas('jenisLayanan', fn ($serviceQuery) => $serviceQuery->where('slug', $slug)))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['pemohon'] ?? null, function ($query, string $pemohon): void {
                $query->whereHas('jenisLayanan', fn ($serviceQuery) => $serviceQuery->where('slug', 'keterangan-usaha'))
                    ->whereNotNull('data_layanan')
                    ->where('data_layanan->warga_kelurahan', $pemohon === 'bongki');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('permohonan-layanan.index', [
            'permohonan' => $permohonan,
            'counts' => $counts,
            'filters' => $filters,
            'jenisLayanan' => JenisLayananPublik::query()->orderBy('urutan')->get(),
        ]);
    }

    public function show(PermohonanLayanan $permohonanLayanan): View
    {
        $permohonanLayanan->load(['jenisLayanan', 'dokumen', 'penduduk.keluarga.wilayah', 'penandatangan.jabatan']);

        return view('permohonan-layanan.show', [
            'permohonan' => $permohonanLayanan,
            'nextStatuses' => self::TRANSITIONS[$permohonanLayanan->status] ?? [],
            'statusHistory' => AuditLog::query()
                ->with('user')
                ->where('table_name', 'permohonan_layanan')
                ->where('record_id', $permohonanLayanan->id)
                ->latest('created_at')
                ->limit(10)
                ->get(),
            'signatories' => $this->eligibleSignatories()
                ->with('jabatan')
                ->orderBy('urutan')
                ->orderBy('nama_lengkap')
                ->get(),
        ]);
    }

    public function printLetter(PermohonanLayanan $permohonanLayanan): Response
    {
        $permohonanLayanan->load(['jenisLayanan', 'penduduk.keluarga.wilayah', 'penandatangan.jabatan']);
        $template = match ($permohonanLayanan->jenisLayanan->slug) {
            'keterangan-usaha' => 'usaha',
            'belum-menikah' => 'surat-keterangan-belum-menikah',
            'domisili' => 'keterangan-domisili',
            'keterangan-kematian' => 'kematian',
            'orang-yang-sama' => 'orang-sama',
            'tidak-mampu' => 'surat-keterangan-tidak-mampu',
            default => 'surat-keterangan',
        };

        $resident = $permohonanLayanan->penduduk;
        $dataLayanan = $permohonanLayanan->data_layanan ?? [];
        $isDeathApplication = $permohonanLayanan->jenisLayanan->slug === 'keterangan-kematian';
        $birthplace = trim((string) ($resident?->tempat_lahir ?? data_get($dataLayanan, 'tempat_lahir', '')));
        $birthplace = $birthplace === '' ? null : Str::ucfirst(Str::lower($birthplace));
        $birthDate = $resident?->tanggal_lahir?->toDateString() ?? data_get($dataLayanan, 'tanggal_lahir');
        $genderValue = $resident?->jenis_kelamin ?? data_get($dataLayanan, 'jenis_kelamin');
        $normalizedGender = match (mb_strtolower(trim((string) $genderValue))) {
            'l', 'laki-laki', 'laki laki', 'male' => 'L',
            'p', 'perempuan', 'female' => 'P',
            default => null,
        };
        $residentName = $isDeathApplication
            ? data_get($dataLayanan, 'nama_almarhum', '-')
            : ($resident?->nama_lengkap ?? $permohonanLayanan->nama_pemohon);
        $residentData = [
            'nama_lengkap' => $residentName,
            'nik' => $isDeathApplication ? '-' : ($resident?->nik ?? $permohonanLayanan->nik_pemohon),
            'tempat_lahir' => $isDeathApplication ? '-' : ($birthplace ?? '-'),
            'tanggal_lahir' => $isDeathApplication ? null : $birthDate,
            'jenis_kelamin' => $isDeathApplication ? null : $normalizedGender,
            'agama' => $isDeathApplication ? '-' : ($resident?->agama ?? '-'),
            'pekerjaan' => $isDeathApplication ? '-' : ($resident?->pekerjaan_utama ?? data_get($dataLayanan, 'pekerjaan', '-')),
            'alamat' => $isDeathApplication ? '-' : $permohonanLayanan->alamat_pemohon,
            'telepon' => $permohonanLayanan->nomor_telepon,
            'no_kk' => $resident?->keluarga?->no_kk ?? '-',
        ];
        $person = (object) [
            ...$residentData,
            'lingkungan' => $resident?->keluarga?->wilayah
                ? (object) ['nama' => $resident->keluarga->wilayah->lingkungan]
                : null,
        ];
        $reporter = (object) [
            ...$residentData,
            'nama_lengkap' => $permohonanLayanan->nama_pemohon,
            'nik' => $permohonanLayanan->nik_pemohon,
            'tempat_lahir' => $birthplace,
            'tanggal_lahir' => $birthDate,
            'jenis_kelamin' => $normalizedGender,
            'agama' => $resident?->agama,
            'pekerjaan' => $resident?->pekerjaan_utama ?? data_get($dataLayanan, 'pekerjaan'),
            'alamat' => $permohonanLayanan->alamat_pemohon,
        ];
        $letterData = [
            ...$dataLayanan,
            'nama_lengkap' => $resident?->nama_lengkap ?? $permohonanLayanan->nama_pemohon,
            'nik' => $resident?->nik ?? $permohonanLayanan->nik_pemohon,
            'tempat_lahir' => $birthplace ?? '-',
            'tanggal_lahir' => $birthDate,
            'jenis_kelamin' => $normalizedGender,
            'agama' => $resident?->agama ?? '-',
            'pekerjaan' => $resident?->pekerjaan_utama ?? data_get($dataLayanan, 'pekerjaan', '-'),
            'alamat' => $permohonanLayanan->alamat_pemohon,
            'telepon' => $permohonanLayanan->nomor_telepon,
            'rt' => data_get($dataLayanan, 'rt', $resident?->keluarga?->wilayah?->rt ?? '-'),
            'rw' => data_get($dataLayanan, 'rw', $resident?->keluarga?->wilayah?->rw ?? '-'),
        ];
        $letterRequest = clone $permohonanLayanan;
        $letterRequest->setAttribute('nomor_surat', '');
        $letterRequest->setAttribute('data_surat', $letterData);
        $letterRequest->setRelation('penduduk', $person);
        $letterRequest->setRelation('pelapor', $reporter);
        $letterRequest->setRelation('jenisSurat', (object) ['kode' => $permohonanLayanan->jenisLayanan->kode]);
        $signatory = $permohonanLayanan->penandatangan ?? (object) [
            'nama_lengkap' => 'Belum ditentukan',
            'nip' => '-',
            'jabatan' => (object) ['nama' => 'Pejabat Kelurahan Bongki'],
        ];

        $response = response()->view('surat.templates.'.$template, [
            'permohonan' => $letterRequest,
            'penandatangan' => $signatory,
        ]);
        $response->setPrivate();
        $response->headers->addCacheControlDirective('no-store');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }

    public function edit(PermohonanLayanan $permohonanLayanan): View
    {
        $permohonanLayanan->load('jenisLayanan');

        return view('permohonan-layanan.edit', ['permohonan' => $permohonanLayanan]);
    }

    public function update(Request $request, PermohonanLayanan $permohonanLayanan): RedirectResponse
    {
        $originalServiceData = $permohonanLayanan->data_layanan ?? [];
        $rules = [
            'nama_pemohon' => ['required', 'string', 'max:150'],
            'nik_pemohon' => ['required', 'regex:/^[0-9]{16}$/D'],
            'nomor_telepon' => ['required', 'string', 'max:30'],
            'alamat_pemohon' => ['required', 'string', 'max:1000'],
            'uraian_permohonan' => ['required', 'string', 'max:3000'],
            'data_layanan' => ['nullable', 'array'],
            'data_layanan.*' => ['nullable', 'string', 'max:1000'],
        ];
        foreach ($originalServiceData as $key => $value) {
            if (is_bool($value)) {
                $rules['data_layanan.'.$key] = ['required', 'in:0,1'];
            }
        }
        $validated = $request->validate($rules);
        $submittedServiceData = $validated['data_layanan'] ?? [];

        if (
            array_diff(array_keys($submittedServiceData), array_keys($originalServiceData)) !== []
            || array_diff(array_keys($originalServiceData), array_keys($submittedServiceData)) !== []
        ) {
            throw ValidationException::withMessages([
                'data_layanan' => 'Field rincian layanan tidak sesuai dengan data permohonan.',
            ]);
        }

        $serviceData = [];
        foreach ($originalServiceData as $key => $value) {
            $newValue = $submittedServiceData[$key] ?? '';
            $serviceData[$key] = is_bool($value)
                ? filter_var($newValue, FILTER_VALIDATE_BOOLEAN)
                : $newValue;
        }

        $oldValues = $permohonanLayanan->only([
            'nama_pemohon',
            'nik_pemohon',
            'nomor_telepon',
            'alamat_pemohon',
            'uraian_permohonan',
            'data_layanan',
        ]);
        $newValues = [
            ...$validated,
            'data_layanan' => $serviceData,
        ];
        if ($validated['nik_pemohon'] !== $permohonanLayanan->nik_pemohon) {
            $newValues['penduduk_id'] = null;
        }
        $changedOldValues = [];
        $changedNewValues = [];

        foreach ($oldValues as $key => $oldValue) {
            if ($oldValue !== ($newValues[$key] ?? null)) {
                $changedOldValues[$key] = $oldValue;
                $changedNewValues[$key] = $newValues[$key] ?? null;
            }
        }
        if (array_key_exists('penduduk_id', $newValues)) {
            $changedOldValues['penduduk_id'] = $permohonanLayanan->penduduk_id;
            $changedNewValues['penduduk_id'] = null;
        }

        DB::transaction(function () use ($permohonanLayanan, $newValues, $changedOldValues, $changedNewValues, $request): void {
            $permohonanLayanan->update($newValues);
            AuditLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'UPDATE',
                'table_name' => 'permohonan_layanan',
                'record_id' => $permohonanLayanan->id,
                'old_values' => $changedOldValues,
                'new_values' => $changedNewValues,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        });

        return to_route('permohonan-layanan.show', $permohonanLayanan)
            ->with('success', 'Data permohonan berhasil diperbarui.');
    }

    public function saveNote(Request $request, PermohonanLayanan $permohonanLayanan): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_internal' => ['nullable', 'string', 'max:5000'],
        ]);
        $oldNote = $permohonanLayanan->catatan_internal;
        $newNote = $validated['catatan_internal'] ?? null;

        DB::transaction(function () use ($permohonanLayanan, $request, $oldNote, $newNote): void {
            $permohonanLayanan->update(['catatan_internal' => $newNote]);
            AuditLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'UPDATE',
                'table_name' => 'permohonan_layanan',
                'record_id' => $permohonanLayanan->id,
                'old_values' => ['catatan_internal' => $oldNote],
                'new_values' => ['catatan_internal' => $newNote],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        });

        return to_route('permohonan-layanan.show', $permohonanLayanan)
            ->with('success', 'Catatan internal berhasil disimpan.');
    }

    public function assignSigner(Request $request, PermohonanLayanan $permohonanLayanan): RedirectResponse
    {
        $validated = $request->validate([
            'penandatangan_id' => ['nullable', 'integer', 'exists:aparatur,id'],
        ]);
        $signer = isset($validated['penandatangan_id'])
            ? $this->eligibleSignatories()->find($validated['penandatangan_id'])
            : null;
        if (isset($validated['penandatangan_id']) && ! $signer) {
            throw ValidationException::withMessages([
                'penandatangan_id' => 'Penandatangan harus memiliki jabatan Lurah, Seklur, atau Kasi yang aktif.',
            ]);
        }
        $oldSignerId = $permohonanLayanan->penandatangan_id;

        DB::transaction(function () use ($permohonanLayanan, $signer, $request, $oldSignerId): void {
            $permohonanLayanan->update(['penandatangan_id' => $signer?->id]);
            AuditLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'UPDATE',
                'table_name' => 'permohonan_layanan',
                'record_id' => $permohonanLayanan->id,
                'old_values' => ['penandatangan_id' => $oldSignerId],
                'new_values' => ['penandatangan_id' => $signer?->id, 'nama_penandatangan' => $signer?->nama_lengkap],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        });

        return to_route('permohonan-layanan.show', $permohonanLayanan)
            ->with('success', 'Penandatangan permohonan berhasil diperbarui.');
    }

    public function destroy(Request $request, PermohonanLayanan $permohonanLayanan): RedirectResponse
    {
        $documentPaths = $permohonanLayanan->dokumen()->pluck('path_file')->all();

        DB::transaction(function () use ($permohonanLayanan, $request): void {
            AuditLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'DELETE',
                'table_name' => 'permohonan_layanan',
                'record_id' => $permohonanLayanan->id,
                'old_values' => [
                    'nomor_permohonan' => $permohonanLayanan->nomor_permohonan,
                    'status' => $permohonanLayanan->status,
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
            $permohonanLayanan->delete();
        });

        Storage::disk('private_uploads')->delete($documentPaths);

        return to_route('permohonan-layanan.index')
            ->with('success', 'Permohonan dan dokumen terkait berhasil dihapus.');
    }

    public function document(PermohonanLayanan $permohonanLayanan, DokumenPermohonanLayanan $dokumen): BinaryFileResponse|StreamedResponse
    {
        abort_unless($dokumen->permohonan_layanan_id === $permohonanLayanan->id, 404);

        $disk = Storage::disk('private_uploads');
        abort_unless($disk->exists($dokumen->path_file), 404);

        if (in_array($dokumen->mime_type, ['application/pdf', 'image/jpeg', 'image/png'], true)) {
            $response = response()->file($disk->path($dokumen->path_file), [
                'Content-Type' => $dokumen->mime_type,
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
            ]);
            $response->setPrivate();
            $response->headers->addCacheControlDirective('no-store');

            return $response;
        }

        return $disk->download($dokumen->path_file, $dokumen->nama_file);
    }

    public function updateStatus(Request $request, PermohonanLayanan $permohonanLayanan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', self::STATUSES)],
        ]);

        DB::transaction(function () use ($permohonanLayanan, $validated, $request): void {
            $lockedRequest = PermohonanLayanan::query()->lockForUpdate()->findOrFail($permohonanLayanan->id);
            $oldStatus = $lockedRequest->status;
            $nextStatuses = self::TRANSITIONS[$oldStatus] ?? [];

            if (! in_array($validated['status'], $nextStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status tersebut tidak sesuai alur pemrosesan permohonan.',
                ]);
            }

            $lockedRequest->update(['status' => $validated['status']]);

            AuditLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'UPDATE',
                'table_name' => 'permohonan_layanan',
                'record_id' => $lockedRequest->id,
                'old_values' => ['status' => $oldStatus],
                'new_values' => ['status' => $validated['status']],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        });

        return to_route('permohonan-layanan.show', $permohonanLayanan)
            ->with('success', 'Status permohonan berhasil diperbarui.');
    }

    private function eligibleSignatories(): Builder
    {
        return Aparatur::query()
            ->where('status_aktif', true)
            ->whereHas('jabatan', function (Builder $query): void {
                $query->where('status_aktif', true)
                    ->where(function (Builder $query): void {
                        $query->whereRaw('LOWER(TRIM(jabatans.nama)) IN (?, ?, ?)', [
                            'lurah',
                            'seklur',
                            'sekretaris lurah',
                        ])->orWhereRaw("LOWER(TRIM(jabatans.nama)) LIKE 'kasi %'");
                    });
            });
    }
}
