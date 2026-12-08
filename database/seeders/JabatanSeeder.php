<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        $lurah = $this->jabatan('Lurah', null, 1);
        $sekretaris = $this->jabatan('Sekretaris Lurah', $lurah->id, 2, ['Sekretaris']);

        $kasiPemerintahan = $this->jabatan('Kasi Pemerintahan', $sekretaris->id, 3);
        $kasiPelayanan = $this->jabatan('Kasi Pelayanan Umum', $sekretaris->id, 4, ['Kasi Pelayanan']);
        $kasiPemberdayaan = $this->jabatan('Kasi PMD', $sekretaris->id, 5, ['Kasi Pemberdayaan Masyarakat']);

        foreach ([
            'Paruntu' => 10,
            'Benteng' => 11,
            'Popanda' => 12,
            'Samaenre' => 13,
        ] as $lingkungan => $urutan) {
            $this->jabatan('Kepala Lingkungan '.$lingkungan, $lurah->id, $urutan);
        }

        $this->jabatan('Staf Seksi Pemerintahan', $kasiPemerintahan->id, 20, ['Staf Pemerintahan']);
        $this->jabatan('Staf Seksi Pelayanan Umum', $kasiPelayanan->id, 21, ['Staf Pelayanan']);
        $this->jabatan('Staf Seksi PMD', $kasiPemberdayaan->id, 22, ['Staf Pemberdayaan Masyarakat']);
    }

    /**
     * @param  list<string>  $aliases
     */
    private function jabatan(string $nama, ?int $parentId, int $urutan, array $aliases = []): Jabatan
    {
        $jabatan = Jabatan::query()->where('nama', $nama)->first();

        if (! $jabatan && $aliases !== []) {
            $jabatan = Jabatan::query()->whereIn('nama', $aliases)->first();
        }

        if (! $jabatan) {
            $jabatan = new Jabatan();
        }

        $jabatan->fill([
            'nama' => $nama,
            'parent_id' => $parentId,
            'urutan' => $urutan,
            'status_aktif' => true,
        ])->save();

        return $jabatan;
    }
}
