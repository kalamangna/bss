<?php

namespace App\Services;

use App\Models\ImportBatch;
use App\Models\ImportRow;
use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\Wilayah;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use RuntimeException;
use Throwable;

class ImportMasterService
{
    public function commit(ImportBatch $batch): array
    {
        $result = ['imported' => 0, 'failed' => 0, 'skipped' => 0];

        foreach ($batch->rows()->orderBy('row_number')->get() as $row) {
            if (! in_array($row->status, ['CREATE', 'UPDATE'], true)) {
                $result['skipped']++;

                continue;
            }

            try {
                DB::transaction(fn () => $this->commitRow($row));
                $row->update(['status' => 'IMPORTED', 'error_code' => null, 'error_field' => null, 'error_value' => null, 'error_message' => null, 'processed_at' => now()]);
                $result['imported']++;
            } catch (Throwable $exception) {
                $row->update(['status' => 'ERROR', 'error_code' => 'IMPORT_COMMIT_FAILED', 'error_field' => null, 'error_value' => null, 'error_message' => $this->safeMessage($exception), 'processed_at' => now()]);
                $result['failed']++;
            }
        }

        $batch->forceFill([
            'berhasil' => $result['imported'],
            'gagal' => $result['failed'],
            'status' => $batch->rows()->whereIn('status', ['REVIEW', 'ERROR'])->exists() ? 'REVIEW' : 'IMPORTED',
        ])->save();

        return $result;
    }

    // Hanya RuntimeException buatan sendiri yang aman ditampilkan; galat lain dapat memuat SQL atau path server.
    private function safeMessage(Throwable $exception): string
    {
        if ($exception::class === RuntimeException::class) {
            return $exception->getMessage();
        }

        report($exception);

        return 'Baris gagal diimpor. Periksa log aplikasi untuk detail galat.';
    }

