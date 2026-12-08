<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        {{ $judul ?? 'Surat Keterangan' }}
    </title>

    @vite('resources/css/app.css')

    @include('surat.partials.style')

    @stack('styles')

</head>

<body>


<div class="preview-action {{ request()->routeIs('permohonan-layanan.print') ? 'preview-action--bss' : '' }}">

    @php
        $backUrl = url('/');
        $isBssApplicationPreview = request()->routeIs('permohonan-layanan.print');

        try {
            if ($isBssApplicationPreview) {
                $backUrl = route('permohonan-layanan.show', request()->route('permohonanLayanan'));
            } elseif (request()->routeIs('admin.laporan.print-kartu-keluarga') || request()->routeIs('operator.laporan.print-kartu-keluarga')) {
                $backUrl = request()->routeIs('admin.*')
                    ? route('admin.laporan.kartu-keluarga')
                    : route('operator.laporan.kartu-keluarga');
            } elseif (request()->routeIs('admin.laporan.print-persuratan') || request()->routeIs('operator.laporan.print-persuratan')) {
                $backUrl = request()->routeIs('admin.*')
                    ? route('admin.laporan.persuratan')
                    : route('operator.laporan.persuratan');
            } elseif (request()->query('from') === 'riwayat') {
                $backUrl = request()->routeIs('admin.*')
                    ? route('admin.riwayat-pelayanan.index')
                    : route('operator.riwayat-pelayanan.index');
            } elseif (request()->query('from') === 'penduduk') {
                $backUrl = request()->routeIs('admin.*')
                    ? route('admin.laporan.penduduk')
                    : route('operator.laporan.penduduk');
            } elseif (request()->routeIs('admin.permohonan-surat.preview') || request()->routeIs('admin.permohonan-surat.print')) {
                $backUrl = route('admin.permohonan-surat.show', request()->route('permohonanSurat'));
            } elseif (request()->routeIs('operator.permohonan-surat.preview') || request()->routeIs('operator.permohonan-surat.print')) {
                $backUrl = route('operator.permohonan-surat.show', request()->route('permohonanSurat'));
            } else {
                $backUrl = request()->routeIs('admin.*')
                    ? route('admin.permohonan-surat.index')
                    : route('operator.permohonan-surat.index');
            }
        } catch (\Throwable $e) {
            $backUrl = url()->previous() ?: url('/');
        }
    @endphp

    @if ($isBssApplicationPreview)
        <div class="preview-action-context">
            <span class="preview-action-mark" aria-hidden="true">BSS</span>
            <span>
                <strong>Pratinjau Surat</strong>
                <small>Bongki Smart Service</small>
            </span>
        </div>
        <div class="preview-action-buttons">
            <a href="{{ $backUrl }}" class="btn-kembali btn-kembali--bss">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M12.5 4.5 7 10l5.5 5.5M7.5 10h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Kembali ke Detail
            </a>
            <button type="button" onclick="window.print()" class="btn-cetak btn-cetak--bss">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5.5 6V3.5h9V6M5 14H3.5V8h13v6H15M5.5 11.5h9v5h-9v-5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.5 9.5h1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                Cetak Surat
            </button>
        </div>
    @else
        <a href="{{ $backUrl }}" class="btn-kembali"
           onclick="event.preventDefault(); const returnUrl = this.href; window.close(); window.setTimeout(() => { if (!window.closed) window.location.assign(returnUrl); }, 100);">
            ← Kembali
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn-cetak">
            🖨 Cetak
        </button>
    @endif

</div>



<div class="page">

    {{-- KOP SURAT / LAPORAN --}}
    @include('surat.partials.kop')


    @yield('content')

</div>



@stack('scripts')

@if(isset($print))
    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
@endif

</body>

</html>