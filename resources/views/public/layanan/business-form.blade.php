@php
    $isOutsideApplicant = old('warga_kelurahan') === '0';
    $businessStepErrors = ['nama_usaha', 'jenis_usaha', 'alamat_usaha', 'lama_usaha', 'uraian_permohonan'];
    $identityStepErrors = ['nik_pemohon', 'nama_pemohon', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'pekerjaan', 'alamat_pemohon', 'nomor_telepon', 'email'];
    $documentStepErrors = array_map(fn ($key) => 'dokumen.'.$key, array_keys($documentLabels));
    $initialStep = 1;

    if ($isOutsideApplicant && $errors->hasAny($identityStepErrors)) {
        $initialStep = 2;
    } elseif ($errors->hasAny($businessStepErrors)) {
        $initialStep = $isOutsideApplicant ? 3 : 2;
    } elseif ($errors->hasAny($documentStepErrors)) {
        $initialStep = $isOutsideApplicant ? 4 : 3;
    } elseif ($errors->has('persetujuan_data')) {
        $initialStep = $isOutsideApplicant ? 5 : 4;
    }
@endphp

<div class="mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_18px_45px_rgba(23,54,93,0.10)] sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <strong class="text-xs font-extrabold text-[#17365d] sm:text-sm">Langkah <span data-current-step>1</span> dari <span data-total-steps>{{ $isOutsideApplicant ? 5 : 4 }}</span></strong>
        <span class="text-[10px] text-slate-500 sm:text-xs">Isi form bertahap untuk memudahkan pengajuan.</span>
    </div>
    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="Progres pengajuan" aria-valuemin="1" aria-valuemax="{{ $isOutsideApplicant ? 5 : 4 }}" aria-valuenow="1">
        <div data-step-progress class="h-full w-1/4 rounded-full bg-[#009f72] transition-all duration-300"></div>
    </div>

    <form method="POST" action="{{ route('public.layanan.store', $layanan) }}" enctype="multipart/form-data" class="mt-5" data-business-form data-initial-step="{{ $initialStep }}" novalidate>
        @csrf
        <input type="hidden" name="warga_kelurahan" value="{{ old('warga_kelurahan', '1') }}" data-resident-value>

        <section class="rounded-2xl border border-slate-200 shadow-sm" data-form-step="1">
            <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                <h1 class="text-sm font-extrabold text-[#17365d]">Langkah 1: Identitas Pemohon</h1>
            </div>
            <div class="p-5 sm:p-6">
                <fieldset>
                    <legend class="sr-only">Pilih jenis penduduk</legend>
                    <div class="flex flex-wrap gap-x-5 gap-y-3">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-slate-700">
                            <input type="radio" name="jenis_penduduk" value="1" data-resident-choice @checked(old('warga_kelurahan', '1') === '1') class="h-4 w-4 border-slate-300 text-emerald-700 focus:ring-emerald-600">
                            Penduduk Bongki
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-slate-700">
                            <input type="radio" name="jenis_penduduk" value="0" data-resident-choice @checked(old('warga_kelurahan') === '0') class="h-4 w-4 border-slate-300 text-emerald-700 focus:ring-emerald-600">
                            Penduduk Luar Bongki
                        </label>
                    </div>
                </fieldset>

                <div class="my-5 border-t border-slate-100"></div>
                <p class="text-sm leading-6 text-slate-500" data-resident-instructions>Masukkan NIK dan tanggal lahir Anda untuk kami periksa di database kependudukan.</p>

                <div class="mt-4" data-nik-panel @if (old('warga_kelurahan', '1') !== '1') hidden @endif>
                    <label for="nik_pemohon" class="mb-1.5 block text-sm font-semibold text-[#17365d]">NIK <span class="text-rose-600">*</span></label>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <input id="nik_pemohon" name="nik_pemohon" value="{{ old('nik_pemohon') }}" required inputmode="numeric" pattern="[0-9]{16}" minlength="16" maxlength="16" autocomplete="off" placeholder="Masukkan NIK" data-nik-input class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        <input id="lookup_tanggal_lahir" type="date" required aria-label="Tanggal lahir" data-birth-input class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        <button type="button" data-lookup-button class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#009f72] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#00855f] focus:outline-none focus:ring-4 focus:ring-emerald-700/20">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.8" stroke="currentColor" stroke-width="2"/><path d="m13.2 13.2 4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            <span data-lookup-label>Cari NIK</span>
                        </button>
                    </div>
                    @error('nik_pemohon') <p class="mt-2 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    <p class="mt-2 text-sm" data-lookup-message role="status" aria-live="polite"></p>
                    <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 sm:p-5" data-resident-card hidden>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none"><path d="m5 10 3.2 3.2L15.5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <h2 class="font-extrabold text-emerald-900">Data Kependudukan Terverifikasi</h2>
                                <p class="mt-1 text-sm text-emerald-800">NIK ditemukan sebagai penduduk aktif Kelurahan Bongki.</p>
                            </div>
                        </div>
                        <dl class="mt-5 grid gap-x-6 gap-y-4 border-t border-emerald-200 pt-4 text-sm sm:grid-cols-2">
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">NIK</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="nik">-</dd></div>
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama lengkap</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="nama">-</dd></div>
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tempat, tanggal lahir</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="kelahiran">-</dd></div>
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis kelamin</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="jenis_kelamin">-</dd></div>
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Agama</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="agama">-</dd></div>
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pekerjaan</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="pekerjaan">-</dd></div>
                            <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="alamat">-</dd></div>
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Lingkungan</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="lingkungan">-</dd></div>
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">RT / RW</dt><dd class="mt-1 font-semibold text-slate-800" data-resident-field="rt_rw">-</dd></div>
                            <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Telepon / WhatsApp</dt><dd class="mt-1 font-semibold text-slate-500">Belum tersedia pada data kependudukan BSS.</dd></div>
                        </dl>
                    </div>
                    <button type="button" data-resident-next hidden class="mt-4 w-full rounded-xl bg-[#009f72] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#00855f] sm:w-auto">Lanjutkan</button>
                </div>

                <div class="mt-4" data-outside-panel @if (old('warga_kelurahan') !== '0') hidden @endif>
                    <p class="text-sm leading-6 text-slate-500">Anda memilih Penduduk Luar Bongki. Silakan klik Lanjutkan untuk mengisi data diri secara manual pada langkah berikutnya.</p>
                    <div class="mt-5 flex justify-end">
                        <button type="button" data-outside-next class="w-full rounded-xl bg-[#009f72] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#00855f] sm:w-auto">Lanjutkan &amp; Isi Data Manual</button>
                    </div>
                </div>
                @error('warga_kelurahan') <p class="mt-2 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="space-y-5" data-form-step="manual" hidden>
            <div class="rounded-2xl border border-slate-200 shadow-sm">
                <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <h2 class="text-sm font-extrabold text-[#17365d]">Langkah <span data-step-heading>2</span>: Isi Data Manual</h2>
                </div>
                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                    <div>
                        <label for="nik_pemohon_manual" class="mb-1.5 block text-xs font-semibold text-[#17365d]">NIK <span class="text-rose-600">*</span></label>
                        <input id="nik_pemohon_manual" name="nik_pemohon" value="{{ old('nik_pemohon') }}" required inputmode="numeric" pattern="[0-9]{16}" minlength="16" maxlength="16" autocomplete="off" placeholder="Masukkan NIK" data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('nik_pemohon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nama_pemohon_manual" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Nama Lengkap <span class="text-rose-600">*</span></label>
                        <input id="nama_pemohon_manual" name="nama_pemohon" value="{{ old('nama_pemohon') }}" required maxlength="150" autocomplete="name" placeholder="Masukkan Nama Lengkap" data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('nama_pemohon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="jenis_kelamin" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Jenis Kelamin <span class="text-rose-600">*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                            <option value="">Pilih</option>
                            <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tempat_lahir" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Tempat Lahir <span class="text-rose-600">*</span></label>
                        <input id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required maxlength="100" placeholder="Masukkan Tempat Lahir" data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('tempat_lahir') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Tanggal Lahir <span class="text-rose-600">*</span></label>
                        <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('tanggal_lahir') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="pekerjaan" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Pekerjaan <span class="text-rose-600">*</span></label>
                        <select id="pekerjaan" name="pekerjaan" required data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                            <option value="">Pilih Pekerjaan</option>
                            @foreach (['Belum/tidak bekerja', 'Pelajar/Mahasiswa', 'Mengurus Rumah Tangga', 'PNS', 'PPPK', 'TNI', 'POLRI', 'Karyawan Swasta', 'Wiraswasta', 'Pedagang', 'Petani', 'Nelayan', 'Buruh', 'Guru/Dosen', 'Tenaga Kesehatan', 'Sopir/Ojek', 'Pensiunan', 'Lainnya'] as $pekerjaan)
                                <option value="{{ $pekerjaan }}" @selected(old('pekerjaan') === $pekerjaan)>{{ $pekerjaan }}</option>
                            @endforeach
                        </select>
                        @error('pekerjaan') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="alamat_pemohon_manual" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Alamat Lengkap, termasuk Desa atau Kelurahan, Kecamatan, dan Kabupaten <span class="text-rose-600">*</span></label>
                        <textarea id="alamat_pemohon_manual" name="alamat_pemohon" rows="3" required maxlength="1000" autocomplete="street-address" placeholder="Masukkan Alamat" data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">{{ old('alamat_pemohon') }}</textarea>
                        @error('alamat_pemohon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nomor_telepon_manual" class="mb-1.5 block text-xs font-semibold text-[#17365d]">No. Telepon <span class="text-rose-600">*</span></label>
                        <input id="nomor_telepon_manual" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required maxlength="30" autocomplete="tel" placeholder="Contoh: 08123456789" data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('nomor_telepon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Email <span class="font-normal text-slate-500">(Opsional)</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" placeholder="Contoh: nama@email.com (opsional)" data-outside-identity-field class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('email') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
            <div class="flex justify-between gap-3">
                <button type="button" data-prev-step class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Kembali</button>
                <button type="button" data-next-step class="rounded-xl bg-[#009f72] px-5 py-3 text-sm font-extrabold text-white hover:bg-[#00855f]">Lanjut ke Langkah 3</button>
            </div>
        </section>

        <section class="space-y-3" data-form-step="2" hidden>
            <div class="rounded-xl border border-slate-200 shadow-sm">
                <div class="border-b border-slate-100 bg-slate-50/70 px-3 py-2.5 sm:px-4">
                    <h2 class="text-sm font-extrabold text-[#17365d]">Langkah <span data-step-heading>2</span>: Data Usaha</h2>
                </div>
                <div class="grid gap-3 p-3 sm:grid-cols-2 sm:gap-4 sm:p-4">
                    <div class="sm:col-span-2" data-resident-applicant-fields @if (old('warga_kelurahan', '1') !== '1') hidden @endif>
                        <h3 class="text-xs font-extrabold text-[#17365d]">Data Pemohon</h3>
                    </div>
                    <div data-resident-applicant-fields @if (old('warga_kelurahan', '1') !== '1') hidden @endif>
                        <label for="nama_pemohon" class="mb-1 block text-[10px] font-semibold text-[#17365d] sm:text-xs">Nama lengkap pemohon <span class="text-rose-600">*</span></label>
                        <input id="nama_pemohon" name="nama_pemohon" value="{{ old('nama_pemohon') }}" required maxlength="150" autocomplete="name" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">
                        @error('nama_pemohon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div data-resident-applicant-fields @if (old('warga_kelurahan', '1') !== '1') hidden @endif>
                        <label for="nomor_telepon" class="mb-1 block text-[10px] font-semibold text-[#17365d] sm:text-xs">Nomor telepon aktif <span class="text-rose-600">*</span></label>
                        <input id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required maxlength="30" autocomplete="tel" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">
                        @error('nomor_telepon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2" data-resident-applicant-fields @if (old('warga_kelurahan', '1') !== '1') hidden @endif>
                        <label for="alamat_pemohon" class="mb-1 block text-[10px] font-semibold text-[#17365d] sm:text-xs">Alamat lengkap <span class="text-rose-600">*</span></label>
                        <textarea id="alamat_pemohon" name="alamat_pemohon" rows="2" required maxlength="1000" autocomplete="street-address" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-800 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">{{ old('alamat_pemohon') }}</textarea>
                        @error('alamat_pemohon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2 border-t border-slate-100" data-resident-applicant-fields @if (old('warga_kelurahan', '1') !== '1') hidden @endif></div>
                    @foreach ($serviceFields as $field)
                        <div @class(['sm:col-span-2' => $field['name'] === 'alamat_usaha'])>
                            <label for="{{ $field['name'] }}" class="mb-1 block text-[10px] font-semibold text-[#17365d] sm:text-xs">{{ $field['label'] }}@if ($field['required']) <span class="text-rose-600">*</span> @endif</label>
                            @if ($field['type'] === 'textarea')
                                <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="2" placeholder="{{ $field['placeholder'] ?? '' }}" @if (isset($field['max'])) maxlength="{{ $field['max'] }}" @endif @if ($field['required']) required @endif class="w-full rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-2 text-xs text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">{{ old($field['name']) }}</textarea>
                            @else
                                <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name']) }}" type="{{ $field['type'] }}" placeholder="{{ $field['placeholder'] ?? '' }}" @if (isset($field['max'])) maxlength="{{ $field['max'] }}" @endif @if ($field['required']) required @endif class="w-full rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-2 text-xs text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">
                            @endif
                            @error($field['name']) <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                    <div class="sm:col-span-2">
                        <label for="uraian_permohonan" class="mb-1 block text-[10px] font-semibold text-[#17365d] sm:text-xs">Keperluan <span class="text-rose-600">*</span></label>
                        <textarea id="uraian_permohonan" name="uraian_permohonan" rows="3" required maxlength="3000" placeholder="Contoh: Pengajuan izin usaha dagang / surat keterangan usaha untuk kebutuhan perbankan atau modal usaha" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-2 text-xs text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">{{ old('uraian_permohonan') }}</textarea>
                        @error('uraian_permohonan') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
            <div class="flex justify-between gap-3">
                <button type="button" data-prev-step class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Kembali</button>
                <button type="button" data-next-step class="rounded-lg bg-[#009f72] px-4 py-2 text-xs font-extrabold text-white hover:bg-[#00855f]">Lanjut ke Langkah 3</button>
            </div>
        </section>

        <section class="space-y-5" data-form-step="3" hidden>
            <div class="rounded-2xl border border-slate-200 shadow-sm">
                <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <h2 class="text-sm font-extrabold text-[#17365d]">Langkah <span data-step-heading>3</span>: Upload Dokumen</h2>
                </div>
                <div class="space-y-5 p-5 sm:p-6">
                    <p class="text-sm leading-6 text-slate-600">Unggah dokumen persyaratan berikut untuk Surat Keterangan Usaha:</p>
                    <div class="space-y-5">
                        @foreach ($documentLabels as $key => $label)
                            <div>
                                <label for="dokumen-{{ $key }}" class="mb-1.5 block text-sm font-bold text-slate-700">{{ $label }} <span class="text-rose-600">*</span></label>
                                <input id="dokumen-{{ $key }}" name="dokumen[{{ $key }}]" type="file" accept=".pdf,.jpg,.jpeg,.png" required data-document-input="{{ $key }}" class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-2 text-sm text-slate-700 shadow-sm file:mr-4 file:border-0 file:bg-emerald-50 file:px-4 file:py-3 file:text-sm file:font-bold file:text-emerald-800">
                                @error('dokumen.'.$key) <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                    </div>
                    <p class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center text-xs leading-5 text-slate-600">Dokumen ini membantu proses verifikasi. Unggah file JPG, PNG, atau PDF maksimal 2MB.</p>
                </div>
            </div>
            <div class="flex justify-between gap-3">
                <button type="button" data-prev-step class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Kembali</button>
                <button type="button" data-next-step class="rounded-xl bg-[#009f72] px-5 py-3 text-sm font-extrabold text-white hover:bg-[#00855f]">Lanjut ke Langkah 4</button>
            </div>
        </section>

        <section class="space-y-5" data-form-step="4" hidden>
            <div class="rounded-2xl border border-slate-200 shadow-sm">
                <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <h2 class="text-sm font-extrabold text-[#17365d]">Langkah <span data-step-heading>4</span>: Konfirmasi Pengajuan</h2>
                </div>
                <div class="space-y-5 p-5 sm:p-6">
                    <dl class="grid gap-x-6 gap-y-4 rounded-xl bg-slate-50 p-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                        <div class="flex flex-col items-center text-center"><dt class="text-xs text-slate-500">Nama pemohon</dt><dd class="text-center font-bold text-slate-800" data-summary="nama_pemohon">-</dd></div>
                        <div class="flex flex-col items-center text-center"><dt class="text-xs text-slate-500">Jenis layanan</dt><dd class="text-center font-bold text-slate-800">{{ $layanan->nama_layanan }}</dd></div>
                        <div class="flex flex-col items-center text-center"><dt class="text-xs text-slate-500">Nama usaha</dt><dd class="text-center font-bold text-slate-800" data-summary="nama_usaha">-</dd></div>
                        <div class="flex flex-col items-center text-center"><dt class="text-xs text-slate-500">Jenis usaha</dt><dd class="text-center font-bold text-slate-800" data-summary="jenis_usaha">-</dd></div>
                        <div class="flex flex-col items-center text-center"><dt class="text-xs text-slate-500">Alamat usaha</dt><dd class="text-center font-bold text-slate-800" data-summary="alamat_usaha">-</dd></div>
                        <div class="flex flex-col items-center text-center"><dt class="text-xs text-slate-500">Lama usaha</dt><dd class="text-center font-bold text-slate-800" data-summary="lama_usaha">-</dd></div>
                        <div class="flex flex-col items-center text-center sm:col-span-2 lg:col-span-3"><dt class="text-xs text-slate-500">Keperluan</dt><dd class="text-center font-bold text-slate-800" data-summary="uraian_permohonan">-</dd></div>
                    </dl>
                    <section class="overflow-hidden rounded-xl border border-slate-200" aria-labelledby="uploaded-documents-heading">
                        <h3 id="uploaded-documents-heading" class="border-b border-slate-100 bg-slate-50 px-4 py-3 text-xs font-extrabold uppercase tracking-wide text-[#17365d]">Dokumen Pendukung</h3>
                        <ul class="divide-y divide-slate-100">
                            @foreach ($documentLabels as $key => $label)
                                <li class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 px-4 py-3 text-sm">
                                    <span class="text-slate-700">
                                        @if ($key === 'identity')
                                            Upload KTP
                                        @elseif ($key === 'family_card')
                                            Upload KK
                                        @else
                                            {{ $label }}
                                        @endif
                                    </span>
                                    <span class="inline-flex items-center gap-2 font-semibold text-amber-700" data-document-summary="{{ $key }}" aria-live="polite">
                                        <span aria-hidden="true">◷</span>
                                        <span data-document-status>Belum dipilih</span>
                                        <span class="font-normal text-slate-500" data-document-filename></span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                    <label class="flex items-center justify-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-center text-sm leading-6 text-slate-700">
                        <input type="checkbox" name="persetujuan_data" value="1" required @checked(old('persetujuan_data')) class="h-4 w-4 shrink-0 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                        <span class="text-center">Saya menyatakan data dan dokumen yang dikirim benar serta menyetujui penggunaannya untuk memproses permohonan layanan ini.</span>
                    </label>
                    @error('persetujuan_data') <p class="text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    @if ($errors->any())
                        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">Periksa kembali data dan dokumen yang wajib dilengkapi.</div>
                    @endif
                </div>
            </div>
            <div class="flex justify-between gap-3">
                <button type="button" data-prev-step class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Kembali</button>
                <button type="submit" class="rounded-xl bg-[#009f72] px-5 py-3 text-sm font-extrabold text-white hover:bg-[#00855f]">Kirim Permohonan</button>
            </div>
        </section>
    </form>
</div>

<script>
    (() => {
        const form = document.querySelector('[data-business-form]');
        if (!form) return;

        const allSteps = Array.from(form.querySelectorAll('[data-form-step]'));
        const progress = form.parentElement.querySelector('[data-step-progress]');
        const progressBar = progress?.parentElement;
        const currentStepLabel = form.parentElement.querySelector('[data-current-step]');
        const residentValue = form.querySelector('[data-resident-value]');
        const residentChoices = Array.from(form.querySelectorAll('[data-resident-choice]'));
        const residentInstructions = form.querySelector('[data-resident-instructions]');
        const nikPanel = form.querySelector('[data-nik-panel]');
        const outsidePanel = form.querySelector('[data-outside-panel]');
        const nikInput = form.querySelector('[data-nik-input]');
        const birthInput = form.querySelector('[data-birth-input]');
        const outsideIdentityFields = Array.from(form.querySelectorAll('[data-outside-identity-field]'));
        const residentApplicantFields = Array.from(form.querySelectorAll('[data-resident-applicant-fields]'));
        const lookupButton = form.querySelector('[data-lookup-button]');
        const lookupLabel = form.querySelector('[data-lookup-label]');
        const lookupMessage = form.querySelector('[data-lookup-message]');
        const residentCard = form.querySelector('[data-resident-card]');
        const residentNext = form.querySelector('[data-resident-next]');
        const outsideNext = form.querySelector('[data-outside-next]');
        const manualNikInput = form.querySelector('#nik_pemohon_manual');
        const applicantName = form.querySelector('#nama_pemohon');
        const applicantAddress = form.querySelector('#alamat_pemohon');
        let currentStep = Number(form.dataset.initialStep ?? 1);
        let residentVerified = false;
        let lookupSequence = 0;
        let autoFilledApplicant = null;

        const clearUnchangedApplicantAutofill = () => {
            if (!autoFilledApplicant) return;
            if (applicantName.value === autoFilledApplicant.nama) applicantName.value = '';
            if (applicantAddress.value === autoFilledApplicant.alamat) applicantAddress.value = '';
            autoFilledApplicant = null;
        };

        const getActiveSteps = () => {
            const isResident = residentValue.value === '1';
            return allSteps.filter((step) => step.dataset.formStep !== 'manual' || !isResident);
        };

        const updateResidentChoice = (value) => {
            lookupSequence++;
            clearUnchangedApplicantAutofill();
            residentValue.value = value;
            residentVerified = false;
            residentNext.hidden = true;
            residentCard.hidden = true;
            lookupButton.disabled = false;
            lookupLabel.textContent = 'Cari NIK';
            lookupMessage.textContent = '';
            lookupMessage.className = 'mt-2 text-sm';
            const isResident = value === '1';
            residentInstructions.textContent = 'Masukkan NIK dan tanggal lahir Anda untuk kami periksa di database kependudukan.';
            residentInstructions.hidden = !isResident;
            nikPanel.hidden = !isResident;
            nikInput.disabled = !isResident;
            nikInput.required = isResident;
            birthInput.disabled = !isResident;
            birthInput.required = isResident;
            outsidePanel.hidden = isResident;
            outsideIdentityFields.forEach((field) => {
                field.disabled = isResident;
            });
            residentApplicantFields.forEach((wrapper) => {
                wrapper.hidden = !isResident;
                wrapper.querySelectorAll('input, textarea, select').forEach((field) => {
                    field.disabled = !isResident;
                });
            });
            if (isResident) {
                nikInput.value = manualNikInput.value || nikInput.value;
                nikInput.focus();
            } else {
                manualNikInput.value = nikInput.value || manualNikInput.value;
            }
        };

        const showStep = (stepNumber) => {
            const activeSteps = getActiveSteps();
            const maxStep = activeSteps.length;
            currentStep = stepNumber;
            allSteps.forEach((step) => {
                step.hidden = activeSteps[currentStep - 1] !== step;
            });
            currentStepLabel.textContent = String(currentStep);
            form.parentElement.querySelector('[data-total-steps]').textContent = String(maxStep);
            progress.style.width = `${(currentStep / maxStep) * 100}%`;
            progressBar.setAttribute('aria-valuenow', String(currentStep));
            progressBar.setAttribute('aria-valuemax', String(maxStep));
            form.querySelectorAll('[data-step-heading]').forEach((heading) => {
                const step = heading.closest('[data-form-step]');
                const baseStep = Number(step?.dataset.formStep);
                heading.textContent = step?.dataset.formStep === 'manual'
                    ? '2'
                    : String(baseStep + (residentValue.value === '0' && baseStep > 1 ? 1 : 0));
            });
            const activeSection = activeSteps[currentStep - 1];
            activeSection?.querySelectorAll('[data-next-step]').forEach((button) => {
                button.textContent = `Lanjut ke Langkah ${currentStep + 1}`;
            });
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });

            if (currentStep === maxStep) {
                ['nama_pemohon', 'nama_usaha', 'jenis_usaha', 'alamat_usaha', 'lama_usaha', 'uraian_permohonan'].forEach((name) => {
                    const input = form.querySelector(`[name="${name}"]:not(:disabled)`);
                    form.querySelector(`[data-summary="${name}"]`).textContent = input?.value.trim() || '-';
                });
                updateDocumentSummary();
            }
        };

        const updateDocumentSummary = () => {
            form.querySelectorAll('[data-document-summary]').forEach((summary) => {
                const key = summary.dataset.documentSummary;
                const fileInput = form.querySelector(`[data-document-input="${key}"]`);
                const file = fileInput.files[0];
                const status = summary.querySelector('[data-document-status]');
                const filename = summary.querySelector('[data-document-filename]');
                const icon = summary.querySelector('[aria-hidden="true"]');

                status.textContent = file ? 'Sudah dipilih' : 'Belum dipilih';
                filename.textContent = file ? file.name : '';
                icon.textContent = file ? '✓' : '◷';
                summary.classList.toggle('text-emerald-700', Boolean(file));
                summary.classList.toggle('text-amber-700', !file);
            });
        };

        form.querySelectorAll('[data-document-input]').forEach((input) => {
            input.addEventListener('change', updateDocumentSummary);
        });

        residentChoices.forEach((choice) => {
            choice.addEventListener('change', () => {
                updateResidentChoice(choice.value);
                showStep(1);
            });
        });
        const selectedChoice = residentChoices.find((choice) => choice.checked);
        if (selectedChoice) {
            updateResidentChoice(selectedChoice.value);
            showStep(currentStep);
        }

        const searchNik = async () => {
            if (!nikInput.reportValidity() || !birthInput.reportValidity()) return;

            const requestedNik = nikInput.value.trim();
            const sequence = ++lookupSequence;
            residentVerified = false;
            residentNext.hidden = true;
            residentCard.hidden = true;
            lookupButton.disabled = true;
            lookupLabel.textContent = 'Memeriksa...';
            lookupMessage.textContent = '';
            lookupMessage.className = 'mt-2 text-sm';

            try {
                const response = await fetch(@json(route('public.layanan.lookup-nik', $layanan)), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                    },
                    body: JSON.stringify({ nik: requestedNik, tanggal_lahir: birthInput.value }),
                });
                const result = await response.json();

                if (sequence !== lookupSequence || requestedNik !== nikInput.value.trim() || residentValue.value !== '1') return;

                if (!response.ok) {
                    lookupMessage.textContent = response.status === 429
                        ? 'Terlalu banyak pemeriksaan. Tunggu sebentar lalu coba kembali.'
                        : (result.errors?.nik?.[0] ?? 'NIK atau tanggal lahir belum dapat diperiksa. Periksa kembali lalu coba lagi.');
                    lookupMessage.classList.add('text-rose-700');
                    return;
                }

                if (!result.found) {
                    lookupMessage.textContent = 'NIK dan tanggal lahir tidak cocok dengan penduduk aktif Bongki. Periksa data atau pilih Penduduk Luar Bongki jika sesuai.';
                    lookupMessage.classList.add('text-rose-700');
                    return;
                }

                residentVerified = true;
                const resident = result.resident;
                const formatValue = (value) => value || '-';
                let birthDate = '';
                if (resident.tanggal_lahir) {
                    birthDate = new Intl.DateTimeFormat('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric',
                    }).format(new Date(`${resident.tanggal_lahir}T00:00:00`));
                }
                const residentFields = {
                    nik: resident.nik,
                    nama: resident.nama,
                    kelahiran: [resident.tempat_lahir, birthDate].filter(Boolean).join(', '),
                    jenis_kelamin: resident.jenis_kelamin,
                    agama: resident.agama,
                    pekerjaan: resident.pekerjaan,
                    alamat: resident.alamat,
                    lingkungan: resident.lingkungan,
                    rt_rw: [resident.rt, resident.rw].filter(Boolean).join(' / '),
                };
                Object.entries(residentFields).forEach(([field, value]) => {
                    residentCard.querySelector(`[data-resident-field="${field}"]`).textContent = formatValue(value);
                });
                applicantName.value = resident.nama || '';
                applicantAddress.value = resident.alamat || '';
                autoFilledApplicant = {
                    nama: applicantName.value,
                    alamat: applicantAddress.value,
                };
                residentCard.hidden = false;
                lookupMessage.textContent = '';
                lookupMessage.classList.add('text-emerald-800');
                residentNext.hidden = false;
            } catch (error) {
                if (sequence === lookupSequence) {
                    lookupMessage.textContent = 'Pemeriksaan NIK gagal karena gangguan koneksi. Silakan coba kembali.';
                    lookupMessage.classList.add('text-rose-700');
                }
            } finally {
                if (sequence === lookupSequence) {
                    lookupButton.disabled = false;
                    lookupLabel.textContent = 'Cari NIK';
                }
            }
        };

        lookupButton.addEventListener('click', searchNik);
        nikInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                searchNik();
            }
        });
        birthInput.addEventListener('input', () => nikInput.dispatchEvent(new Event('input')));
        nikInput.addEventListener('input', () => {
            lookupSequence++;
            clearUnchangedApplicantAutofill();
            residentVerified = false;
            residentNext.hidden = true;
            residentCard.hidden = true;
            lookupMessage.textContent = '';
            lookupMessage.className = 'mt-2 text-sm';
            lookupButton.disabled = false;
            lookupLabel.textContent = 'Cari NIK';
        });

        residentNext.addEventListener('click', () => {
            if (!residentVerified) return;
            showStep(2);
        });

        outsideNext.addEventListener('click', () => showStep(2));

        form.querySelectorAll('[data-next-step]').forEach((button) => {
            button.addEventListener('click', () => {
                const activeStep = getActiveSteps()[currentStep - 1];
                const requiredFields = Array.from(activeStep.querySelectorAll('[required]'));
                const invalidField = requiredFields.find((field) => !field.checkValidity());
                if (invalidField) {
                    invalidField.reportValidity();
                    return;
                }
                showStep(Math.min(currentStep + 1, getActiveSteps().length));
            });
        });

        form.querySelectorAll('[data-prev-step]').forEach((button) => {
            button.addEventListener('click', () => showStep(Math.max(currentStep - 1, 1)));
        });

        form.addEventListener('submit', (event) => {
            const activeSteps = getActiveSteps();
            if (currentStep !== activeSteps.length) {
                event.preventDefault();
                return;
            }
            const activeStep = activeSteps[currentStep - 1];
            const invalidField = Array.from(activeStep.querySelectorAll('[required]')).find((field) => !field.checkValidity());
            if (invalidField) {
                event.preventDefault();
                invalidField.reportValidity();
                return;
            }
            if (residentValue.value === '1' && !residentVerified) {
                event.preventDefault();
                showStep(1);
                lookupMessage.textContent = 'Silakan periksa kembali NIK penduduk Bongki sebelum mengirim permohonan.';
                lookupMessage.classList.add('text-rose-700');
            }
        });
    })();
</script>