    private function commitRow(ImportRow $row): void
    {
        $data = $row->raw_data ?? [];
        $noKk = $this->value($data, 'no_kk');
        $headNik = $this->value($data, 'nik_kepala_keluarga');
        $headName = $this->value($data, 'nama_kepala_keluarga');
        $members = $this->membersFrom($data);

        if (! $noKk) {
            throw new RuntimeException('No KK wajib diisi.');
        }
        if ($members === []) {
            throw new RuntimeException('Tidak ada anggota keluarga yang dapat diimpor.');
        }

        $family = Keluarga::query()->firstWhere('no_kk', $noKk);
        $wilayah = $this->resolveWilayah($data);
        if (! $family && ! $wilayah) {
            throw new RuntimeException('Wilayah keluarga tidak ditemukan.');
        }

        $familyData = array_filter([
            'no_kk' => $noKk,
            'nik_kepala_keluarga' => $headNik,
            'nama_kepala_keluarga' => $headName ?: ($members[0]['hubungan_keluarga'] === 'Kepala Keluarga' ? $members[0]['nama_lengkap'] : null),
            'tanggal_lahir_kepala' => $this->dateValue($this->value($data, 'tanggal_lahir_kepala')),
            'jenis_kelamin_kepala' => $this->value($data, 'jenis_kelamin_kepala'),
            'agama_kepala' => $this->value($data, 'agama_kepala'),
            'status_perkawinan_kepala' => $this->value($data, 'status_perkawinan_kepala'),
            'pekerjaan_kepala' => $this->value($data, 'pekerjaan_kepala'),
            'status_pekerjaan_kepala' => $this->value($data, 'status_pekerjaan_kepala'),
            'penghasilan_kepala' => $this->numberValue($this->value($data, 'penghasilan_kepala')),
            'alamat_lengkap' => $this->value($data, 'alamat_lengkap'),
            'wilayah_id' => $wilayah?->id,
            'source_import_row_id' => $row->id,
            'jumlah_anggota' => $this->numberValue($this->value($data, 'jumlah_anggota')),
        ], fn ($value) => $value !== null && $value !== '');

        if (! $family && ! ($familyData['nama_kepala_keluarga'] ?? null)) {
            throw new RuntimeException('Nama kepala keluarga wajib diisi untuk membuat master keluarga.');
        }

        if ($family) {
            $family->fill($familyData);
            $family->save();
        } else {
            // Status awal hanya untuk data baru agar impor ulang tidak membatalkan verifikasi.
            $family = Keluarga::query()->create($familyData + ['status_aktif' => true, 'status_verifikasi' => 'MENUNGGU_VERIFIKASI']);
        }

        foreach ($members as $member) {
            $residentData = array_filter([
                'keluarga_id' => $family->id,
                'source_import_row_id' => $row->id,
                'nik' => $member['nik'],
                'nama_lengkap' => $member['nama_lengkap'],
                'kewarganegaraan' => $member['kewarganegaraan'],
                'nama_ayah' => $member['nama_ayah'],
                'nama_ibu' => $member['nama_ibu'],
                'hubungan_keluarga' => $member['hubungan_keluarga'],
                'jenis_kelamin' => $member['jenis_kelamin'],
                'tempat_lahir' => $member['tempat_lahir'],
                'tanggal_lahir' => $this->dateValue($member['tanggal_lahir']),
                'agama' => $member['agama'],
                'status_perkawinan' => $member['status_perkawinan'],
                'pendidikan_terakhir' => $member['pendidikan_terakhir'],
                'status_pendidikan' => $member['status_pendidikan'],
                'pekerjaan_utama' => $member['pekerjaan_utama'],
                'status_pekerjaan' => $member['status_pekerjaan'],
                'disabilitas' => $this->booleanValue($member['disabilitas']),
                'jenis_disabilitas' => $member['jenis_disabilitas'],
                'memiliki_bpjs' => $this->booleanValue($member['memiliki_bpjs']),
                'tinggal_bersama' => $this->booleanValue($member['tinggal_bersama']) ?? true,
            ], fn ($value) => $value !== null && $value !== '');

            $resident = Penduduk::query()->firstWhere('nik', $member['nik']);
            if ($resident) {
                if ((int) $resident->keluarga_id !== (int) $family->id) {
                    throw new RuntimeException('NIK '.$member['nik'].' sudah terhubung ke keluarga lain. Periksa No KK sebelum import.');
                }

                $resident->fill($residentData);
                $resident->save();
            } else {
                Penduduk::query()->create($residentData + ['status_aktif' => true, 'status_verifikasi' => 'MENUNGGU_VERIFIKASI']);
            }
        }

        $family->syncJumlahAnggota();
    }

