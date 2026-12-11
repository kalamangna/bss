@extends('layouts.admin')
@section('title', 'Kesehatan Penduduk')
@section('page_heading', 'Kesehatan Penduduk')
@section('content')
<div class="health-page">
    <header class="mb-2 space-y-0.5">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
        <h2 class="text-2xl font-bold tracking-tight leading-tight text-[#17365d]">Kesehatan Penduduk</h2>
        <p class="-mt-0.5 text-sm text-[#7a8fa7]">Catat riwayat kesehatan individu tanpa mengubah data inti penduduk.</p>
    </header>

    <div id="health-history-browser-card" class="{{ $errors->any() ? 'hidden ' : '' }}space-y-5">
        <form id="health-history-search-form" action="{{ route('kesehatan-penduduk.index') }}" method="GET" class="flex flex-col gap-3 rounded-xl border border-[#dfe7ef] bg-white p-4 shadow-[0_4px_16px_rgba(29,62,95,0.04)] sm:flex-row sm:items-end sm:p-5">
                <label for="health-history-search" class="health-history-search-label min-w-0 flex-1 text-sm font-medium text-[#526d89]">
                    Cari riwayat kesehatan
                    <input id="health-history-search" type="search" name="search" value="{{ $search }}" placeholder="NIK atau nama penduduk" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm">
                </label>
                <div class="flex shrink-0 gap-2">
                    <button type="submit" class="bss-filter-control">Cari</button>
                    <a href="{{ route('kesehatan-penduduk.index') }}" class="bss-filter-control">Reset</a>
                </div>
        </form>

    <section id="health-history-list-card" class="overflow-hidden rounded-xl border border-[#dfe7ef] bg-white shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
        <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-6 py-5">
            <div>
                <h3 class="text-lg font-bold text-[#17365d]">Daftar riwayat kesehatan</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $kesehatan->count() }} catatan tersimpan.</p>
            </div>
            <button type="button" id="toggle-health-history-form" aria-controls="health-history-form-card" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                <span>Tambah riwayat kesehatan</span>
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-center text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3 text-center">No.</th>
                        <th class="px-6 py-3 text-center">NIK</th>
                        <th class="px-6 py-3 text-center">Penduduk</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-center">Kategori</th>
                        <th class="px-6 py-3 text-center">Stunting</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($kesehatan as $item)
                        <tr>
                            <td class="px-6 py-4 text-center">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-center">{{ $item->penduduk->nik ?: '-' }}</td>
                            <td class="px-6 py-4 text-center font-medium">{{ $item->penduduk->nama_lengkap }}</td>
                            <td class="px-6 py-4 text-center">{{ config('health.status_kesehatan.'.$item->status_kesehatan, $item->status_kesehatan ?: 'Belum dicatat') }}</td>
                            <td class="px-6 py-4 text-center">{{ $item->kategori_khusus ?: '-' }}</td>
                            <td class="px-6 py-4 text-center">{{ $item->indikasi_stunting ? 'Ya' : 'Tidak' }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('kesehatan-penduduk.show', array_filter(['kesehatanPenduduk' => $item, 'search' => $search ?: null])) }}" class="detail-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Lihat detail riwayat kesehatan" aria-label="Lihat detail riwayat kesehatan">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 17.99 18.75 12 18.75 2.25 12 2.25 12Zm9.75 3.375A3.375 3.375 0 1 0 12 8.625a3.375 3.375 0 0 0 0 6.75Z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada riwayat kesehatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    </div>

    <section id="health-history-form-card" class="{{ $errors->any() ? '' : 'hidden ' }}space-y-5 rounded-xl border border-[#dfe7ef] bg-white p-6 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-[#17365d]">Tambah riwayat kesehatan</h3>
                <p class="mt-1 text-sm text-slate-500">Isi catatan kesehatan untuk penduduk yang dipilih.</p>
            </div>
            <button type="button" id="cancel-health-history-form" class="inline-flex h-9 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Kembali ke daftar</button>
        </div>
        <form action="{{ route('kesehatan-penduduk.store') }}" method="POST" class="space-y-5" data-health-category-form>
            @csrf
            @php
                $selectedResidentLabel = $selectedPenduduk
                    ? implode(' · ', array_filter([
                        $selectedPenduduk->nama_lengkap.' - '.$selectedPenduduk->nik,
                        $selectedPenduduk->keluarga?->no_kk ? 'KK '.$selectedPenduduk->keluarga->no_kk : null,
                        $selectedPenduduk->keluarga?->wilayah
                            ? $selectedPenduduk->keluarga->wilayah->lingkungan.', RW '.$selectedPenduduk->keluarga->wilayah->rw.', RT '.$selectedPenduduk->keluarga->wilayah->rt
                            : null,
                    ]))
                    : '';
            @endphp
            <div class="relative" data-resident-autocomplete data-search-url="{{ route('kesehatan-penduduk.residents.search') }}">
                <label for="health-resident-search" class="block text-sm font-medium">Penduduk
                    <input id="health-resident-search" type="search" autocomplete="off" required role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="health-resident-results" placeholder="Cari nama atau NIK penduduk" value="{{ $selectedResidentLabel }}" class="mt-1 block w-full border-slate-300 px-3 py-2.5">
                </label>
                <input type="hidden" name="penduduk_id" data-health-resident-selector value="{{ $selectedPenduduk?->id }}" data-resident-age="{{ $selectedPenduduk?->tanggal_lahir?->age ?? '' }}" data-resident-gender="{{ strtolower((string) $selectedPenduduk?->jenis_kelamin) }}">
                <div id="health-resident-results" role="listbox" class="absolute z-30 mt-1 hidden max-h-64 w-full overflow-y-auto rounded-lg border border-slate-300 bg-white shadow-lg"></div>
                <p id="health-resident-search-status" role="status" aria-live="polite" class="mt-1 text-xs text-slate-500">Ketik minimal 2 karakter untuk mencari nama atau NIK.</p>
                <button type="button" data-clear-resident class="{{ $selectedPenduduk ? '' : 'hidden ' }}mt-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700">Ganti penduduk</button>
            </div>
            <label class="block text-sm font-medium"><span data-health-status-label data-default-label="Status kesehatan" data-baby-label="Status kesehatan bayi dan balita" data-elderly-label="Kondisi kesehatan lansia">Status kesehatan</span>
                <select name="status_kesehatan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Pilih status kesehatan</option>
                    @foreach (config('health.status_kesehatan') as $value => $label)
                        <option value="{{ $value }}" @selected(old('status_kesehatan') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-medium">Kategori khusus
                <select name="kategori_khusus" data-health-category class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="" @selected(old('kategori_khusus') === null)>Tidak ada kategori khusus</option>
                    @foreach (config('health.kategori_khusus') as $value => $label)
                        <option value="{{ $value }}" data-health-category-option="{{ $value }}" @selected(old('kategori_khusus') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label data-health-section="baby" class="hidden block text-sm font-medium">Indikasi stunting
                <select name="indikasi_stunting" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Pilih jawaban</option>
                    <option value="1" @selected(old('indikasi_stunting') === '1')>Ya</option>
                    <option value="0" @selected(old('indikasi_stunting') === '0')>Tidak</option>
                </select>
            </label>
            <div data-health-section="pregnancy" class="hidden grid gap-3 sm:grid-cols-2">
                <label class="block text-sm font-medium">Status kehamilan
                    <select name="status_kehamilan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status kehamilan</option>
                        @foreach (config('health.status_kehamilan') as $value => $label)
                            <option value="{{ $value }}" @selected(old('status_kehamilan') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">Usia kehamilan
                    <select name="usia_kehamilan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih usia kehamilan</option>
                        @foreach (config('health.usia_kehamilan') as $weeks)
                            <option value="{{ $weeks }}" @selected((string) old('usia_kehamilan') === (string) $weeks)>{{ $weeks }} minggu</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div data-health-section="pregnancy" class="hidden grid gap-3 sm:grid-cols-2">
                <label class="block text-sm font-medium">Pemeriksaan kehamilan
                    <select name="pemeriksaan_kehamilan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih pemeriksaan</option>
                        @foreach (config('health.pemeriksaan_kehamilan') as $value => $label)
                            <option value="{{ $value }}" @selected(old('pemeriksaan_kehamilan') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">Tempat pemeriksaan
                    <select name="tempat_pemeriksaan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih tempat pemeriksaan</option>
                        @foreach (config('health.tempat_pemeriksaan') as $value => $label)
                            <option value="{{ $value }}" @selected(old('tempat_pemeriksaan') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label class="block text-sm font-medium"><span data-health-support-label data-default-label="Kebutuhan pendampingan" data-elderly-label="Kebutuhan pendampingan lansia">Kebutuhan pendampingan</span>
                <select name="kebutuhan_pendampingan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Pilih kebutuhan pendampingan</option>
                    @foreach (config('health.kebutuhan_pendampingan') as $value => $label)
                        <option value="{{ $value }}" @selected(old('kebutuhan_pendampingan') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-medium">Keterangan
                <textarea name="keterangan" rows="3" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('keterangan') }}</textarea>
            </label>
            <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">Simpan riwayat</button>
        </form>
    </section>
</div>

<script>
    const healthHistoryBrowser = document.getElementById('health-history-browser-card');
    const healthHistoryForm = document.getElementById('health-history-form-card');
    const healthHistoryToggle = document.getElementById('toggle-health-history-form');
    const healthHistoryCancel = document.getElementById('cancel-health-history-form');

    const setHealthHistoryFormVisible = (visible) => {
        healthHistoryBrowser?.classList.toggle('hidden', visible);
        healthHistoryForm?.classList.toggle('hidden', !visible);
        healthHistoryToggle?.setAttribute('aria-expanded', String(visible));

        if (visible) {
            healthHistoryForm?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            healthHistoryForm?.querySelector('select, input, textarea')?.focus({ preventScroll: true });
        } else {
            healthHistoryBrowser?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            healthHistoryToggle?.focus({ preventScroll: true });
        }
    };

    healthHistoryToggle?.addEventListener('click', () => setHealthHistoryFormVisible(true));
    healthHistoryCancel?.addEventListener('click', () => setHealthHistoryFormVisible(false));
</script>
<script>
    document.querySelectorAll('[data-resident-autocomplete]').forEach((autocomplete) => {
        const form = autocomplete.closest('form');
        const searchInput = autocomplete.querySelector('#health-resident-search');
        const residentId = autocomplete.querySelector('[data-health-resident-selector]');
        const results = autocomplete.querySelector('#health-resident-results');
        const status = autocomplete.querySelector('#health-resident-search-status');
        const clearButton = autocomplete.querySelector('[data-clear-resident]');
        let debounceTimer;
        let activeRequest;

        const closeResults = () => {
            results?.classList.add('hidden');
            searchInput?.setAttribute('aria-expanded', 'false');
        };

        const clearResident = () => {
            residentId.value = '';
            residentId.dataset.residentAge = '';
            residentId.dataset.residentGender = '';
            searchInput.value = '';
            searchInput.readOnly = false;
            searchInput.setCustomValidity('');
            clearButton?.classList.add('hidden');
            status.textContent = 'Ketik minimal 2 karakter untuk mencari nama atau NIK.';
            closeResults();
            residentId.dispatchEvent(new Event('change', { bubbles: true }));
            searchInput.focus();
        };

        const selectResident = (resident) => {
            residentId.value = resident.id;
            residentId.dataset.residentAge = resident.age ?? '';
            residentId.dataset.residentGender = resident.gender ?? '';
            searchInput.value = resident.label;
            searchInput.readOnly = true;
            searchInput.setCustomValidity('');
            clearButton?.classList.remove('hidden');
            status.textContent = `Penduduk terpilih: ${resident.name}, NIK ${resident.nik}.`;
            closeResults();
            residentId.dispatchEvent(new Event('change', { bubbles: true }));
        };

        const showResults = (residents) => {
            results.replaceChildren();

            if (!residents.length) {
                const empty = document.createElement('p');
                empty.className = 'px-3 py-2 text-sm text-slate-500';
                empty.textContent = 'Penduduk tidak ditemukan.';
                results.append(empty);
            } else {
                residents.forEach((resident) => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.role = 'option';
                    option.className = 'block w-full border-b border-slate-100 px-3 py-2.5 text-left text-sm text-slate-800 transition last:border-b-0 hover:bg-emerald-50 focus:bg-emerald-50 focus:outline-none';
                    option.textContent = resident.label;
                    option.addEventListener('click', () => selectResident(resident));
                    results.append(option);
                });
            }

            results.classList.remove('hidden');
            searchInput.setAttribute('aria-expanded', 'true');
        };

        searchInput?.addEventListener('input', () => {
            if (searchInput.readOnly) return;

            residentId.value = '';
            residentId.dataset.residentAge = '';
            residentId.dataset.residentGender = '';
            residentId.dispatchEvent(new Event('change', { bubbles: true }));
            window.clearTimeout(debounceTimer);
            activeRequest?.abort();

            const query = searchInput.value.trim();
            if (query.length < 2) {
                closeResults();
                status.textContent = 'Ketik minimal 2 karakter untuk mencari nama atau NIK.';
                return;
            }

            status.textContent = 'Mencari penduduk...';
            debounceTimer = window.setTimeout(async () => {
                activeRequest = new AbortController();
                try {
                    const url = new URL(autocomplete.dataset.searchUrl, window.location.origin);
                    url.searchParams.set('q', query);
                    const response = await fetch(url, {
                        headers: { Accept: 'application/json' },
                        signal: activeRequest.signal,
                    });
                    if (!response.ok) throw new Error('Pencarian gagal. Coba lagi.');
                    const payload = await response.json();
                    if (searchInput.value.trim() !== query) return;
                    showResults(payload.data ?? []);
                    status.textContent = `${payload.data?.length ?? 0} hasil ditemukan.`;
                } catch (error) {
                    if (error.name === 'AbortError') return;
                    closeResults();
                    status.textContent = error.message || 'Pencarian gagal. Coba lagi.';
                }
            }, 250);
        });

        searchInput?.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeResults();
            if (event.key === 'ArrowDown' && !results?.classList.contains('hidden')) {
                event.preventDefault();
                results.querySelector('button')?.focus();
            }
        });
        clearButton?.addEventListener('click', clearResident);
        document.addEventListener('click', (event) => {
            if (!autocomplete.contains(event.target)) closeResults();
        });
        form?.addEventListener('submit', (event) => {
            if (!residentId.value) {
                event.preventDefault();
                searchInput.setCustomValidity('Pilih penduduk dari hasil pencarian.');
                searchInput.reportValidity();
                searchInput.focus();
            }
        });
        searchInput?.addEventListener('input', () => searchInput.setCustomValidity(''));

        if (residentId.value) {
            searchInput.readOnly = true;
            status.textContent = 'Penduduk terpilih. Gunakan tombol Ganti penduduk untuk mencari yang lain.';
        }
    });
</script>
@include('kesehatan-penduduk.partials.category-behavior')
<style>
    body.dark-mode main .health-history-search-label {
        color: #e2e8f0 !important;
    }
</style>
@endsection
