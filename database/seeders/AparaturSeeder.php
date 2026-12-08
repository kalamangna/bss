<?php

namespace Database\Seeders;

use App\Models\Aparatur;
use App\Models\Jabatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class AparaturSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [
            ['HARYADI AZIS, S.STP.,M.Si', '19971110 202008 1 002', 'Lurah', 'MxCskBm0E4APkuZxi7RA5vYaCEVPzLVs1AQkPpRX.jpg'],
            ['USMAN L, S.Sos', '19721119 201001 1 003', 'Sekretaris Lurah', '6Hf40MeRtHS8vIaCr4E2NYhFxnd2LMKK52BSdgDU.jpg'],
            ['RUKMINI, S.Kep', '19890215 201101 2 007', 'Kasi Pelayanan Umum', 'KjdvUG0ZCaxDNpctIjVkf57uEoWHkHLj4TDITi9F.jpg'],
            ['FIRMAN, S.E', '19800313 200901 1 007', 'Kasi Pemerintahan', 'W5Vhpbcvg5EztR893hGFKFTZdio991Mn0cc7uf5h.jpg'],
            ['PARTINI H, S.E.,M.Ak', '19970127 202203 2 013', 'Kasi PMD', 'UsUgE2jH8WcoyKOvCifl3vm3YGmzo6f0JsIJKHui.jpg'],
            ['NUR RAHMAT, A.Md.', '199012032019031010', 'Staf Seksi PMD', 'hYssP4PR3nRb7EabV3h1OYonIvjlsAsgG5QBxmQk.png'],
            ['ERNI RAHMAN', '19820618 202521 2 076', 'Staf Seksi PMD', 'qapAcXARcwRyaLajTwWp3P5UoOqeNO9RwOzIVQMh.jpg'],
            ['MUSTIYANTI, S.IP', '19800310 202521 2 050', 'Staf Seksi PMD', 'Es7ZJrjtmjVQOI5ohG4nDSUPpL1cJ4KjywdCxdNq.jpg'],
            ['ANDI REZA ZULFIAN, S.Sos', '19930827 202521 1 086', 'Staf Seksi Pelayanan Umum', 'gD0nxo4jh3MmHVbHrrJF9ZiimLumBNwegU1AWAhN.jpg'],
            ['ANDI WARNIDAH, S.IP', '19871128 202521 2 077', 'Staf Seksi Pelayanan Umum', '0oUAcKa4it2UfEMvnszA74zQGKT6LSkaqSRyLM8m.jpg'],
            ["MA'RIFA GS", '19860929 202521 2 105', 'Staf Seksi Pelayanan Umum', 'lnSdepmRG61eJ6ObXDuvYnvToPAHRVPBiBUfbk9E.jpg'],
            ['NURFAIKA, S.IP', '19830802 202521 2 051', 'Staf Seksi Pemerintahan', 'HNyOHCw4iublWQ7VaWOaIKlQjglYiHOFjtxcNp9w.jpg'],
            ['NUR FAUZIAH', '19860511 202521 2 056', 'Staf Seksi Pemerintahan', '4TfIFQI2WZQWvAJiz1L2z5MsYteqg5rZsAl5yno0.jpg'],
            ['ANSAR', null, 'Kepala Lingkungan Paruntu', 'nq9td6q9seHvSXj0Op8p7IgnnczilmSzgniyvEku.png'],
            ['MUHAMMAD ANWARDIN, ST', null, 'Kepala Lingkungan Benteng', 'SDrxbbtyZE8VjHNQoQy8pW8xIB75fTS51pqO6Mvg.png'],
            ['H. ANSAR, S.Pd', null, 'Kepala Lingkungan Samaenre', 'b1fatUU4DLwEDuOMdUuO8MUgEJSoXLQJ4BVBChhY.png'],
            ['BAHARUDDIN A.', null, 'Kepala Lingkungan Popanda', 'CwYAoZuI0XLkR6cFgSwDqgKvQJzNDDEOy1eW9ssl.png'],
        ];

        $sourceDirectory = base_path('docs/sipbongki/storage/app/public/perangkat');
        $destinationDirectory = storage_path('app/public/aparatur');
        File::ensureDirectoryExists($destinationDirectory);

        foreach ($officials as $order => [$name, $nip, $position, $filename]) {
            $sourcePath = $sourceDirectory.DIRECTORY_SEPARATOR.$filename;
            if (! File::exists($sourcePath)) {
                throw new RuntimeException("Foto aparatur referensi tidak ditemukan: {$filename}");
            }

            File::copy($sourcePath, $destinationDirectory.DIRECTORY_SEPARATOR.$filename);

            $jabatan = Jabatan::query()->where('nama', $position)->firstOrFail();
            Aparatur::query()->updateOrCreate(
                ['nama_lengkap' => $name],
                [
                    'nip' => $nip,
                    'jabatan_id' => $jabatan->id,
                    'foto_path' => 'aparatur/'.$filename,
                    'urutan' => $order + 1,
                    'status_aktif' => true,
                ],
            );
        }
    }
}
