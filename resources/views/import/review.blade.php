@extends('layouts.admin')

@section('title', 'Review Import')
@section('page_heading', 'Review Import')

@section('content')
    <div class="import-review-page mx-auto max-w-[1400px] space-y-6 px-4 py-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <a href="{{ route('import.index') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-900">&larr; Kembali ke import</a>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight">{{ $batch->nama_batch }}</h1>
                <p class="mt-1 text-sm text-slate-500">Tinjau, perbaiki, dan validasi data sebelum masuk ke database BSS.</p>
                <p class="mt-1 text-slate-600">{{ $batch->sumber }} &middot; {{ optional($batch->tanggal_import)->format('d M Y H:i') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="inline-flex w-fit rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-sm font-semibold text-amber-800">{{ $batch->status }}</span>
                @if ($batch->rows->contains(fn ($row) => in_array($row->status, ['CREATE', 'UPDATE'], true)))
                    <form action="{{ route('import.commit', $batch) }}" method="POST" data-confirm="Impor semua baris CREATE dan UPDATE ke data keluarga dan penduduk? Data yang cocok akan diperbarui.">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-800">Import data valid ke master</button>
                    </form>
                @endif
            </div>
        </div>

        <section class="grid gap-4 sm:grid-cols-3">
            @foreach (['CREATE' => ['Data baru', 'text-emerald-700', 'bg-emerald-50'], 'UPDATE' => ['Perlu cek update', 'text-blue-700', 'bg-blue-50'], 'REVIEW' => ['Perlu review', 'text-amber-800', 'bg-amber-50']] as $status => [$label, $textColor, $background])
                <div class="import-review-summary rounded-xl border border-slate-200 {{ $background }} p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide {{ $textColor }}">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-bold {{ $textColor }}">{{ $summary->get($status, 0) }}</p>
                </div>
            @endforeach
        </section>

        <section class="import-review-table overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold">Baris data untuk direview</h2>
                <p class="mt-1 text-sm text-slate-500">Periksa status dan pesan pemeriksaan sebelum data diproses ke tabel utama.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Baris</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Pesan pemeriksaan</th>
                            <th class="px-6 py-3">Penduduk mentah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($batch->rows as $row)
                            @php
                                $statusStyle = match ($row->status) {
                                    'CREATE' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
                                    'UPDATE' => 'border-blue-200 bg-blue-50 text-blue-800',
                                    default => 'border-amber-200 bg-amber-50 text-amber-800',
                                };
                                $rawData = $row->raw_data ?? [];
                                $residents = [];
                                if (($rawData['nik_kepala_keluarga'] ?? null) || ($rawData['nama_kepala_keluarga'] ?? null)) {
                                    $residents[] = [
                                        'nik' => $rawData['nik_kepala_keluarga'] ?? null,
                                        'nama_lengkap' => $rawData['nama_kepala_keluarga'] ?? null,
                                        'hubungan_keluarga' => 'Kepala Keluarga',
                                        'jenis_kelamin' => $rawData['jenis_kelamin_kepala'] ?? null,
                                        'details' => collect($rawData)->filter(fn ($value, $key) => str_contains($key, '_kepala') || in_array($key, ['no_kk', 'alamat_lengkap', 'lingkungan', 'rw', 'rt'], true))->all(),
                                    ];
                                }
                                for ($memberIndex = 1; $memberIndex <= 11; $memberIndex++) {
                                    $suffix = $memberIndex === 1 ? '' : '_' . $memberIndex;
                                    $memberNik = $rawData['nik' . $suffix] ?? null;
                                    $memberName = $rawData['nama_lengkap' . $suffix] ?? null;
                                    if (! $memberNik && ! $memberName) {
                                        continue;
                                    }
                                    $memberDetails = collect($rawData)->filter(fn ($value, $key) => in_array($key, ['nik' . $suffix, 'nama_lengkap' . $suffix, 'kewarganegaraan' . $suffix, 'nama_ayah' . $suffix, 'nama_ibu' . $suffix, 'hubungan_keluarga' . $suffix, 'jenis_kelamin' . $suffix, 'tempat_lahir' . $suffix, 'tanggal_lahir' . $suffix, 'status_perkawinan' . $suffix, 'pendidikan_terakhir' . $suffix, 'status_pendidikan' . $suffix, 'pekerjaan_utama' . $suffix, 'disabilitas' . $suffix, 'memiliki_bpjs' . $suffix, 'tinggal_bersama' . $suffix], true))->all();
                                    $residents[] = [
                                        'nik' => $memberNik,
                                        'nama_lengkap' => $memberName,
                                        'hubungan_keluarga' => $rawData['hubungan_keluarga' . $suffix] ?? null,
                                        'jenis_kelamin' => $rawData['jenis_kelamin' . $suffix] ?? null,
                                        'details' => $memberDetails,
                                    ];
                                }
                                $familyCondition = collect($rawData)->filter(fn ($value, $key) => $value !== null && $value !== '' && preg_match('/balita|posyandu|hamil|lansia|kesehatan|pendamping/', $key));
                                $familyEconomy = collect($rawData)->filter(fn ($value, $key) => $value !== null && $value !== '' && preg_match('/penghasilan|usaha|aset|produktif|bekerja|bantuan/', $key));
                                $genderOptions = ['Laki-laki', 'Perempuan'];
                                $religionOptions = ['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
                                $maritalOptions = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
                                $employmentOptions = ['Belum/tidak bekerja', 'Pelajar/Mahasiswa', 'Mengurus Rumah Tangga', 'PNS', 'PPPK', 'TNI', 'POLRI', 'Karyawan Swasta', 'Wiraswasta', 'Pedagang', 'Petani', 'Nelayan', 'Buruh', 'Guru/Dosen', 'Tenaga Kesehatan', 'Sopir/Ojek', 'Pensiunan', 'Lainnya'];
                                $employmentStatusOptions = ['Tetap', 'Tidak Tetap'];
                                $incomeOptions = [500000 => 'Rp 0 - Rp 500.000', 1000000 => 'Rp 500.000 - Rp 1.000.000', 2500000 => 'Rp 1.000.000 - Rp 2.500.000', 5000000 => 'Rp 2.500.000 - Rp 5.000.000', 10000000 => 'Rp 5.000.000 - Rp 10.000.000', 20000000 => 'Rp 10.000.000 - Rp 20.000.000', 20000001 => 'Di atas Rp 20.000.000'];
                            @endphp
                            <tr class="align-top">
                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-700">{{ $row->row_number }}</td>
                                <td class="whitespace-nowrap px-6 py-4"><span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-bold {{ $statusStyle }}">{{ $row->status }}</span></td>
                                <td class="min-w-56 px-6 py-4 text-slate-600">{{ $row->error_message ?: 'Tidak ada pesan pemeriksaan.' }}</td>
                                <td class="px-6 py-4 text-xs font-semibold uppercase tracking-wide text-slate-400">Data penduduk</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="px-6 pb-6 pt-0">
                                    <div class="import-review-family-card overflow-hidden rounded-lg border border-slate-100 bg-slate-50/70">
                                        <div class="import-review-family-summary grid gap-4 border-b border-slate-200 p-4 sm:grid-cols-2 sm:gap-x-8 sm:p-5">
                                            @foreach (['no_kk' => 'No KK', 'lingkungan' => 'Lingkungan', 'rw' => 'RW', 'rt' => 'RT'] as $familyKey => $familyLabel)
                                                <div class="min-w-0">
                                                    <p class="text-[0.68rem] font-semibold uppercase tracking-wide text-slate-400">{{ $familyLabel }}</p>
                                                    <p class="break-words text-sm text-slate-700">{{ $rawData[$familyKey] ?? '-' }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div>
                                        @forelse ($residents as $resident)
                                            <details class="import-review-resident border-b border-slate-200 p-4 last:border-b-0 sm:p-5">
                                                <summary class="cursor-pointer list-none">
                                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                                        <div>
                                                            <p class="font-semibold text-slate-700">{{ $resident['nama_lengkap'] ?: 'Nama belum tersedia' }}</p>
                                                            <p class="mt-1 text-xs text-slate-500">NIK: {{ $resident['nik'] ?: '-' }} &middot; {{ $resident['hubungan_keluarga'] ?: 'Hubungan belum tersedia' }}</p>
                                                        </div>
                                                        <span class="text-xs font-semibold text-amber-700">Lihat detail</span>
                                                    </div>
                                                </summary>
                                                <form action="{{ route('import.row.update', $row) }}" method="POST" class="mt-3 border-t border-slate-200 pb-3 pt-3 sm:pb-4">
                                                    @csrf
                                                    @method('PUT')
                                                    <dl class="grid min-w-0 gap-4 sm:grid-cols-2 sm:gap-x-8">
                                                        @foreach ($resident['details'] as $key => $value)
                                                            @php
                                                                $inputValue = is_bool($value) ? ($value ? '1' : '0') : $value;
                                                                $label = str_replace('_', ' ', $key);
                                                                $options = null;
                                                                $optionPairs = false;
                                                                if (str_contains($key, 'jenis_kelamin')) {
                                                                    $options = $genderOptions;
                                                                } elseif (str_contains($key, 'agama')) {
                                                                    $options = $religionOptions;
                                                                } elseif (str_contains($key, 'status_perkawinan')) {
                                                                    $options = $maritalOptions;
                                                                } elseif (str_contains($key, 'status_pekerjaan')) {
                                                                    $options = $employmentStatusOptions;
                                                                } elseif (str_contains($key, 'penghasilan')) {
                                                                    $options = $incomeOptions;
                                                                    $optionPairs = true;
                                                                } elseif (str_contains($key, 'pekerjaan')) {
                                                                    $options = $employmentOptions;
                                                                }
                                                                if ($options && $inputValue && (($optionPairs && ! array_key_exists((string) $inputValue, $options)) || (! $optionPairs && ! in_array($inputValue, $options, true)))) {
                                                                    if ($optionPairs) {
                                                                        $options[(string) $inputValue] = 'Nilai tersimpan: Rp ' . number_format((float) $inputValue, 0, ',', '.');
                                                                    } else {
                                                                        $options[] = $inputValue;
                                                                    }
                                                                }
                                                            @endphp
                                                            <div class="min-w-0">
                                                                <label class="break-all text-[0.68rem] font-semibold uppercase leading-4 tracking-wide text-slate-400" for="row-{{ $row->id }}-{{ $loop->index }}">{{ $label }}</label>
                                                                @if ($options)
                                                                    <select id="row-{{ $row->id }}-{{ $loop->index }}" name="raw_data[{{ $key }}]" class="mt-1 block w-full px-2 py-1.5 text-sm">
                                                                        <option value="">Pilih {{ $label }}</option>
                                                                        @foreach ($options as $optionValue => $optionLabel)
                                                                            @php
                                                                                $optionValue = $optionPairs ? $optionValue : $optionLabel;
                                                                                $optionLabel = $optionPairs ? $optionLabel : $optionLabel;
                                                                            @endphp
                                                                            <option value="{{ $optionValue }}" @selected((string) $inputValue === (string) $optionValue)>{{ $optionLabel }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                @elseif (str_starts_with($key, 'tanggal_'))
                                                                    <input id="row-{{ $row->id }}-{{ $loop->index }}" type="date" name="raw_data[{{ $key }}]" value="{{ $inputValue }}" class="mt-1 block w-full px-2 py-1.5 text-sm">
                                                                @elseif (is_bool($value))
                                                                    <select id="row-{{ $row->id }}-{{ $loop->index }}" name="raw_data[{{ $key }}]" class="mt-1 block w-full px-2 py-1.5 text-sm">
                                                                        <option value="1" @selected($inputValue === '1')>Ya</option>
                                                                        <option value="0" @selected($inputValue === '0')>Tidak</option>
                                                                    </select>
                                                                @else
                                                                    <input id="row-{{ $row->id }}-{{ $loop->index }}" name="raw_data[{{ $key }}]" value="{{ is_scalar($inputValue) ? $inputValue : '' }}" class="mt-1 block w-full px-2 py-1.5 text-sm">
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </dl>
                                                    <button type="submit" class="import-review-save mt-4 inline-flex items-center rounded-lg px-3 py-2 text-xs font-semibold transition">Simpan perubahan</button>
                                                </form>
                                            </details>
                                        @empty
                                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">Belum ada penduduk yang dapat dikenali dari data ini.</div>
                                        @endforelse
                                        </div>
                                        @foreach ([['title' => 'Kondisi Keluarga', 'items' => $familyCondition], ['title' => 'Ekonomi Keluarga', 'items' => $familyEconomy]] as $familySection)
                                            @if ($familySection['items']->isNotEmpty())
                                                <section class="import-review-family-section border-t border-slate-200 p-4 sm:p-5">
                                                    <h3 class="mb-3 text-sm font-bold text-slate-700">{{ $familySection['title'] }}</h3>
                                                    <dl class="grid min-w-0 gap-4 sm:grid-cols-2 sm:gap-x-8">
                                                        @foreach ($familySection['items'] as $key => $value)
                                                            @php
                                                                $displayValue = is_bool($value) ? ($value ? 'Ya' : 'Tidak') : $value;
                                                                $label = str_replace('_', ' ', $key);
                                                            @endphp
                                                            <div class="min-w-0">
                                                                <dt class="break-all text-[0.68rem] font-semibold uppercase leading-4 tracking-wide text-slate-400">{{ $label }}</dt>
                                                                <dd class="mt-1 break-words text-sm leading-5 text-slate-700">{{ is_scalar($displayValue) ? $displayValue : json_encode($displayValue) }}</dd>
                                                            </div>
                                                        @endforeach
                                                    </dl>
                                                </section>
                                            @endif
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">Batch ini belum memiliki baris data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
