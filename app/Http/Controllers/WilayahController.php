<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWilayahRequest;
use App\Http\Requests\UpdateWilayahRequest;
use App\Models\Wilayah;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WilayahController extends Controller
{
    public function index(): View
    {
        return view('wilayah.index', [
            'wilayah' => Wilayah::query()
                ->orderBy('lingkungan')
                ->orderBy('rw')
                ->orderBy('rt')
                ->paginate(4)
                ->withQueryString(),
        ]);
    }

    public function show(Wilayah $wilayah): View
    {
        $wilayah->load(['keluarga' => fn ($query) => $query
            ->where('status_aktif', true)
            ->with(['penduduk' => fn ($residents) => $residents->where('status_aktif', true), 'penerimaBantuan.jenisBantuan'])]);

        $families = $wilayah->keluarga;
        $residents = $families->flatMap->penduduk;
        $ageGroups = ['Bayi/balita (0-5)' => 0, 'Anak (6-12)' => 0, 'Remaja (13-17)' => 0, 'Dewasa (18-59)' => 0, 'Lansia (60+)' => 0, 'Usia tidak diketahui' => 0];

        foreach ($residents as $resident) {
            $age = $resident->tanggal_lahir?->age;
            $group = match (true) {
                $age === null => 'Usia tidak diketahui',
                $age <= 5 => 'Bayi/balita (0-5)',
                $age <= 12 => 'Anak (6-12)',
                $age <= 17 => 'Remaja (13-17)',
                $age <= 59 => 'Dewasa (18-59)',
                default => 'Lansia (60+)',
            };
            $ageGroups[$group]++;
        }

        $genderGroups = $residents->groupBy(fn ($resident) => match (strtolower(trim((string) $resident->jenis_kelamin))) {
            'laki-laki', 'laki laki', 'laki_laki' => 'Laki-laki',
            'perempuan', 'wanita' => 'Perempuan',
            default => 'Tidak diketahui',
        })->map->count();
        $educationGroups = $residents->groupBy(fn ($resident) => $resident->pendidikan_terakhir ?: 'Tidak diketahui')->map->count()->sortDesc();
        $assistance = $families->flatMap->penerimaBantuan;
        $voters = $residents->filter(function ($resident): bool {
            $age = $resident->tanggal_lahir?->age;
            $maritalStatus = strtolower((string) $resident->status_perkawinan);

            return ($age !== null && $age >= 17) || str_contains($maritalStatus, 'kawin');
        });

        return view('wilayah.show', [
            'wilayah' => $wilayah,
            'families' => $families,
            'residents' => $residents,
            'ageGroups' => $ageGroups,
            'genderGroups' => $genderGroups,
            'educationGroups' => $educationGroups,
            'assistance' => $assistance,
            'voters' => $voters,
        ]);
    }

    public function referenceKelurahanMap(string $map): BinaryFileResponse
    {
        $filename = config("map-references.kelurahan.{$map}");
        abort_unless(is_string($filename), 404);

        $root = realpath(base_path('docs/PETA KELURAHAN BONGKI'));
        $path = realpath(base_path('docs/PETA KELURAHAN BONGKI/'.$filename));

        abort_unless(
            $root !== false
                && $path !== false
                && str_starts_with(strtolower($path), strtolower($root.DIRECTORY_SEPARATOR))
                && is_file($path),
            404
        );

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function store(StoreWilayahRequest $request): RedirectResponse
    {
        Wilayah::create($request->validated());

        return to_route('wilayah.index')->with('success', 'Wilayah berhasil ditambahkan.');
    }

    public function update(UpdateWilayahRequest $request, Wilayah $wilayah): RedirectResponse
    {
        $wilayah->update($request->validated());

        return to_route('wilayah.index')->with('success', 'Wilayah berhasil diperbarui.');
    }

    public function destroy(Wilayah $wilayah): RedirectResponse
    {
        $wilayah->delete();

        return to_route('wilayah.index')->with('success', 'Wilayah berhasil dihapus.');
    }
}
