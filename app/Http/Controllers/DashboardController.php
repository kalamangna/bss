<?php

namespace App\Http\Controllers;

use App\Models\Keluarga;
use App\Models\KeluargaDesilDtsn;
use App\Models\AuditLog;
use App\Models\KesehatanKeluarga;
use App\Models\KesehatanPenduduk;
use App\Models\LaporBongki;
use App\Models\PenerimaBantuan;
use App\Models\Penduduk;
use App\Models\PermohonanLayanan;
use App\Models\SystemNotification;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $role = $user?->role?->name;
        $activeResidents = Penduduk::query()->where('status_aktif', true);
        $activeFamilies = Keluarga::query()->where('status_aktif', true);
        $donutPalette = [
            'green' => '#4f8178',
            'blue' => '#527b91',
            'orange' => '#bd7044',
            'pink' => '#a15e70',
            'purple' => '#817184',
            'sky' => '#7b9b9d',
            'slate' => '#9a9287',
        ];
        $ageGroups = [
            '0-5 tahun' => ['count' => 0, 'color' => $donutPalette['green']],
            '6-12 tahun' => ['count' => 0, 'color' => $donutPalette['blue']],
            '13-17 tahun' => ['count' => 0, 'color' => $donutPalette['orange']],
            '18-59 tahun' => ['count' => 0, 'color' => $donutPalette['pink']],
            '60+ tahun' => ['count' => 0, 'color' => $donutPalette['purple']],
            'Tidak diketahui' => ['count' => 0, 'color' => $donutPalette['slate']],
        ];

        (clone $activeResidents)
            ->select('tanggal_lahir')
            ->get()
            ->each(function (Penduduk $person) use (&$ageGroups): void {
                $age = $person->tanggal_lahir?->age;
                $group = match (true) {
                    $age === null => 'Tidak diketahui',
                    $age <= 5 => '0-5 tahun',
                    $age <= 12 => '6-12 tahun',
                    $age <= 17 => '13-17 tahun',
                    $age <= 59 => '18-59 tahun',
                    default => '60+ tahun',
                };
                $ageGroups[$group]['count']++;
            });

        $ageTotal = array_sum(array_column($ageGroups, 'count'));
        $ageOffset = 0;
        $ageSegments = collect($ageGroups)->map(function (array $group, string $label) use (&$ageOffset, $ageTotal): array {
            $percentage = $ageTotal > 0 ? ($group['count'] / $ageTotal) * 100 : 0;
            $segment = [
                'label' => $label,
                'count' => $group['count'],
                'color' => $group['color'],
                'start' => $ageOffset,
                'end' => $ageOffset + $percentage,
                'percentage' => $percentage,
            ];
            $ageOffset += $percentage;
            return $segment;
        })->values();
        $ageSegments = $ageSegments->map(function (array $segment): array {
            $segment['query'] = match ($segment['label']) {
                '0-5 tahun' => ['age_max' => 5],
                '6-12 tahun' => ['age_min' => 6, 'age_max' => 12],
                '13-17 tahun' => ['age_min' => 13, 'age_max' => 17],
                '18-59 tahun' => ['age_min' => 18, 'age_max' => 59],
                '60+ tahun' => ['age_min' => 60],
                default => ['age_unknown' => 1],
            };

            return $segment;
        });

        $genderGroups = [
            'Laki-laki' => ['count' => 0, 'color' => $donutPalette['green']],
            'Perempuan' => ['count' => 0, 'color' => $donutPalette['blue']],
            'Tidak diketahui' => ['count' => 0, 'color' => $donutPalette['slate']],
        ];
        (clone $activeResidents)
            ->select('jenis_kelamin')
            ->get()
            ->each(function (Penduduk $person) use (&$genderGroups): void {
                $gender = strtolower(trim((string) $person->jenis_kelamin));
                $group = match ($gender) {
                    'laki-laki', 'laki laki', 'laki_laki' => 'Laki-laki',
                    'perempuan', 'wanita' => 'Perempuan',
                    default => 'Tidak diketahui',
                };
                $genderGroups[$group]['count']++;
            });
        $genderTotal = array_sum(array_column($genderGroups, 'count'));
        $genderOffset = 0;
        $genderSegments = collect($genderGroups)->map(function (array $group, string $label) use (&$genderOffset, $genderTotal): array {
            $percentage = $genderTotal > 0 ? ($group['count'] / $genderTotal) * 100 : 0;
            $segment = ['label' => $label, 'count' => $group['count'], 'color' => $group['color'], 'start' => $genderOffset, 'end' => $genderOffset + $percentage, 'percentage' => $percentage];
            $genderOffset += $percentage;
            return $segment;
        })->values();
        $genderSegments = $genderSegments->map(function (array $segment): array {
            $segment['query'] = $segment['label'] === 'Tidak diketahui'
                ? ['jenis_kelamin_unknown' => 1]
                : ['jenis_kelamin' => $segment['label']];

            return $segment;
        });

        $residentProfiles = (clone $activeResidents)
            ->select(['tanggal_lahir', 'agama', 'status_perkawinan', 'pendidikan_terakhir', 'pekerjaan_utama'])
            ->get();
        $buildChartSegments = function ($groups, array $colors) {
            $total = $groups->sum();
            $offset = 0;

            return $groups->values()->map(function (int $count, int $index) use (&$offset, $total, $colors, $groups): array {
                $label = $groups->keys()->get($index);
                $percentage = $total > 0 ? ($count / $total) * 100 : 0;
                $segment = [
                    'label' => $label,
                    'count' => $count,
                    'color' => $colors[$index % count($colors)] ?? '#94a3b8',
                    'start' => $offset,
                    'end' => $offset + $percentage,
                    'percentage' => $percentage,
                ];
                $offset += $percentage;

                return $segment;
            })->values();
        };
        $buildCategoryGroups = function (string $field) use ($residentProfiles) {
            return $residentProfiles
                ->map(fn (Penduduk $person) => trim((string) ($person->{$field} ?: 'Tidak diketahui')))
                ->countBy()
                ->sortDesc();
        };
        $chartColors = array_column($ageGroups, 'color');
        $jobSegments = $buildChartSegments($buildCategoryGroups('pekerjaan_utama')->take(7), $chartColors);
        $educationSegments = $buildChartSegments($buildCategoryGroups('pendidikan_terakhir')->take(7), $chartColors);
        $religionSegments = $buildChartSegments($buildCategoryGroups('agama'), $chartColors)
            ->map(function (array $segment): array {
                $segment['query'] = $segment['label'] === 'Tidak diketahui'
                    ? ['agama_unknown' => 1]
                    : ['agama' => $segment['label']];

                return $segment;
            });
        $maritalColors = [
            'Belum Kawin' => $donutPalette['blue'],
            'Kawin' => $donutPalette['green'],
            'Cerai Hidup' => $donutPalette['orange'],
            'Cerai Mati' => $donutPalette['pink'],
            'Tidak diketahui' => $donutPalette['slate'],
        ];
        $maritalSegments = $buildChartSegments($buildCategoryGroups('status_perkawinan'), $chartColors)
            ->map(function (array $segment) use ($maritalColors): array {
                $segment['color'] = $maritalColors[$segment['label']] ?? $segment['color'];

                return $segment;
            })
            ->map(function (array $segment): array {
                $segment['query'] = $segment['label'] === 'Tidak diketahui'
                    ? ['status_perkawinan_unknown' => 1]
                    : ['status_perkawinan' => $segment['label']];

                return $segment;
            });
        $eligibleVoters = $residentProfiles->filter(fn (Penduduk $person) => ($person->tanggal_lahir?->age ?? 0) >= 17)->count();
        $nonEligibleVoters = max(0, $residentProfiles->count() - $eligibleVoters);
        $votingSegments = $buildChartSegments(collect([
            'Wajib pilih (>=17 th)' => $eligibleVoters,
            'Belum wajib pilih (<17 th)' => $nonEligibleVoters,
        ]), [$donutPalette['green'], $donutPalette['blue']]);
        $votingSegments = $votingSegments->map(function (array $segment): array {
            $segment['query'] = $segment['label'] === 'Wajib pilih (>=17 th)'
                ? ['age_min' => 17]
                : ['age_max' => 16];

            return $segment;
        });

        return view('dashboard', [
            'statistics' => [
                'keluarga' => (clone $activeFamilies)->count(),
                'penduduk' => (clone $activeResidents)->count(),
                'wilayah' => Wilayah::query()->where('status_aktif', true)->count(),
                'bantuan' => PenerimaBantuan::query()->whereHas('keluarga', fn ($query) => $query->where('status_aktif', true))->distinct('keluarga_id')->count('keluarga_id'),
                'persuratan' => PermohonanLayanan::query()->count(),
                'lapor_bongki' => LaporBongki::query()->count(),
                'desil_dtsn' => KeluargaDesilDtsn::query()->distinct('keluarga_id')->count('keluarga_id'),
                'kesehatan_keluarga' => KesehatanKeluarga::query()->count(),
                'kesehatan_penduduk' => KesehatanPenduduk::query()->distinct('penduduk_id')->count('penduduk_id'),
            ],
            'ageSegments' => $ageSegments,
            'ageTotal' => $ageTotal,
            'genderSegments' => $genderSegments,
            'genderTotal' => $genderTotal,
            'jobSegments' => $jobSegments,
            'educationSegments' => $educationSegments,
            'religionSegments' => $religionSegments,
            'maritalSegments' => $maritalSegments,
            'votingSegments' => $votingSegments,
            'votingTotal' => $eligibleVoters + $nonEligibleVoters,
            'wilayahSummary' => Wilayah::query()
                ->where('status_aktif', true)
                ->withCount(['keluarga' => fn ($query) => $query->where('status_aktif', true)])
                ->withCount(['keluarga as penduduk_count' => fn ($query) => $query
                    ->where('keluarga.status_aktif', true)
                    ->join('penduduk', 'penduduk.keluarga_id', '=', 'keluarga.id')
                    ->where('penduduk.status_aktif', true)])
                ->orderByDesc('keluarga_count')
                ->orderBy('lingkungan')
                ->limit(6)
                ->get(),
            'recentNotifications' => SystemNotification::query()
                ->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $user?->id))
                ->latest()
                ->limit(5)
                ->get(),
            'recentAuditLogs' => in_array($role, ['SUPER ADMIN', 'ADMIN', 'PIMPINAN'], true)
                ? AuditLog::query()->with('user')->latest('created_at')->limit(5)->get()
                : collect(),
            'role' => $role,
        ]);
    }
}