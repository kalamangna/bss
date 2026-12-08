@extends('layouts.admin')

@section('title', 'Detail Persuratan')
@section('page_heading', 'Detail Persuratan')

@section('content')
    @php
        $statusStyles = [
            'MENUNGGU' => ['badge' => 'bg-amber-100 text-amber-800', 'icon' => 'text-amber-600', 'title' => 'Menunggu'],
            'DIPROSES' => ['badge' => 'bg-sky-100 text-sky-800', 'icon' => 'text-sky-600', 'title' => 'Diproses'],
            'SELESAI' => ['badge' => 'bg-emerald-100 text-emerald-800', 'icon' => 'text-emerald-600', 'title' => 'Selesai'],
            'DITOLAK' => ['badge' => 'bg-rose-100 text-rose-800', 'icon' => 'text-rose-600', 'title' => 'Ditolak'],
        ];
        $currentStatus = $statusStyles[$permohonan->status] ?? $statusStyles['MENUNGGU'];
        $serviceLabels = [
            'nama_usaha' => 'Nama Usaha',
            'jenis_usaha' => 'Jenis Usaha',
            'alamat_usaha' => 'Alamat Usaha',
            'lama_usaha' => 'Lama Usaha',
            'warga_kelurahan' => 'Penduduk Bongki',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'jenis_kelamin' => 'Jenis Kelamin',
            'pekerjaan' => 'Pekerjaan',
            'email' => 'Email',
        ];
        $documentLabels = [
            'identity' => 'KTP',
            'family_card' => 'Kartu Keluarga',
            'rt_rw_letter' => 'Surat Pengantar RT/RW',
            'business_location' => 'Bukti Tempat Usaha',
        ];
        $canManage = auth()->user()?->role?->hasPermission('service-applications.manage');
        $canEdit = auth()->user()?->role?->hasPermission('service-applications.edit');
        $canDelete = auth()->user()?->role?->hasPermission('service-applications.delete');
        $birthplace = $permohonan->penduduk?->tempat_lahir ?? data_get($permohonan->data_layanan, 'tempat_lahir');
        $birthplace = $birthplace ? \Illuminate\Support\Str::ucfirst(\Illuminate\Support\Str::lower(trim($birthplace))) : null;
        $birthDate = $permohonan->penduduk?->tanggal_lahir?->locale('id')->translatedFormat('d F Y')
            ?? (data_get($permohonan->data_layanan, 'tanggal_lahir')
                ? \Illuminate\Support\Carbon::parse(data_get($permohonan->data_layanan, 'tanggal_lahir'))->locale('id')->translatedFormat('d F Y')
                : null);
        $applicantGender = $permohonan->penduduk?->jenis_kelamin ?? data_get($permohonan->data_layanan, 'jenis_kelamin', '—');
        $applicantOccupation = $permohonan->penduduk?->pekerjaan_utama ?? data_get($permohonan->data_layanan, 'pekerjaan', '—');
        $applicantAddress = $permohonan->alamat_pemohon
            ? \Illuminate\Support\Str::title(\Illuminate\Support\Str::lower($permohonan->alamat_pemohon))
            : null;
    @endphp

    <div class="admin-glass-page service-application-detail">
    <header class="mb-4 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-lg font-bold text-slate-900">Detail Persuratan</h1>
            <p class="mt-1 text-xs text-slate-500">Informasi detail mengenai permohonan surat atas nama <span class="font-semibold text-slate-700">{{ $permohonan->nama_pemohon }}</span></p>
        </div>
        <a href="{{ route('permohonan-layanan.index') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 shadow-sm hover:bg-slate-50">&larr; Kembali</a>
    </header>

    <div class="grid items-start gap-4 lg:grid-cols-3">
        <div class="space-y-3 lg:col-span-2">
            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
                    <h2 class="text-xs font-bold text-slate-800">Informasi Surat</h2>
                    <span class="text-[10px] font-semibold text-slate-500">{{ $permohonan->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <dl class="grid gap-x-5 gap-y-3 px-4 py-3 sm:grid-cols-2">
                    <div><dt class="text-[10px] text-slate-500">Jenis Surat</dt><dd class="mt-0.5 text-xs font-bold text-emerald-700">{{ $permohonan->jenisLayanan->nama_layanan }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Tanggal Permohonan</dt><dd class="mt-0.5 text-xs font-semibold text-slate-800">{{ $permohonan->created_at->locale('id')->translatedFormat('d F Y') }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Nomor Surat</dt><dd class="mt-0.5 font-mono text-xs font-semibold text-slate-800">{{ $permohonan->nomor_permohonan }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Status Saat Ini</dt><dd class="mt-0.5"><span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold {{ $currentStatus['badge'] }}">{{ $permohonan->status }}</span></dd></div>
                    <div class="sm:col-span-2"><dt class="text-[10px] text-slate-500">Keperluan</dt><dd class="mt-0.5 whitespace-pre-line text-xs font-semibold text-slate-800">{{ $permohonan->uraian_permohonan }}</dd></div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
                    <h2 class="text-xs font-bold text-slate-800">Data Pemohon</h2>
                    @if (data_get($permohonan->data_layanan, 'warga_kelurahan') !== null)
                        <span class="rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">{{ data_get($permohonan->data_layanan, 'warga_kelurahan') ? 'Penduduk Bongki' : 'Penduduk Luar Bongki' }}</span>
                    @endif
                </div>
                <dl class="grid gap-x-5 gap-y-3 px-4 py-3 sm:grid-cols-2">
                    <div><dt class="text-[10px] text-slate-500">Nomor KK</dt><dd class="mt-0.5 font-mono text-xs font-semibold text-slate-800">{{ $permohonan->penduduk?->keluarga?->no_kk ?? '—' }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">NIK</dt><dd class="mt-0.5 font-mono text-xs font-semibold text-slate-800">{{ $permohonan->nik_pemohon }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Nama Lengkap</dt><dd class="mt-0.5 text-xs font-bold text-slate-900">{{ $permohonan->nama_pemohon }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Tempat, Tanggal Lahir</dt><dd class="mt-0.5 text-xs font-semibold text-slate-800">{{ $birthplace ? $birthplace.', ' : '' }}{{ $birthDate ?? '—' }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Jenis Kelamin</dt><dd class="mt-0.5 text-xs font-semibold text-slate-800">{{ $applicantGender }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Agama</dt><dd class="mt-0.5 text-xs font-semibold text-slate-800">{{ $permohonan->penduduk?->agama ?? '—' }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Pekerjaan</dt><dd class="mt-0.5 text-xs font-semibold text-slate-800">{{ $applicantOccupation }}</dd></div>
                    <div><dt class="text-[10px] text-slate-500">Nomor Telepon</dt><dd class="mt-0.5 text-xs font-semibold text-slate-800">{{ $permohonan->nomor_telepon }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-[10px] text-slate-500">Alamat</dt><dd class="mt-0.5 whitespace-pre-line text-xs font-semibold text-slate-800">{{ $applicantAddress }}</dd></div>
                    @if ($permohonan->penduduk?->keluarga?->wilayah)
                        <div><dt class="text-[10px] text-slate-500">Wilayah</dt><dd class="mt-0.5 text-xs font-semibold text-slate-800">{{ $permohonan->penduduk->keluarga->wilayah->lingkungan }} · RW {{ $permohonan->penduduk->keluarga->wilayah->rw }} / RT {{ $permohonan->penduduk->keluarga->wilayah->rt }}</dd></div>
                    @endif
                </dl>
            </section>

            @if (! empty($permohonan->data_layanan))
                <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-4 py-3"><h2 class="text-xs font-bold text-slate-800">Detail Layanan</h2></div>
                    <dl class="grid gap-x-5 gap-y-3 px-4 py-3 sm:grid-cols-2">
                        @foreach ($permohonan->data_layanan ?? [] as $key => $value)
                            <div>
                                <dt class="text-[10px] text-slate-500">{{ $serviceLabels[$key] ?? \Illuminate\Support\Str::headline($key) }}</dt>
                                <dd class="mt-0.5 text-xs font-semibold text-slate-800">{{ $key === 'warga_kelurahan' ? ($value ? 'Ya' : 'Tidak') : $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif

            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-4 py-3"><h2 class="text-xs font-bold text-slate-800">Lampiran Dokumen</h2></div>
                <div class="flex flex-wrap justify-center gap-2 px-4 py-3">
                    @forelse ($permohonan->dokumen as $document)
                        <a href="{{ route('permohonan-layanan.document', [$permohonan, $document]) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 px-2.5 py-1.5 text-[10px] font-semibold text-emerald-700 hover:bg-emerald-50">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 4.5c-4.2 0-7.7 2.9-9 5.5 1.3 2.6 4.8 5.5 9 5.5s7.7-2.9 9-5.5c-1.3-2.6-4.8-5.5-9-5.5Zm0 9a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm0-1.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/></svg>
                            Lihat {{ $documentLabels[$document->jenis_dokumen] ?? \Illuminate\Support\Str::headline($document->jenis_dokumen) }}
                        </a>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada dokumen yang dilampirkan.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="space-y-3 lg:col-span-1">
            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-4 py-3"><h2 class="text-xs font-bold text-slate-800">Aksi &amp; Status</h2></div>
                <div class="px-4 py-4 text-center">
                    <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-amber-50 text-xl {{ $currentStatus['icon'] }}" aria-hidden="true">
                        @if ($permohonan->status === 'MENUNGGU') ◷ @elseif ($permohonan->status === 'DIPROSES') ↻ @elseif ($permohonan->status === 'SELESAI') ✓ @else × @endif
                    </div>
                    <p class="mt-2 text-xs font-bold text-slate-900">{{ $currentStatus['title'] }}</p>
                    <p class="mt-0.5 text-[10px] text-slate-500">{{ $permohonan->created_at->locale('id')->translatedFormat('d F Y, H:i') }}</p>

                    <a href="{{ route('permohonan-layanan.print', $permohonan) }}" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-slate-600 px-3 py-2.5 text-[11px] font-bold text-white shadow-sm hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5 2.5A1.5 1.5 0 0 0 3.5 4v2h13V4A1.5 1.5 0 0 0 15 2.5H5ZM3 7.5A2.5 2.5 0 0 0 .5 10v4A1.5 1.5 0 0 0 2 15.5h2v2A1.5 1.5 0 0 0 5.5 19h9a1.5 1.5 0 0 0 1.5-1.5v-2h2a1.5 1.5 0 0 0 1.5-1.5v-4A2.5 2.5 0 0 0 17 7.5H3Zm2.5 2h9a.5.5 0 0 1 .5.5v7H5v-7a.5.5 0 0 1 .5-.5ZM16 11a1 1 0 1 1 0 2 1 1 0 0 1 0-2Z"/></svg>
                        Preview &amp; Cetak Surat
                    </a>

                    @if ($canManage)
                        <form action="{{ route('permohonan-layanan.signer', $permohonan) }}" method="POST" class="mt-4 space-y-2">
                            @csrf
                            <label for="penandatangan_id" class="block text-left text-[10px] font-semibold text-slate-600">Penandatangan Surat</label>
                            <select id="penandatangan_id" name="penandatangan_id" class="block w-full rounded-lg border border-slate-300 px-2.5 py-2 text-center text-xs">
                                <option value="">Pilih Penandatangan</option>
                                @foreach ($signatories as $signatory)
                                    <option value="{{ $signatory->id }}" @selected($permohonan->penandatangan_id === $signatory->id)>{{ $signatory->nama_lengkap }}{{ $signatory->jabatan ? ' — '.$signatory->jabatan->nama : '' }}</option>
                                @endforeach
                            </select>
                            @if ($signatories->isEmpty())
                                <p class="text-left text-[10px] text-amber-700">Belum ada aparatur aktif yang tersedia sebagai penandatangan.</p>
                            @endif
                            <button type="submit" class="w-full rounded-lg border border-emerald-200 bg-white px-3 py-2 text-[11px] font-bold text-emerald-700 hover:bg-emerald-50">Simpan Penandatangan</button>
                        </form>
                        @if ($nextStatuses !== [])
                            <form action="{{ route('permohonan-layanan.status', $permohonan) }}" method="POST" class="mt-2 space-y-2">
                                @csrf
                                <label for="status" class="sr-only">Pilih status selanjutnya</label>
                                <select id="status" name="status" required class="block w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                                    <option value="">Pilih Status Pelayanan</option>
                                    @foreach ($nextStatuses as $status)
                                        <option value="{{ $status }}" @selected(old('status') === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="w-full rounded-lg bg-emerald-500 px-3 py-2 text-[11px] font-bold text-white hover:bg-emerald-600">✓ Proses Permohonan</button>
                            </form>
                        @endif
                        @if (in_array('DITOLAK', $nextStatuses, true))
                            <form action="{{ route('permohonan-layanan.status', $permohonan) }}" method="POST" class="mt-2">
                                @csrf
                                <input type="hidden" name="status" value="DITOLAK">
                                <button type="submit" class="w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-[11px] font-bold text-rose-700 hover:bg-rose-50">Tolak Permohonan</button>
                            </form>
                        @endif
                    @elseif ($nextStatuses !== [])
                        <p class="mt-4 rounded-lg bg-slate-50 p-3 text-left text-[10px] leading-4 text-slate-600">Anda memiliki akses lihat saja; perubahan status dilakukan oleh admin atau petugas berwenang.</p>
                    @endif
                    @if ($canEdit || $canDelete)
                        <div class="mt-3 space-y-2 border-t border-slate-100 pt-3">
                            @if ($canEdit)
                                <a href="{{ route('permohonan-layanan.edit', $permohonan) }}" class="block w-full rounded-lg bg-amber-500 px-3 py-2 text-[11px] font-bold text-white hover:bg-amber-600">Edit Permohonan</a>
                            @endif
                            @if ($canDelete)
                                <form action="{{ route('permohonan-layanan.destroy', $permohonan) }}" method="POST" onsubmit="return confirm('Hapus permohonan {{ $permohonan->nomor_permohonan }} beserta file dokumennya? Tindakan ini tidak dapat dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-[11px] font-bold text-rose-700 hover:bg-rose-50">Hapus Permohonan</button>
                                </form>
                            @endif
                        </div>
                    @endif
                    @if ($nextStatuses === [])
                        <p class="mt-4 rounded-lg bg-slate-50 p-3 text-left text-[10px] leading-4 text-slate-600">Permohonan ini sudah memiliki status akhir.</p>
                    @endif
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-4 py-3"><h2 class="text-xs font-bold text-slate-800">Catatan Khusus</h2></div>
                <form action="{{ route('permohonan-layanan.note', $permohonan) }}" method="POST" class="space-y-2 px-4 py-3">
                    @csrf
                    <label for="catatan_internal" class="text-[10px] text-slate-500">Catatan Internal / Pelayanan</label>
                    <textarea id="catatan_internal" name="catatan_internal" rows="3" maxlength="5000" @disabled(! $canManage) placeholder="Tulis catatan untuk tindak lanjut internal..." class="block w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs disabled:bg-slate-50">{{ old('catatan_internal', $permohonan->catatan_internal) }}</textarea>
                    @if ($canManage)
                        <button type="submit" class="w-full rounded-lg bg-slate-900 px-3 py-2 text-[11px] font-bold text-white hover:bg-slate-700">Simpan Catatan</button>
                    @else
                        <p class="text-[10px] text-slate-500">Catatan hanya dapat diubah oleh admin atau petugas berwenang.</p>
                    @endif
                </form>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-4 py-3"><h2 class="text-xs font-bold text-slate-800">Riwayat Pelayanan</h2></div>
                <ol class="space-y-0 px-4 py-2">
                    <li class="relative border-l border-slate-200 py-2 pl-4 last:border-transparent">
                        <span class="absolute -left-1 top-3 h-2 w-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                        <p class="text-[10px] font-bold text-slate-800">Permohonan Dibuat</p>
                        <p class="text-[9px] text-slate-500">{{ $permohonan->created_at->locale('id')->translatedFormat('d F Y, H:i') }}</p>
                        <p class="mt-0.5 text-[9px] text-slate-500">Data permohonan berhasil dikirim oleh warga.</p>
                    </li>
                    @foreach ($statusHistory as $event)
                        <li class="relative border-l border-slate-200 py-2 pl-4 last:border-transparent">
                            <span class="absolute -left-1 top-3 h-2 w-2 rounded-full bg-sky-500 ring-2 ring-white"></span>
                            @if (data_get($event->new_values, 'status'))
                                <p class="text-[10px] font-bold text-slate-800">Status diperbarui: {{ data_get($event->new_values, 'status') }}</p>
                                <p class="mt-0.5 text-[9px] text-slate-500">{{ data_get($event->old_values, 'status') }} → {{ data_get($event->new_values, 'status') }}</p>
                            @elseif (array_key_exists('catatan_internal', $event->new_values ?? []))
                                <p class="text-[10px] font-bold text-slate-800">Catatan pelayanan diperbarui</p>
                            @elseif (array_key_exists('penandatangan_id', $event->new_values ?? []))
                                <p class="text-[10px] font-bold text-slate-800">Penandatangan diperbarui</p>
                            @elseif ($event->action === 'DELETE')
                                <p class="text-[10px] font-bold text-rose-700">Permohonan dihapus</p>
                            @else
                                <p class="text-[10px] font-bold text-slate-800">Data permohonan diperbarui</p>
                            @endif
                            <p class="text-[9px] text-slate-500">{{ $event->created_at?->locale('id')->translatedFormat('d F Y, H:i') }} · {{ $event->user?->name ?? 'Pengguna sistem' }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </aside>
    </div>
    </div>
    <style>
        body.dark-mode .service-application-detail section.rounded-xl.border {
            border-color: #334155 !important;
            background: #111827 !important;
            box-shadow: none !important;
        }

        body.dark-mode .service-application-detail section > div:first-child {
            border-color: #334155 !important;
        }

        body.dark-mode .service-application-detail h1,
        body.dark-mode .service-application-detail h2,
        body.dark-mode .service-application-detail dd,
        body.dark-mode .service-application-detail li p.font-bold {
            color: #f1f5f9 !important;
        }

        body.dark-mode .service-application-detail dt,
        body.dark-mode .service-application-detail p,
        body.dark-mode .service-application-detail label {
            color: #cbd5e1 !important;
        }

        body.dark-mode .service-application-detail .border-slate-100,
        body.dark-mode .service-application-detail .border-slate-200,
        body.dark-mode .service-application-detail .border-slate-300 {
            border-color: #334155 !important;
        }

        body.dark-mode .service-application-detail .bg-slate-50,
        body.dark-mode .service-application-detail textarea:disabled {
            background: #1e293b !important;
        }

        body.dark-mode .service-application-detail .bg-amber-50 {
            background: #422006 !important;
            color: #fde68a !important;
        }

        body.dark-mode .service-application-detail .bg-amber-100 {
            background: #422006 !important;
            color: #fde68a !important;
        }

        body.dark-mode .service-application-detail .bg-sky-100 {
            background: #082f49 !important;
            color: #bae6fd !important;
        }

        body.dark-mode .service-application-detail .bg-emerald-100 {
            background: #052e25 !important;
            color: #a7f3d0 !important;
        }

        body.dark-mode .service-application-detail .bg-rose-100 {
            background: #4c0519 !important;
            color: #fecdd3 !important;
        }

        body.dark-mode .service-application-detail a[href*="permohonan-layanan.index"] {
            border-color: #475569 !important;
            background: #1e293b !important;
            color: #e2e8f0 !important;
        }
    </style>
@endsection
