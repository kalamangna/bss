@php
    $namaJabatan = strtolower($penandatangan->jabatan->nama ?? '');

    $isLurah = str_contains($namaJabatan, 'lurah') &&
               !str_contains($namaJabatan, 'plt');

    $isPlt = str_contains($namaJabatan, 'plt');

    $nama = $penandatangan->nama_lengkap;

    if (str_contains($nama, ',')) {
        [$namaOrang, $gelar] = explode(',', $nama, 2);

        $namaTampil = strtoupper(trim($namaOrang)) . ', ' . trim($gelar);
    } else {
        $namaTampil = strtoupper($nama);
    }
@endphp

<div class="ttd">

    <div class="tanggal">
        Bongki, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}
    </div>

    <div class="jabatan">

        @if($isLurah)
            LURAH BONGKI
        @elseif($isPlt)
            Plt. LURAH BONGKI
        @else
            a.n. LURAH BONGKI
        @endif

    </div>

    @if(($penandatangan->mode_tanda_tangan ?? 'manual') === 'elektronik' && $penandatangan->tanda_tangan)
        @php
            $signatureFile = storage_path('app/public/'.$penandatangan->tanda_tangan);
            $signatureData = is_file($signatureFile) ? base64_encode(file_get_contents($signatureFile)) : null;
            $signatureMime = is_file($signatureFile) ? mime_content_type($signatureFile) : null;
        @endphp
        @if($signatureData && $signatureMime)
            <img src="data:{{ $signatureMime }};base64,{{ $signatureData }}" alt="Tanda tangan elektronik" style="display:block;width:170px;height:70px;object-fit:contain;margin:0 auto 5px;">
        @endif
    @endif

    <div class="nama nama-ttd">
        {{ $namaTampil }}
    </div>

    <div class="nip">
        NIP. {{ $penandatangan->nip }}
    </div>

</div>