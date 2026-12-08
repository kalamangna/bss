<?php

namespace App\Services;

use App\Models\ImportBatch;
use App\Models\Keluarga;
use App\Models\Penduduk;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Throwable;

class ImportStagingService
{
    public function createBatch(string $source, string $name, string $date, array $rows): ImportBatch
    {
        $batch = ImportBatch::create([
            'sumber' => $source,
            'nama_batch' => $name,
            'tanggal_import' => $date,
            'status' => 'REVIEW',
            'imported_by' => Auth::id(),
            'total_rows' => count($rows),
        ]);

        foreach ($rows as $index => $row) {
            $normalized = $this->normalize($row);
            $classification = $this->classify($normalized);
            $batch->rows()->create([
                'row_number' => $index + 1,
                'raw_data' => $normalized,
                'status' => $classification['status'],
                'error_code' => $classification['error_code'],
                'error_field' => $classification['error_field'],
                'error_value' => $classification['error_value'],
                'error_message' => $classification['message'],
            ]);
        }

        return $batch;
    }

    public function normalize(array $row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $canonical = Str::of((string) $key)->lower()->replace([' ', '-', '_', '.', '/'], '')->toString();
            $mapped = match ($canonical) {
                'nokk', 'nomorkk', 'nokartukeluarga' => 'no_kk',
                'nik' => 'nik',
                'nikpenduduk', 'nikanggotakeluarga' => 'nik',
                'nikkepalakeluarga' => 'nik_kepala_keluarga',
                'namalengkap', 'namaanggota', 'namapenduduk' => 'nama_lengkap',
                'namakepalakeluarga' => 'nama_kepala_keluarga',
                'hubungankeluarga', 'hubungandengankepalakeluarga' => 'hubungan_keluarga',
                'jeniskelamin' => 'jenis_kelamin',
                'tanggallahir' => 'tanggal_lahir',
                'tempatlahir' => 'tempat_lahir',
                'alamatlengkap' => 'alamat_lengkap',
                'lingkungan' => 'lingkungan',
                'rw', 'rwberapa' => 'rw',
                'rt', 'rtberapa' => 'rt',
                'kodewilayah' => 'kode_wilayah',
                default => $this->mapExtendedHeader($canonical, (string) $key),
            };
            $normalizedValue = is_string($value) ? trim($value) : $value;
            if (in_array($mapped, ['rw', 'rt'], true) && is_string($normalizedValue) && preg_match('/\d+/', $normalizedValue, $matches)) {
                $normalizedValue = str_pad($matches[0], 3, '0', STR_PAD_LEFT);
            }
            if (str_starts_with($mapped, 'tanggal_lahir') || in_array($mapped, ['tanggal_pendataan', 'timestamp'], true)) {
                $normalizedValue = $this->normalizeDate($normalizedValue, $mapped === 'timestamp');
            }
            if (str_contains((string) $mapped, 'penghasilan')) {
                $normalizedValue = $this->normalizeIncome($normalizedValue);
            }
            if (in_array($mapped, ['no_kk', 'nik', 'nik_kepala_keluarga'], true) || preg_match('/^nik_\d+$/', $mapped)) {
                $normalizedValue = $this->normalizeIdentifier($normalizedValue);
            }
            if (in_array($mapped, ['disabilitas', 'memiliki_bpjs', 'tinggal_bersama', 'status_aktif'], true) || preg_match('/^(disabilitas|memiliki_bpjs|tinggal_bersama)_\d+$/', $mapped)) {
                $normalizedValue = $this->normalizeBoolean($normalizedValue);
            }
            if (array_key_exists($mapped, $normalized) && ($normalizedValue === null || $normalizedValue === '') && $normalized[$mapped] !== null && $normalized[$mapped] !== '') {
                continue;
            }
            $normalized[$mapped] = $normalizedValue;
        }

