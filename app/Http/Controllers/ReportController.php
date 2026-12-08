<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Aparatur;
use App\Models\Keluarga;
use App\Models\KesehatanPenduduk;
use App\Models\JenisLayananPublik;
use App\Models\PermohonanLayanan;
use App\Models\Penduduk;
use App\Models\PenerimaBantuan;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'] ?? 'keluarga';
        $pendudukReport = $type === 'penduduk' ? $this->pendudukReportData($filters) : null;

        return view('reports.index', [
            'type' => $type,
            'rows' => $pendudukReport['rows'] ?? $this->rows($filters),
            'wilayah' => Wilayah::query()->orderBy('lingkungan')->orderBy('rw')->orderBy('rt')->get(),
            'lingkungans' => Wilayah::query()
                ->whereNotNull('lingkungan')
                ->where('lingkungan', '!=', '')
                ->select('lingkungan')
                ->distinct()
                ->orderBy('lingkungan')
                ->pluck('lingkungan'),
            'filters' => $filters,
            'pendudukReport' => $pendudukReport,
            'statistics' => [
                'penduduk' => Penduduk::query()->count(),
                'keluarga' => Keluarga::query()->count(),
                'permohonan' => PermohonanLayanan::query()->count(),
                'jenis_layanan' => JenisLayananPublik::query()->where('status_aktif', true)->count(),
            ],
            'canExport' => $request->user()?->role?->hasPermission('reports.export') ?? false,
        ]);
    }

    public function preview(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'] ?? 'keluarga';
        $rows = $this->rows($filters);

        return view('reports.print', $this->printData($rows, $type, $filters));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'] ?? 'keluarga';
        $rows = $this->rows($filters);

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'wb');
            if ($rows->isNotEmpty()) {
                fputcsv($handle, array_keys($rows->first()));
                $rows->each(fn (array $row) => fputcsv($handle, $row));
            }
            fclose($handle);
        }, 'bss-'. $type .'-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportExcel(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'] ?? 'keluarga';

        return Excel::download(new ReportExport($this->rows($filters)), 'bss-'.$type.'-'.now()->format('Ymd-His').'.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'] ?? 'keluarga';
        $rows = $this->rows($filters);

        return Pdf::loadView('reports.print', $this->printData($rows, $type, $filters, true))
            ->setPaper('a4', 'landscape')
            ->download('bss-'.$type.'-'.now()->format('Ymd-His').'.pdf');
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'type' => ['nullable', 'in:keluarga,penduduk,bantuan,kesehatan'],
            'wilayah_id' => ['nullable', 'integer', 'exists:wilayah,id'],
            'lingkungan' => ['nullable', 'string', 'max:100'],
            'keyword' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:aktif,nonaktif'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
    }

    private function pendudukQuery(array $filters): Builder
    {
        return Penduduk::query()
            ->with(['keluarga.wilayah'])
            ->when($filters['keyword'] ?? null, function (Builder $query, string $keyword): void {
                $query->where(function (Builder $search) use ($keyword): void {
                    $search->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nik', 'like', "%{$keyword}%");
                });
            })
            ->when($filters['lingkungan'] ?? null, fn (Builder $query, string $lingkungan) => $query->whereHas(
                'keluarga.wilayah',
                fn (Builder $region) => $region->where('lingkungan', $lingkungan)
            ))
            ->when(isset($filters['wilayah_id']), fn (Builder $query) => $query->whereHas(
                'keluarga',
                fn (Builder $family) => $family->where('wilayah_id', $filters['wilayah_id'])
            ))
            ->when(isset($filters['status']), fn (Builder $query) => $query->where(
                'status_aktif',
                $filters['status'] === 'aktif'
            ))
            ->when($filters['from'] ?? null, fn (Builder $query, string $from) => $query->whereDate('penduduk.created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn (Builder $query, string $to) => $query->whereDate('penduduk.created_at', '<=', $to))
            ->orderBy('nama_lengkap');
    }

    private function pendudukReportData(array $filters): array
    {
        $residents = $this->pendudukQuery($filters)->get();
        $gender = $residents->groupBy(fn (Penduduk $resident) => match (strtolower(trim((string) $resident->jenis_kelamin))) {
            'laki-laki', 'laki laki', 'laki_laki', 'l' => 'laki',
            'perempuan', 'wanita', 'p' => 'perempuan',
            default => 'lainnya',
        });
        $lingkungans = Wilayah::query()
            ->whereNotNull('lingkungan')
            ->where('lingkungan', '!=', '')
            ->select('lingkungan')
            ->distinct()
            ->orderBy('lingkungan')
            ->pluck('lingkungan');
        $environmentCounts = $lingkungans->mapWithKeys(fn (string $lingkungan) => [$lingkungan => 0])->all();

        foreach ($residents as $resident) {
            $lingkungan = $resident->keluarga?->wilayah?->lingkungan;
            if ($lingkungan !== null && array_key_exists($lingkungan, $environmentCounts)) {
                $environmentCounts[$lingkungan]++;
            }
        }

        $breakdown = fn (string $attribute) => $residents
            ->countBy(fn (Penduduk $resident) => filled($resident->{$attribute}) ? trim((string) $resident->{$attribute}) : 'Tidak diketahui')
            ->sortKeys()
            ->map(fn (int $count, string $label) => ['label' => $label, 'count' => $count])
            ->values();

        return [
            'rows' => $residents->values()->map(fn (Penduduk $resident, int $index) => [
                'No' => $index + 1,
                'NIK' => $resident->nik,
                'Nama' => $resident->nama_lengkap,
                'No KK' => $resident->keluarga?->no_kk,
                'Lingkungan' => $resident->keluarga?->wilayah?->lingkungan,
                'Jenis Kelamin' => $resident->jenis_kelamin,
                'Status' => $resident->status_aktif ? 'Aktif' : 'Tidak Aktif',
            ]),
            'statistics' => [
                'total' => $residents->count(),
                'laki' => $gender->get('laki', collect())->count(),
                'perempuan' => $gender->get('perempuan', collect())->count(),
            ],
            'environmentCounts' => $environmentCounts,
            'religion' => $breakdown('agama'),
            'education' => $breakdown('pendidikan_terakhir'),
            'occupation' => $breakdown('pekerjaan_utama'),
        ];
    }

    private function printData(Collection $rows, string $type, array $filters, bool $pdfMode = false): array
    {
        $definitions = [
            'keluarga' => [
                'title' => 'Laporan Data Kartu Keluarga',
                'columns' => ['No', 'No KK', 'NIK', 'Kepala Keluarga', 'Wilayah', 'RW', 'RT', 'Anggota'],
            ],
            'penduduk' => [
                'title' => 'Laporan Data Penduduk',
                'columns' => ['No', 'NIK', 'Nama', 'No KK', 'Lingkungan', 'Jenis Kelamin', 'Status'],
            ],
            'bantuan' => [
                'title' => 'Laporan Penerima Bantuan',
                'columns' => ['No KK', 'Bantuan', 'Status', 'Tanggal Mulai'],
            ],
            'kesehatan' => [
                'title' => 'Laporan Data Kesehatan Penduduk',
                'columns' => ['Penduduk', 'Status', 'Kategori', 'Stunting'],
            ],
        ];
        $definition = $definitions[$type] ?? $definitions['keluarga'];
        $wilayah = isset($filters['wilayah_id']) ? Wilayah::query()->find($filters['wilayah_id']) : null;
        $signatories = Aparatur::query()
            ->with('jabatan')
            ->where('status_aktif', true)
            ->whereHas('jabatan', fn (Builder $query) => $query
                ->where('status_aktif', true)
                ->whereIn('nama', ['Lurah', 'Kasi Pemerintahan']))
            ->orderBy('urutan')
            ->orderBy('nama_lengkap')
            ->get()
            ->keyBy(fn (Aparatur $official) => $official->jabatan?->nama);

        return [
            'rows' => $rows,
            'type' => $type,
            'filters' => $filters,
            'title' => $definition['title'],
            'columns' => $definition['columns'],
            'wilayahLabel' => $filters['lingkungan'] ?? ($wilayah
                ? $wilayah->lingkungan.' / RW '.$wilayah->rw.' / RT '.$wilayah->rt
                : 'Semua wilayah'),
            'generatedAt' => now()->locale('id')->translatedFormat('d F Y H:i').' WITA',
            'pdfMode' => $pdfMode,
            'signatories' => [
                'lurah' => $signatories->get('Lurah'),
                'reporter' => $signatories->get('Kasi Pemerintahan'),
            ],
        ];
    }

    private function rows(array $filters)
    {
        $type = $filters['type'] ?? 'keluarga';
        $wilayahId = $filters['wilayah_id'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        if ($type === 'penduduk') {
            return $this->pendudukQuery($filters)->get()->values()->map(fn (Penduduk $item, int $index) => [
                'No' => $index + 1,
                'NIK' => $item->nik,
                'Nama' => $item->nama_lengkap,
                'No KK' => $item->keluarga?->no_kk,
                'Lingkungan' => $item->keluarga?->wilayah?->lingkungan,
                'Jenis Kelamin' => $item->jenis_kelamin,
                'Status' => $item->status_aktif ? 'Aktif' : 'Tidak Aktif',
            ]);
        }

        if ($type === 'bantuan') {
            return PenerimaBantuan::query()->with(['keluarga.wilayah', 'jenisBantuan'])->when($wilayahId, fn ($query) => $query->whereHas('keluarga', fn ($family) => $family->where('wilayah_id', $wilayahId)))->when($from, fn ($query) => $query->whereDate('tanggal_mulai', '>=', $from))->when($to, fn ($query) => $query->whereDate('tanggal_mulai', '<=', $to))->latest('tanggal_mulai')->get()->map(fn (PenerimaBantuan $item) => ['No KK' => $item->keluarga?->no_kk, 'Bantuan' => $item->jenisBantuan?->nama_bantuan, 'Status' => $item->status, 'Tanggal Mulai' => $item->tanggal_mulai?->format('Y-m-d')]);
        }

        if ($type === 'kesehatan') {
            return KesehatanPenduduk::query()->with('penduduk.keluarga.wilayah')->when($wilayahId, fn ($query) => $query->whereHas('penduduk.keluarga', fn ($family) => $family->where('wilayah_id', $wilayahId)))->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to))->latest()->get()->map(fn (KesehatanPenduduk $item) => ['Penduduk' => $item->penduduk?->nama_lengkap, 'Status' => $item->status_kesehatan, 'Kategori' => $item->kategori_khusus, 'Stunting' => $item->indikasi_stunting ? 'Ya' : 'Tidak']);
        }

        return Keluarga::query()->with(['wilayah', 'penduduk'])->when($wilayahId, fn ($query) => $query->where('wilayah_id', $wilayahId))->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to))->orderBy('no_kk')->get()->values()->map(fn (Keluarga $item, int $index) => ['No' => $index + 1, 'No KK' => $item->no_kk, 'NIK' => $item->nik_kepala_keluarga, 'Kepala Keluarga' => $item->nama_kepala_keluarga, 'Wilayah' => $item->wilayah?->lingkungan ?? '-', 'RW' => $item->wilayah?->getAttribute('rw') ?? '-', 'RT' => $item->wilayah?->getAttribute('rt') ?? '-', 'Anggota' => $item->penduduk->where('hubungan_keluarga', '!=', 'Kepala Keluarga')->count()]);
    }
}