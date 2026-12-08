<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\JenisLayananPublik;
use App\Models\Penduduk;
use App\Models\Pengumuman;
use App\Models\Wilayah;
use App\Services\PublicStatisticsService;
use Illuminate\View\View;

class PublicHomeController extends Controller
{
    public function __invoke(PublicStatisticsService $statisticsService): View
    {
        $struktur = Jabatan::query()
            ->whereNull('parent_id')
            ->where('status_aktif', true)
            ->with(['aparaturAktif', 'childrenRecursive'])
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();
        $positions = collect();
        $flattenPositions = function ($jabatans, int $depth = 0) use (&$flattenPositions, $positions): void {
            foreach ($jabatans as $jabatan) {
                $positions->push(['jabatan' => $jabatan, 'depth' => $depth]);
                $flattenPositions($jabatan->childrenRecursive, $depth + 1);
            }
        };
        $flattenPositions($struktur);
        $leadership = $positions->filter(fn (array $position): bool => in_array($position['jabatan']->nama, ['Lurah', 'Sekretaris Lurah', 'Sekretaris'], true))->values();
        $environmentLeaders = $positions->filter(fn (array $position): bool => str_starts_with($position['jabatan']->nama, 'Kepala Lingkungan'))->values();
        foreach ($environmentLeaders as $environmentLeader) {
            $this->groupRtsUnderRw($environmentLeader['jabatan']);
        }

        $environmentPositionIds = [];
        $collectEnvironmentPositionIds = function (Jabatan $jabatan) use (&$collectEnvironmentPositionIds, &$environmentPositionIds): void {
            $environmentPositionIds[] = $jabatan->id;

            foreach ($jabatan->childrenRecursive as $child) {
                $collectEnvironmentPositionIds($child);
            }
        };
        $environmentLeaders->each(fn (array $position) => $collectEnvironmentPositionIds($position['jabatan']));
        $otherPositions = $positions->reject(fn (array $position): bool => in_array($position['jabatan']->nama, ['Lurah', 'Sekretaris Lurah', 'Sekretaris'], true)
            || in_array($position['jabatan']->id, $environmentPositionIds, true))->values();
        $secretary = $leadership->first(fn (array $position): bool => in_array($position['jabatan']->nama, ['Sekretaris Lurah', 'Sekretaris'], true));
        $sectionHeads = $secretary
            ? $otherPositions->filter(fn (array $position): bool => $position['jabatan']->parent_id === $secretary['jabatan']->id)->values()
            : collect();
        $sections = $sectionHeads->map(function (array $head) use ($otherPositions): array {
            $staff = $otherPositions
                ->filter(fn (array $position): bool => $position['jabatan']->parent_id === $head['jabatan']->id)
                ->sortBy(fn (array $position): array => [
                    str_contains(strtolower($position['jabatan']->nama), 'penata') ? 0
                        : (str_contains(strtolower($position['jabatan']->nama), 'operator') ? 1 : 2),
                    $position['jabatan']->urutan,
                    strtolower($position['jabatan']->nama),
                ])
                ->values();

            return [
                'head' => $head,
                'staff' => $staff,
            ];
        })->values();
        $sectionPositionIds = $sections
            ->flatMap(fn (array $section): array => [
                $section['head']['jabatan']->id,
                ...$section['staff']->map(fn (array $staff): int => $staff['jabatan']->id)->all(),
            ])
            ->all();
        $unassignedPositions = $otherPositions
            ->reject(fn (array $position): bool => in_array($position['jabatan']->id, $sectionPositionIds, true))
            ->values();
        $structureGroups = collect([
            ['title' => 'Pimpinan Kelurahan', 'icon' => 'home', 'theme' => 'emerald', 'positions' => $leadership, 'open' => false],
            ['title' => 'Kepala Seksi & Staf', 'icon' => 'users', 'theme' => 'violet', 'positions' => $unassignedPositions, 'sections' => $sections, 'open' => false],
            ['title' => 'Kepala Lingkungan', 'icon' => 'home', 'theme' => 'orange', 'positions' => $environmentLeaders, 'open' => true],
        ])->filter(fn (array $group): bool => $group['positions']->isNotEmpty()
            || ! empty($group['sections'] ?? []))->values();

        return view('public.home', [
            'structureGroups' => $structureGroups,
            'statistics' => $statisticsService->get(),
            'pengumumen' => Pengumuman::query()
                ->publiclyVisible()
                ->orderByDesc('tanggal_publish')
                ->latest()
                ->limit(3)
                ->get(),
            'layananPublik' => JenisLayananPublik::query()
                ->where('status_aktif', true)
                ->orderBy('urutan')
                ->get(),
            ...$this->residentMapData(),
        ]);
    }