        return $normalized;
    }

    public function reclassify(ImportBatch $batch): void
    {
        foreach ($batch->rows()->whereIn('status', ['CREATE', 'UPDATE', 'REVIEW', 'ERROR'])->get() as $row) {
            $normalized = $this->normalize($row->raw_data ?? []);
            $classification = $this->classify($normalized);
            $row->update([
                'raw_data' => $normalized,
                'status' => $classification['status'],
                'error_code' => $classification['error_code'],
                'error_field' => $classification['error_field'],
                'error_value' => $classification['error_value'],
                'error_message' => $classification['message'],
            ]);
        }
    }

    private function mapExtendedHeader(string $canonical, string $key): string
    {
        $suffix = '';
        if (preg_match('/(2|3|4|5|6|7|8|9|10|11)$/', $canonical, $matches)) {
            $suffix = '_' . $matches[1];
            $canonical = substr($canonical, 0, -strlen($matches[1]));
        }

        if (str_contains($canonical, 'nokk')) {
            return 'no_kk';
        }
        if (str_contains($canonical, 'nik') && str_contains($canonical, 'kepala')) {
            return 'nik_kepala_keluarga';
        }
        if ($canonical === 'nik' || str_starts_with($canonical, 'nik')) {
            return 'nik' . $suffix;
        }
        if (str_contains($canonical, 'namakepala')) {
            return 'nama_kepala_keluarga';
        }
        if (str_contains($canonical, 'namalengkap')) {
            return 'nama_lengkap' . $suffix;
        }
        if (str_contains($canonical, 'hubungan')) {
            return 'hubungan_keluarga' . $suffix;
        }
        if (str_contains($canonical, 'jeniskelamin') && str_contains($canonical, 'kepala')) {
            return 'jenis_kelamin_kepala';
        }
        if (str_contains($canonical, 'jeniskelamin')) {
            return 'jenis_kelamin' . $suffix;
        }
        if (str_contains($canonical, 'tanggallahir') && str_contains($canonical, 'kepala')) {
            return 'tanggal_lahir_kepala';
        }
        if (str_contains($canonical, 'tanggallahir')) {
            return 'tanggal_lahir' . $suffix;
        }
        if (str_contains($canonical, 'tempatlahir')) {
            return 'tempat_lahir' . $suffix;
        }
        if (str_contains($canonical, 'statusperkawinan')) {
            return 'status_perkawinan' . $suffix;
        }
        if (str_contains($canonical, 'pendidikanterakhir')) {
            return 'pendidikan_terakhir' . $suffix;
        }
        if (str_contains($canonical, 'memilikidisabilitas')) {
            return 'disabilitas' . $suffix;
        }
        if (str_contains($canonical, 'memilikibpjs')) {
            return 'memiliki_bpjs' . $suffix;
        }
        if (str_contains($canonical, 'tinggalbersama')) {
            return 'tinggal_bersama' . $suffix;
        }
        if (str_contains($canonical, 'pekerjaan') && str_contains($canonical, 'kepala')) {
            return 'pekerjaan_kepala';
        }
        if (str_contains($canonical, 'pekerjaan')) {
            return 'pekerjaan_utama' . $suffix;
        }
        if (str_contains($canonical, 'penghasilan') && str_contains($canonical, 'kepala')) {
            return 'penghasilan_kepala';
        }
        if (str_contains($canonical, 'penghasilan')) {
            return 'penghasilan_keluarga';
        }
        if (str_contains($canonical, 'alamat')) {
            return 'alamat_lengkap';
        }
        if (str_contains($canonical, 'lingkungan')) {
            return 'lingkungan';
        }
        if (str_contains($canonical, 'rw')) {
            return 'rw' . $suffix;
        }
        if (str_contains($canonical, 'rt')) {
            return 'rt' . $suffix;
        }

        return Str::snake($key);
    }

    public function classify(array $row): array
    {
        $noKk = $this->normalizeIdentifier($row['no_kk'] ?? null);
        $identifiers = [];
        foreach ($row as $key => $value) {
            if ($key === 'nik_kepala_keluarga' || preg_match('/^nik(?:_\d+)?$/', (string) $key)) {
                $identifiers[$key] = $this->normalizeIdentifier($value);
            }
        }
        $identifiers = array_filter($identifiers, fn ($identifier) => $identifier !== null && $identifier !== '');
        $nik = $identifiers['nik'] ?? null;

        if ($noKk && ! preg_match('/^\d{16}$/', (string) $noKk)) {
            return $this->result('REVIEW', 'INVALID_KK_LENGTH', 'no_kk', $noKk, 'No KK harus 16 digit. Nilai terbaca ' . strlen((string) $noKk) . ' digit.');
        }
        foreach ($identifiers as $identifier) {
            if ($identifier && ! preg_match('/^\d{16}$/', (string) $identifier)) {
                return $this->result('REVIEW', 'INVALID_NIK_LENGTH', $this->identifierField($identifiers, $identifier), $identifier, 'NIK harus 16 digit. Nilai terbaca ' . strlen((string) $identifier) . ' digit.');
            }
        }

        if ($nik && Penduduk::query()->where('nik', $nik)->exists()) {
            return $this->result('UPDATE', 'DUPLICATE_NIK', 'nik', $nik, 'NIK sudah ada; perlu review sebelum update.');
        }
        if ($noKk && Keluarga::query()->where('no_kk', $noKk)->exists()) {
            return $this->result('UPDATE', 'DUPLICATE_KK', 'no_kk', $noKk, 'No KK sudah ada; perlu review sebelum update.');
        }
        if (! $noKk && $identifiers === []) {
            return $this->result('REVIEW', 'MISSING_IDENTIFIER', null, null, 'No KK atau NIK tidak ditemukan.');
        }

        if ($noKk && ! Keluarga::query()->where('no_kk', $noKk)->exists() && ! $this->resolveWilayah($row)) {
            return $this->result('REVIEW', 'UNKNOWN_REGION', 'wilayah', $row['lingkungan'] ?? null, 'Wilayah keluarga belum cocok dengan master. Lengkapi lingkungan, RW, dan RT.');
        }

        return $this->result('CREATE');
    }

    private function result(string $status, ?string $errorCode = null, ?string $errorField = null, mixed $errorValue = null, ?string $message = null): array
    {
        return ['status' => $status, 'error_code' => $errorCode, 'error_field' => $errorField, 'error_value' => $errorValue === null ? null : (string) $errorValue, 'message' => $message];
    }

    private function identifierField(array $identifiers, string $identifier): ?string
    {
        return array_search($identifier, $identifiers, true) ?: 'nik';
    }

    private function normalizeIdentifier(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return $value;
        }
        if (is_float($value) || is_int($value)) {
            return sprintf('%.0f', $value);
        }
        $value = trim((string) $value);
        if (is_numeric($value) && preg_match('/^[+-]?[0-9]+(?:\.[0-9]+)?(?:e[+-]?[0-9]+)?$/i', $value)) {
            $value = sprintf('%.0f', (float) $value);
        }
        return preg_replace('/\.0+$/', '', $value);
    }

    private function normalizeDate(mixed $value, bool $includeTime = false): mixed
    {
        if ($value === null || $value === '') {
            return $value;
        }
        try {
            $date = is_numeric($value) && (float) $value > 1
                ? ExcelDate::excelToDateTimeObject((float) $value)
                : Carbon::parse((string) $value);

            return $date->format($includeTime ? 'Y-m-d H:i:s' : 'Y-m-d');
        } catch (Throwable) {
            return $value;
        }
    }

    private function normalizeBoolean(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_bool($value)) {
            return $value;
        }
        return in_array(strtolower(trim((string) $value)), ['1', 'ya', 'yes', 'true', 'aktif'], true);
    }

    private function normalizeIncome(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            return (int) floor((float) $value / 1000) * 1000;
        }

        $string = trim((string) $value);
        if ($string === '') {
            return null;
        }

        if (! preg_match('/\d/', $string)) {
            return $value;
        }

        preg_match('/\d[\d\.,]*/', $string, $matches);
        $raw = $matches[0] ?? $string;
        $raw = str_replace(['.', ','], '', $raw);
        $numeric = (float) $raw;

        return (int) floor($numeric / 1000) * 1000;
    }

    private function resolveWilayah(array $row): ?object
    {
        if (! empty($row['wilayah_id'])) {
            return \App\Models\Wilayah::query()->find($row['wilayah_id']);
        }

        if (! empty($row['kode_wilayah'])) {
            return \App\Models\Wilayah::query()->where('kode_wilayah', $row['kode_wilayah'])->first();
        }

        $lingkungan = trim((string) ($row['lingkungan'] ?? ''));
        $rw = trim((string) ($row['rw'] ?? ''));
        $rt = trim((string) ($row['rt'] ?? ''));
        if (! $lingkungan || ! $rw || ! $rt) {
            return null;
        }

        return \App\Models\Wilayah::query()
            ->where('lingkungan', $lingkungan)
            ->where('rw', $rw)
            ->where('rt', $rt)
            ->first();
    }
}