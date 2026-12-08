<?php

namespace Database\Seeders;

use App\Models\JenisLayananPublik;
use Illuminate\Database\Seeder;

class JenisLayananPublikSeeder extends Seeder
{
    public function run(): void
    {
        $layanan = [
            [
                'kode' => 'LP-01',
                'slug' => 'keterangan-usaha',
                'nama_layanan' => 'Keterangan Usaha',
                'deskripsi' => 'Surat keterangan untuk keperluan administrasi usaha.',
                'persyaratan' => 'KTP, KK, surat pengantar RT/RW/Kelurahan, dan bukti tempat usaha.',
            ],
            [
                'kode' => 'LP-02',
                'slug' => 'belum-menikah',
                'nama_layanan' => 'Surat Keterangan Belum Menikah',
                'deskripsi' => 'Surat keterangan status belum menikah.',
                'persyaratan' => 'KTP, KK, dan surat pengantar RT/RW/Kelurahan.',
            ],
            [
                'kode' => 'LP-03',
                'slug' => 'domisili',
                'nama_layanan' => 'Surat Keterangan Domisili',
                'deskripsi' => 'Surat keterangan tempat tinggal pemohon.',
                'persyaratan' => 'KTP, KK, dan surat pengantar RT/RW/Kelurahan.',
            ],
            [
                'kode' => 'LP-04',
                'slug' => 'keterangan-kematian',
                'nama_layanan' => 'Surat Keterangan Kematian',
                'deskripsi' => 'Surat keterangan peristiwa kematian untuk keperluan administrasi.',
                'persyaratan' => 'KTP pelapor, KK almarhum/almarhumah, dan surat keterangan kematian dari rumah sakit atau pihak berwenang.',
            ],
            [
                'kode' => 'LP-05',
                'slug' => 'orang-yang-sama',
                'nama_layanan' => 'Surat Keterangan Orang Yang Sama',
                'deskripsi' => 'Surat keterangan bahwa perbedaan identitas merujuk pada orang yang sama.',
                'persyaratan' => 'KTP, KK, dan surat pengantar RT/RW/Kelurahan.',
            ],
            [
                'kode' => 'LP-06',
                'slug' => 'tidak-mampu',
                'nama_layanan' => 'Surat Keterangan Tidak Mampu',
                'deskripsi' => 'Surat keterangan untuk keperluan administrasi sesuai kebutuhan pemohon.',
                'persyaratan' => 'KTP, KK, surat pengantar RT/RW/Kelurahan, dan dokumen pendukung sesuai keperluan.',
            ],
        ];

        foreach ($layanan as $index => $data) {
            JenisLayananPublik::query()->updateOrCreate(
                ['kode' => $data['kode']],
                [...$data, 'urutan' => $index + 1, 'status_aktif' => true],
            );
        }
    }
}
