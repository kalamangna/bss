@php
    $resultStyles = [
        'MENUNGGU' => 'border-amber-200 bg-amber-50 text-amber-800',
        'DIPROSES' => 'border-sky-200 bg-sky-50 text-sky-800',
        'SELESAI' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'DITOLAK' => 'border-rose-200 bg-rose-50 text-rose-800',
    ];
    $statusDescriptions = [
        'MENUNGGU' => 'Permohonan Anda telah diterima dan sedang menunggu verifikasi petugas.',
        'DIPROSES' => 'Permohonan Anda sedang diproses oleh petugas Kelurahan Bongki.',
        'SELESAI' => 'Permohonan Anda telah selesai diterbitkan. Silakan datang ke Kantor Kelurahan Bongki untuk mengambil dokumen fisik dengan membawa kartu identitas.',
        'DITOLAK' => 'Permohonan Anda belum dapat diproses. Silakan hubungi Kantor Kelurahan Bongki untuk informasi lebih lanjut.',
    ];
    $latestEvent = collect($result['riwayat'])->last();
@endphp

<section class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm sm:p-7" aria-labelledby="status-result-title">
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full {{ $result['status'] === 'DITOLAK' ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}" aria-hidden="true">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            @if ($result['status'] === 'DITOLAK')
                <path d="M18 6 6 18M6 6l12 12"/>
            @else
                <path d="m5 12 4 4L19 6"/>
            @endif
        </svg>
    </span>
    <p class="public-title-eyebrow mt-3">Layanan Kelurahan Bongki</p>
    <h1 id="status-result-title" class="public-title mt-3 text-xl font-black tracking-tight text-[#17365d]">Status Permohonan</h1>
    <p class="mx-auto mt-1 max-w-md text-sm leading-5 text-slate-600">Berikut adalah rincian dan status terkini permohonan surat Anda.</p>

    <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
        <dl class="grid gap-3 text-center text-xs sm:grid-cols-2">
            @foreach ([
                ['label' => 'Nomor Permohonan', 'value' => $result['nomor_permohonan']],
                ['label' => 'Jenis Layanan', 'value' => $result['nama_layanan']],
                ['label' => 'Nama Pemohon', 'value' => $result['nama_pemohon']],
                ['label' => 'NIK Pemohon', 'value' => $result['nik_pemohon']],
                ['label' => 'Waktu Permohonan', 'value' => $result['tanggal_pengajuan']],
            ] as $detail)
                <div class="rounded-lg border border-slate-200 bg-white p-3 shadow-sm">
                    <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">{{ $detail['label'] }}</dt>
                    <dd class="mt-1 break-words font-bold text-emerald-700">{{ $detail['value'] }}</dd>
                </div>
            @endforeach
            <div class="rounded-lg border border-slate-200 bg-white p-3 shadow-sm">
                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Status</dt>
                <dd class="mt-1">
                    <span class="inline-flex rounded-full border px-2.5 py-1 text-[10px] font-bold {{ $resultStyles[$result['status']] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}">{{ $result['status'] }}</span>
                </dd>
            </div>
        </dl>

        <div class="mt-3 rounded-xl border p-3 text-center {{ $resultStyles[$result['status']] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}" role="status">
            <p class="text-xs font-extrabold">{{ $statusDescriptions[$result['status']] ?? 'Permohonan sedang diproses.' }}</p>
            <p class="mt-1 text-[11px] leading-4">Pembaruan terakhir: {{ $latestEvent['tanggal'] }}</p>
        </div>
    </div>

    <section class="mt-5 rounded-xl border border-slate-200 bg-white p-4 text-left" aria-label="Riwayat proses permohonan">
        <h2 class="text-sm font-extrabold text-[#17365d]">Riwayat proses</h2>
        <ol class="mt-4 space-y-0">
            @foreach ($result['riwayat'] as $event)
                <li class="relative flex gap-3 pb-5 last:pb-0">
                    @unless ($loop->last)
                        <span class="absolute left-[0.6875rem] top-6 h-full w-px bg-emerald-200" aria-hidden="true"></span>
                    @endunless
                    <span class="relative z-10 mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $loop->last ? 'bg-emerald-600 text-white' : 'bg-emerald-100 text-emerald-700' }}">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.1 7.16a1 1 0 0 1-1.42.003L3.29 8.97a1 1 0 0 1 1.42-1.407l4.19 4.23 6.39-6.44a1 1 0 0 1 1.414-.063Z" clip-rule="evenodd"/></svg>
                    </span>
                    <div class="min-w-0 pt-0.5">
                        <p class="text-sm font-bold text-slate-800">{{ $event['label'] }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $event['tanggal'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <div class="mt-5 flex flex-col justify-center gap-2 sm:flex-row">
        <a href="{{ route('public.home') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">Kembali ke Beranda</a>
        <a href="{{ route('public.home') }}#layanan" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#009f72] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#00855f]">Buat Permohonan Baru</a>
    </div>
</section>