    private function membersFrom(array $data): array
    {
        $members = [];

        $headNik = $this->value($data, 'nik_kepala_keluarga');
        $headName = $this->value($data, 'nama_kepala_keluarga');
        if ($headNik || $headName) {
            $members[] = [
                'nik' => $headNik,
                'nama_lengkap' => $headName,
                'kewarganegaraan' => $this->value($data, 'kewarganegaraan_kepala'),
                'nama_ayah' => $this->value($data, 'nama_ayah_kepala'),
                'nama_ibu' => $this->value($data, 'nama_ibu_kepala'),
                'hubungan_keluarga' => 'Kepala Keluarga',
                'jenis_kelamin' => $this->value($data, 'jenis_kelamin_kepala'),
                'tempat_lahir' => $this->value($data, 'tempat_lahir_kepala'),
                'tanggal_lahir' => $this->value($data, 'tanggal_lahir_kepala'),
                'agama' => $this->value($data, 'agama_kepala'),
                'status_perkawinan' => $this->value($data, 'status_perkawinan_kepala'),
                'pendidikan_terakhir' => null,
                'status_pendidikan' => null,
                'pekerjaan_utama' => $this->value($data, 'pekerjaan_kepala'),
                'status_pekerjaan' => $this->value($data, 'status_pekerjaan_kepala'),
                'disabilitas' => null,
                'jenis_disabilitas' => null,
                'memiliki_bpjs' => null,
                'tinggal_bersama' => true,
            ];
        }

        for ($index = 1; $index <= 11; $index++) {
            $suffix = $index === 1 ? '' : '_'.$index;
            $nik = $this->value($data, 'nik'.$suffix);
            $name = $this->value($data, 'nama_lengkap'.$suffix);
            if (! $nik && ! $name) {
                continue;
            }
            $relationship = $this->value($data, 'hubungan_keluarga'.$suffix);
            $member = [
                'nik' => $nik,
                'nama_lengkap' => $name,
                'kewarganegaraan' => $this->value($data, 'kewarganegaraan'.$suffix),
                'nama_ayah' => $this->value($data, 'nama_ayah'.$suffix),
                'nama_ibu' => $this->value($data, 'nama_ibu'.$suffix),
                'hubungan_keluarga' => $relationship ?: ($index === 1 ? 'Kepala Keluarga' : null),
                'jenis_kelamin' => $this->value($data, 'jenis_kelamin'.$suffix),
                'tempat_lahir' => $this->value($data, 'tempat_lahir'.$suffix),
                'tanggal_lahir' => $this->value($data, 'tanggal_lahir'.$suffix),
                'agama' => $this->value($data, 'agama'.$suffix),
                'status_perkawinan' => $this->value($data, 'status_perkawinan'.$suffix),
                'pendidikan_terakhir' => $this->value($data, 'pendidikan_terakhir'.$suffix),
                'status_pendidikan' => $this->value($data, 'status_pendidikan'.$suffix),
                'pekerjaan_utama' => $this->value($data, 'pekerjaan_utama'.$suffix),
                'status_pekerjaan' => $this->value($data, 'status_pekerjaan'.$suffix),
                'disabilitas' => $this->value($data, 'disabilitas'.$suffix),
                'jenis_disabilitas' => $this->value($data, 'jenis_disabilitas'.$suffix),
                'memiliki_bpjs' => $this->value($data, 'memiliki_bpjs'.$suffix),
                'tinggal_bersama' => $this->value($data, 'tinggal_bersama'.$suffix),
            ];
            if (! $headNik || $nik !== $headNik) {
                $members[] = $member;
            }
        }

        foreach ($members as $member) {
            if (! $member['nik'] || ! $member['nama_lengkap'] || ! $member['hubungan_keluarga']) {
                throw new RuntimeException('NIK, nama, dan hubungan setiap anggota keluarga wajib diisi.');
            }
        }

        return $members;
    }

    private function resolveWilayah(array $data): ?Wilayah
    {
        if ($wilayahId = $this->value($data, 'wilayah_id')) {
            return Wilayah::query()->find($wilayahId);
        }
        if ($kode = $this->value($data, 'kode_wilayah')) {
            return Wilayah::query()->where('kode_wilayah', $kode)->first();
        }

        $lingkungan = $this->value($data, 'lingkungan');
        $rw = $this->value($data, 'rw');
        $rt = $this->value($data, 'rt');

        return $lingkungan && $rw && $rt
            ? Wilayah::query()->where('lingkungan', $lingkungan)->where('rw', $rw)->where('rt', $rt)->first()
            : null;
    }

    private function value(array $data, string $key): mixed
    {
        $value = $data[$key] ?? null;

        return is_string($value) ? trim($value) : $value;
    }

    private function isHead(array $data, string $nik): bool
    {
        $relationship = strtolower((string) $this->value($data, 'hubungan_keluarga'));

        return $nik === $this->value($data, 'nik_kepala_keluarga') || str_contains($relationship, 'kepala');
    }

    private function dateValue(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value) && (float) $value > 1) {
            return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        return Carbon::parse($value)->format('Y-m-d');
    }

    private function numberValue(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }
        $digits = preg_replace('/[^0-9.]/', '', (string) $value);

        return $digits === '' ? null : $digits;
    }

    private function booleanValue(mixed $value): ?bool
    {
        if ($value === null || $value === '') {
            return null;
        }

        return in_array(strtolower((string) $value), ['1', 'ya', 'yes', 'true', 'aktif'], true);
    }
}