    private function groupRtsUnderRw(Jabatan $jabatan): void
    {
        $children = $jabatan->childrenRecursive;
        $rwPositions = $children->filter(fn (Jabatan $child): bool => preg_match('/\bRW\s*0*\d+\b/i', $child->nama) === 1
            && preg_match('/\bRT\s*0*\d+\b/i', $child->nama) !== 1);
        $movedRtIds = [];

        foreach ($children as $child) {
            if (preg_match('/\bRT\s*0*\d+\b/i', $child->nama) !== 1
                || preg_match('/\bRW\s*0*(\d+)\b/i', $child->nama, $matches) !== 1) {
                continue;
            }

            $rwNumber = (int) $matches[1];
            $rwPosition = $rwPositions->first(fn (Jabatan $rw): bool => preg_match('/\bRW\s*0*(\d+)\b/i', $rw->nama, $rwMatches) === 1
                && (int) $rwMatches[1] === $rwNumber);

            if (! $rwPosition) {
                continue;
            }

            $rwChildren = $rwPosition->childrenRecursive;
            if (! $rwChildren->contains('id', $child->id)) {
                $rwPosition->setRelation(
                    'childrenRecursive',
                    $rwChildren->push($child)->sortBy([
                        ['urutan', 'asc'],
                        ['nama', 'asc'],
                    ])->values(),
                );
            }

            $movedRtIds[] = $child->id;
        }

        if ($movedRtIds !== []) {
            $jabatan->setRelation(
                'childrenRecursive',
                $children->reject(fn (Jabatan $child): bool => in_array($child->id, $movedRtIds, true))->values(),
            );
        }

        foreach ($jabatan->childrenRecursive as $child) {
            $this->groupRtsUnderRw($child);
        }
    }

    private function residentMapData(): array
    {
        $residents = Penduduk::query()
            ->where('status_aktif', true)
            ->whereHas('keluarga', fn ($query) => $query->where('status_aktif', true))
            ->with(['keluarga.wilayah', 'keluarga.rumah', 'kesehatan'])
            ->orderBy('nama_lengkap')
            ->get();

        $mapPoints = $residents->map(function (Penduduk $resident): array {
            $family = $resident->keluarga;
            $house = $family?->rumah->first(fn ($item) => $item->latitude !== null && $item->longitude !== null);
            $latestHealth = $resident->kesehatan->sortByDesc('id')->first();
            $healthText = strtolower(trim(implode(' ', array_filter([
                $latestHealth?->kategori_khusus,
                $latestHealth?->status_kehamilan,
            ]))));
            $age = $resident->tanggal_lahir && ! $resident->tanggal_lahir->isFuture()
                ? $resident->tanggal_lahir->age
                : null;
            $categories = match (true) {
                $age !== null && $age <= 5 => ['Bayi/Balita'],
                $age !== null && $age >= 60 => ['Lansia'],
                $age !== null && $age >= 18 => ['Dewasa'],
                default => [],
            };

            if (str_contains($healthText, 'hamil')) {
                $categories[] = 'Ibu Hamil';
            }

            return [
                'name' => $resident->nama_lengkap ?: 'Tanpa nama',
                'nik' => $this->maskIdentifier($resident->nik),
                'noKk' => $this->maskIdentifier($family?->no_kk),
                'categories' => array_values(array_unique($categories)),
                'gender' => $resident->jenis_kelamin ?: 'Belum diisi',
                'age' => $resident->usiaLabel() ?: 'Belum diketahui',
                'environment' => $family?->wilayah?->lingkungan ?: 'Belum diisi',
                'rt' => $family?->wilayah?->rt ?: '-',
                'rw' => $family?->wilayah?->rw ?: '-',
                'locationStatus' => $house ? 'Sudah memiliki lokasi' : 'Belum memiliki lokasi',
                'relationship' => $resident->hubungan_keluarga ?: 'Belum diisi',
                'latitude' => $house ? (float) $house->latitude : null,
                'longitude' => $house ? (float) $house->longitude : null,
            ];
        })->values();

        $wilayahFilters = Wilayah::query()
            ->where('status_aktif', true)
            ->orderBy('lingkungan')
            ->orderBy('rw')
            ->orderBy('rt')
            ->get(['lingkungan', 'rw', 'rt'])
            ->groupBy('lingkungan')
            ->map(fn ($environmentRows) => $environmentRows
                ->groupBy('rw')
                ->map(fn ($rwRows) => $rwRows->pluck('rt')->unique()->values())
                ->sortKeys())
            ->sortKeys();

        return [
            'mapPoints' => $mapPoints,
            'totalResidents' => $residents->count(),
            'locatedResidents' => $mapPoints->filter(fn (array $point) => $point['latitude'] !== null && $point['longitude'] !== null)
                ->map(fn (array $point) => $point['latitude'].','.$point['longitude'])
                ->unique()
                ->count(),
            'lingkunganOptions' => $wilayahFilters->keys()->values(),
            'wilayahFilters' => $wilayahFilters,
        ];
    }

    private function maskIdentifier(?string $identifier): string
    {
        $identifier = trim((string) $identifier);

        if ($identifier === '') {
            return '-';
        }

        if (mb_strlen($identifier) <= 8) {
            return str_repeat('*', mb_strlen($identifier));
        }

        return mb_substr($identifier, 0, 4)
            .str_repeat('*', mb_strlen($identifier) - 8)
            .mb_substr($identifier, -4);
    }
}
