<?php

namespace App\Services;

use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class PublicStatisticsService
{
    private const PALETTE = [
        'green' => '#00a36c',
        'blue' => '#2563eb',
        'orange' => '#f59e0b',
        'pink' => '#db2777',
        'purple' => '#7c3aed',
        'sky' => '#0ea5e9',
        'slate' => '#94a3b8',
    ];

    public function get(): array
    {
        $activeResidents = $this->activeResidents();
        $ageCounts = [
            '0-5 tahun' => 0,
            '6-12 tahun' => 0,
            '13-17 tahun' => 0,
            '18-59 tahun' => 0,
            '60+ tahun' => 0,
            'Tidak diketahui' => 0,
        ];
        $genderCounts = [
            'Laki-laki' => 0,
            'Perempuan' => 0,
            'Tidak diketahui' => 0,
        ];

        (clone $activeResidents)
            ->select(['tanggal_lahir', 'jenis_kelamin'])
            ->cursor()
            ->each(function (Penduduk $resident) use (&$ageCounts, &$genderCounts): void {
                $age = $resident->tanggal_lahir && ! $resident->tanggal_lahir->isFuture()
                    ? $resident->tanggal_lahir->age
                    : null;
                $ageGroup = match (true) {
                    $age === null => 'Tidak diketahui',
                    $age <= 5 => '0-5 tahun',
                    $age <= 12 => '6-12 tahun',
                    $age <= 17 => '13-17 tahun',
                    $age <= 59 => '18-59 tahun',
                    default => '60+ tahun',
                };
                $ageCounts[$ageGroup]++;

                $gender = strtolower(trim((string) $resident->jenis_kelamin));
                $genderGroup = match ($gender) {
                    'laki-laki', 'laki laki', 'laki_laki' => 'Laki-laki',
                    'perempuan', 'wanita' => 'Perempuan',
                    default => 'Tidak diketahui',
                };
                $genderCounts[$genderGroup]++;
            });

        $ageGroups = $this->chartItems($ageCounts, array_values(self::PALETTE));
        $eligibleVoters = $ageCounts['13-17 tahun'] + $ageCounts['18-59 tahun'] + $ageCounts['60+ tahun'];
        $voting = $this->chartItems([
            'Wajib pilih (>=17 tahun)' => $eligibleVoters,
            'Belum wajib pilih (<17 tahun)' => $ageCounts['0-5 tahun'] + $ageCounts['6-12 tahun'],
            'Tanggal lahir tidak diketahui' => $ageCounts['Tidak diketahui'],
        ], [self::PALETTE['green'], self::PALETTE['blue'], self::PALETTE['slate']]);
        $activeWilayah = Wilayah::query()->where('status_aktif', true);

        $populationByEnvironment = DB::table('wilayah as w')
            ->leftJoin('keluarga as k', function ($join): void {
                $join->on('k.wilayah_id', '=', 'w.id')
                    ->where('k.status_aktif', true);
            })
            ->leftJoin('penduduk as p', function ($join): void {
                $join->on('p.keluarga_id', '=', 'k.id')
                    ->where('p.status_aktif', true);
            })
            ->where('w.status_aktif', true)
            ->select('w.lingkungan as label')
            ->selectRaw('COUNT(DISTINCT p.id) as total')
            ->groupBy('w.lingkungan')
            ->orderBy('w.lingkungan')
            ->get()
            ->map(fn (object $row): array => ['label' => $row->label, 'total' => (int) $row->total])
            ->all();

        $territoryByEnvironment = (clone $activeWilayah)
            ->select('lingkungan as label')
            ->selectRaw('COUNT(DISTINCT rt) as rt, COUNT(DISTINCT rw) as rw')
            ->groupBy('lingkungan')
            ->orderBy('lingkungan')
            ->get()
            ->map(fn (object $row): array => [
                'label' => $row->label,
                'rt' => (int) $row->rt,
                'rw' => (int) $row->rw,
            ])
            ->all();

        return [
            'totalResidents' => (clone $activeResidents)->count(),
            'totalFamilies' => Keluarga::query()->where('status_aktif', true)->count(),
            'totalEnvironments' => count($territoryByEnvironment),
            'employment' => $this->groupedResidents($activeResidents, 'pekerjaan_utama'),
            'gender' => $this->chartItems($genderCounts, [self::PALETTE['green'], self::PALETTE['blue'], self::PALETTE['slate']]),
            'religion' => $this->groupedResidents($activeResidents, 'agama'),
            'maritalStatus' => $this->maritalStatus($activeResidents),
            'ageGroups' => $ageGroups,
            'education' => $this->groupedResidents($activeResidents, 'pendidikan_terakhir'),
            'voting' => $voting,
            'territoryByEnvironment' => $territoryByEnvironment,
            'populationByEnvironment' => $populationByEnvironment,
        ];
    }

    private function activeResidents(): Builder
    {
        return Penduduk::query()
            ->where('status_aktif', true)
            ->whereHas('keluarga', fn (Builder $query) => $query->where('status_aktif', true));
    }

    /**
     * @return list<array{label: string, total: int, color: string, percentage: float}>
     */
    private function groupedResidents(Builder $residents, string $column): array
    {
        $counts = (clone $residents)
            ->selectRaw("COALESCE(NULLIF(TRIM({$column}), ''), 'Tidak diketahui') as label, COUNT(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->orderBy('label')
            ->get()
            ->mapWithKeys(fn (object $row): array => [$row->label => (int) $row->total])
            ->all();

        arsort($counts);
        if (! in_array($column, ['pekerjaan_utama', 'pendidikan_terakhir'], true)) {
            return $this->chartItems($counts, array_values(self::PALETTE));
        }

        $top = array_slice($counts, 0, 7, true);
        $otherCount = array_sum(array_slice($counts, 7, null, true));

        if ($otherCount > 0) {
            $top['Lainnya'] = $otherCount;
        }

        return $this->chartItems($top, array_values(self::PALETTE));
    }

    /**
     * @param  array<string, int>  $counts
     * @param  list<string>  $colors
     * @return list<array{label: string, total: int, color: string, percentage: float}>
     */
    private function chartItems(array $counts, array $colors): array
    {
        $total = array_sum($counts);
        $items = [];

        foreach ($counts as $label => $count) {
            $index = count($items);
            $items[] = [
                'label' => $label,
                'total' => $count,
                'color' => $colors[$index % count($colors)],
                'percentage' => $total > 0 ? ($count / $total) * 100 : 0,
            ];
        }

        return $items;
    }

    /**
     * @return list<array{label: string, total: int, color: string, percentage: float}>
     */
    private function maritalStatus(Builder $residents): array
    {
        $colors = [
            'Belum Kawin' => self::PALETTE['blue'],
            'Kawin' => self::PALETTE['green'],
            'Cerai Hidup' => self::PALETTE['orange'],
            'Cerai Mati' => self::PALETTE['pink'],
            'Tidak diketahui' => self::PALETTE['slate'],
        ];
        $items = $this->groupedResidents($residents, 'status_perkawinan');

        return array_map(fn (array $item): array => [
            ...$item,
            'color' => $colors[$item['label']] ?? $item['color'],
        ], $items);
    }
}
