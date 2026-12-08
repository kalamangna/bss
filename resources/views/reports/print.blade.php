<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | BSS Bongki</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #111827;
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            line-height: 1.4;
        }

        .page {
            width: 100%;
        }

        .kop {
            width: 100%;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 3px double #111;
        }

        .kop table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop td {
            vertical-align: middle;
        }

        .kop .logo {
            width: 82px;
            text-align: center;
        }

        .kop .logo img {
            width: 68px;
            height: 82px;
        }

        .kop .header {
            padding-right: 82px;
            text-align: center;
        }

        .kop .header h3 {
            margin: 0;
            font-size: 15pt;
            font-weight: bold;
            line-height: 1.1;
        }

        .kop .header p {
            margin: 4px 0 0;
            font-size: 9pt;
        }

        .report-title {
            margin: 15px 0 4px;
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .report-subtitle {
            margin: 0 0 14px;
            text-align: center;
            font-size: 10pt;
        }

        .report-meta {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 9pt;
        }

        .report-meta td {
            padding: 2px 6px 2px 0;
            vertical-align: top;
        }

        .report-meta td:first-child {
            width: 58px;
            white-space: nowrap;
        }

        .report-meta td:nth-child(2) {
            padding-left: 0;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #1f2937;
            padding: 5px 6px;
            text-align: center;
            vertical-align: middle;
            word-break: break-word;
        }

        .report-table th {
            background: #e8edf2;
            font-size: 9pt;
            font-weight: bold;
        }

        .report-table td {
            font-size: 9pt;
        }

        .report-table tr {
            page-break-inside: avoid;
        }

        .empty-row {
            padding: 18px !important;
            font-style: italic;
        }

        .signatures {
            width: 100%;
            margin-top: 24px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signatures td {
            width: 50%;
            padding: 0 24px;
            text-align: center;
            vertical-align: top;
        }

        .signature-left {
            position: relative;
            left: -12px;
        }

        .signature-right {
            position: relative;
            left: 12px;
        }

        .signature-space {
            height: 62px;
            line-height: 62px;
        }

        .signature-name {
            display: block;
            min-width: 180px;
            font-weight: bold;
            line-height: 1;
        }

        .signature-divider {
            width: 180px;
            margin: 0 auto;
            border-top: 1px solid #111;
        }

        .signature-nip {
            margin-top: 0;
            line-height: 1.2;
        }

        .generated-at {
            position: absolute;
            right: 48px;
            bottom: 20px;
            left: 48px;
            margin: 0;
            text-align: right;
            font-size: 8pt;
            color: #475569;
        }

        .preview-action {
            position: fixed;
            top: 16px;
            right: 18px;
            z-index: 10;
            display: flex;
            gap: 8px;
            align-items: center;
            padding: 9px 12px;
            border: 1px solid #dbe5ef;
            border-radius: 12px;
            background: rgba(255, 255, 255, .97);
            box-shadow: 0 8px 24px rgba(23, 54, 93, .15);
            font-family: Arial, sans-serif;
        }

        .preview-action a,
        .preview-action button {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            border: 1px solid #dbe5ef;
            border-radius: 8px;
            background: #fff;
            color: #17365d;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .preview-action .print-button {
            border-color: #078f83;
            background: #078f83;
            color: white;
        }

        @media screen {
            body {
                min-height: 100vh;
                padding: 1px 16px 24px;
                background: #e2e8f0;
            }

            .page {
                width: min(100%, 1123px);
                position: relative;
                min-height: 794px;
                margin: 78px auto 0;
                padding: 48px;
                background: #fff;
                box-shadow: 0 8px 32px rgba(15, 23, 42, .16);
            }
        }

        @media print {
            .preview-action {
                display: none;
            }

            .page {
                width: 100%;
                min-height: 0;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .generated-at {
                position: fixed;
                right: 12mm;
                bottom: 4mm;
                left: 12mm;
            }
        }
    </style>
</head>
<body>
    @unless ($pdfMode)
        <nav class="preview-action" aria-label="Aksi pratinjau laporan">
            <a href="{{ route('reports.index', $filters) }}">Kembali ke laporan</a>
            <a href="{{ route('reports.export.pdf', $filters) }}">Unduh PDF</a>
            <button type="button" class="print-button" onclick="window.print()">Cetak laporan</button>
        </nav>
    @endunless

    <main class="page">
        @include('surat.partials.kop')

        <h1 class="report-title">{{ $title }}</h1>

        <table class="report-meta">
            <tr>
                <td><strong>Wilayah</strong></td>
                <td colspan="3">: {{ $wilayahLabel }}</td>
            </tr>
            <tr>
                <td><strong>Periode</strong></td>
                <td colspan="3">
                    :
                    @if (empty($filters['from']) && empty($filters['to']))
                        Seluruh periode
                    @else
                        {{ !empty($filters['from']) ? \Carbon\Carbon::parse($filters['from'])->locale('id')->translatedFormat('d F Y') : 'Awal data' }}
                        sampai
                        {{ !empty($filters['to']) ? \Carbon\Carbon::parse($filters['to'])->locale('id')->translatedFormat('d F Y') : 'Hari ini' }}
                    @endif
                </td>
            </tr>
        </table>

        <table class="report-table">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        <th>{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        @foreach ($columns as $column)
                            <td>{{ $row[$column] ?? '-' }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td class="empty-row" colspan="{{ count($columns) }}">Tidak ada data untuk filter yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <table class="signatures">
            <tr>
                <td>
                    <div class="signature-left">
                        Mengetahui,<br>
                        <strong>Lurah Bongki</strong>
                        <div class="signature-space"></div>
                        <span class="signature-name">{{ $signatories['lurah']?->nama_lengkap ?? 'Nama belum diatur' }}</span>
                        <div class="signature-divider"></div>
                        <div class="signature-nip">NIP. {{ $signatories['lurah']?->nip ?: 'Belum diatur' }}</div>
                    </div>
                </td>
                <td>
                    <div class="signature-right">
                        Bongki, {{ now()->locale('id')->translatedFormat('d F Y') }}<br>
                        <strong>Kasi Pemerintahan</strong>
                        <div class="signature-space"></div>
                        <span class="signature-name">{{ $signatories['reporter']?->nama_lengkap ?? 'Nama belum diatur' }}</span>
                        <div class="signature-divider"></div>
                        <div class="signature-nip">NIP. {{ $signatories['reporter']?->nip ?: 'Belum diatur' }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <p class="generated-at">Dicetak melalui BSS Bongki pada {{ $generatedAt }}</p>
    </main>
</body>
</html>
