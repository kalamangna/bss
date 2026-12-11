@extends('layouts.admin')
@section('title', 'Kesehatan Keluarga')
@section('page_heading', 'Kesehatan Keluarga')
@section('content')
<div class="health-page">
<header class="mb-2 space-y-0.5">
    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
    <h2 class="text-2xl font-bold tracking-tight leading-tight text-[#17365d]">Kesehatan Keluarga</h2>
    <p class="-mt-0.5 text-sm text-[#7a8fa7]">Satu profil kondisi kesehatan untuk setiap keluarga.</p>
</header>

<form method="GET" action="{{ route('kesehatan-keluarga.index') }}" class="mb-4 grid gap-3 rounded-xl border border-[#dfe7ef] bg-white p-4 shadow-[0_4px_16px_rgba(29,62,95,0.04)] sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
    <label class="block text-sm font-medium">
        Cari profil kesehatan
        <input type="search" name="search" value="{{ $search }}" placeholder="NIK, No. KK, atau nama kepala keluarga" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
    </label>
    <div class="flex gap-2">
        <button type="submit" class="bss-filter-control">Cari</button>
        <a href="{{ route('kesehatan-keluarga.index') }}" class="bss-filter-control">Reset</a>
    </div>
</form>

<section id="kesehatan-registered-card" class="overflow-hidden rounded-xl border border-[#dfe7ef] bg-white shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
    <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-6 py-5">
        <div>
            <h3 class="text-lg font-bold text-[#17365d]">Profil kesehatan keluarga</h3>
            <p class="mt-1 text-sm text-slate-500">{{ $kesehatan->count() }} profil terdaftar.</p>
        </div>
        <button type="button" id="toggle-kesehatan-form" class="inline-flex h-10 items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
            + Tambah profil kesehatan
        </button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3 text-center">NO.</th>
                    <th class="px-6 py-3 text-center">NIK</th>
                    <th class="px-6 py-3 text-center">KEPALA KELUARGA</th>
                    <th class="px-6 py-3 text-center">NOMOR KK</th>
                    <th class="px-6 py-3 text-center">Jumlah bayi dan balita</th>
                    <th class="px-6 py-3 text-center">Ibu hamil</th>
                    <th class="px-6 py-3 text-center">Lansia</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($kesehatan as $item)
                    <tr>
                        <td class="px-6 py-4 text-center font-medium">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-center font-medium">{{ $item->keluarga->nik_kepala_keluarga ?: '-' }}</td>
                        <td class="px-6 py-4 text-center font-medium">{{ $item->keluarga->nama_kepala_keluarga ?: '-' }}</td>
                        <td class="px-6 py-4 text-center font-medium">{{ $item->keluarga->no_kk }}</td>
                        <td class="px-6 py-4 text-center">{{ $item->bayi_balita_count }}</td>
                        <td class="px-6 py-4 text-center">{{ $item->ibu_hamil_count }}</td>
                        <td class="px-6 py-4 text-center">{{ $item->lansia_count }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('kesehatan-keluarga.show', $item) }}" class="detail-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Lihat detail kesehatan keluarga" aria-label="Lihat detail kesehatan keluarga">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 17.99 18.75 12 18.75 2.25 12 2.25 12Zm9.75 3.375A3.375 3.375 0 1 0 12 8.625a3.375 3.375 0 0 0 0 6.75Z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-slate-500">Belum ada profil kesehatan keluarga.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<form id="kesehatan-form" action="{{ route('kesehatan-keluarga.store') }}" method="POST" class="{{ $errors->any() ? '' : 'hidden ' }}space-y-5 rounded-xl border border-[#dfe7ef] bg-white p-6 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
    @csrf
    <div class="flex items-start justify-between gap-4">
        <h3 class="text-lg font-bold text-[#17365d]">Tambah profil kesehatan</h3>
        <button type="button" id="cancel-kesehatan-form" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</button>
    </div>
    <label class="block text-sm font-medium">
        Keluarga
        <select id="kesehatan-keluarga-id" name="keluarga_id" required class="mt-1 block w-full border-slate-300 px-3 py-2">
            <option value="">Pilih keluarga</option>
            @foreach ($keluarga as $item)
                <option value="{{ $item->id }}">{{ $item->no_kk }} - {{ $item->nama_kepala_keluarga }}</option>
            @endforeach
        </select>
    </label>
    <div class="grid gap-3 text-sm">
        <label class="flex items-center gap-2"><input id="kesehatan-ada-bayi" type="checkbox" name="ada_bayi_balita" value="1"> Ada bayi dan balita</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="terdata_posyandu" value="1"> Terdata Posyandu</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="rutin_posyandu" value="1"> Rutin Posyandu</label>
        <label class="flex items-center gap-2"><input id="kesehatan-ada-ibu-hamil" type="checkbox" name="ada_ibu_hamil" value="1"> Ada ibu hamil</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="butuh_pendampingan" value="1"> Butuh pendampingan</label>
        <label class="flex items-center gap-2"><input id="kesehatan-ada-lansia" type="checkbox" name="ada_lansia" value="1"> Ada lansia</label>
    </div>
    <div id="kesehatan-bayi-followup" class="health-followup-panel hidden space-y-2 rounded-lg border border-amber-200 bg-amber-50 p-4">
        <label class="block text-sm font-semibold text-slate-700">Anggota bayi dan balita</label>
        <select id="kesehatan-bayi-members" name="bayi_balita_penduduk_ids[]" multiple class="block min-h-[92px] w-full border-slate-300 px-3 py-2 text-sm"></select>
        <p class="text-xs text-slate-500">Pilih anggota keluarga yang perlu ditindaklanjuti.</p>
    </div>
    <div id="kesehatan-ibu-followup" class="health-followup-panel hidden space-y-3 rounded-lg border border-amber-200 bg-amber-50 p-4">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-semibold text-slate-700">Tindak lanjut ibu hamil</p>
            <button type="button" id="add-ibu-followup" class="rounded-lg border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-800">+ Tambah ibu</button>
        </div>
        <div id="ibu-followup-rows" class="space-y-3"></div>
    </div>
    <div id="kesehatan-lansia-followup" class="health-followup-panel hidden space-y-2 rounded-lg border border-amber-200 bg-amber-50 p-4">
        <label class="block text-sm font-semibold text-slate-700">Anggota lansia</label>
        <select id="kesehatan-lansia-members" name="lansia_penduduk_ids[]" multiple class="block min-h-[92px] w-full border-slate-300 px-3 py-2 text-sm"></select>
        <p class="text-xs text-slate-500">Pilih anggota keluarga yang perlu ditindaklanjuti.</p>
    </div>
    <label class="block text-sm font-medium">
        Kondisi lansia
        <textarea name="kondisi_lansia" rows="3" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('kondisi_lansia') }}</textarea>
    </label>
    <button type="submit" class="w-full bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Simpan profil</button>
</form>
</div>

@php
    $healthFamilyMembers = $keluarga->mapWithKeys(function ($family) {
        return [$family->id => $family->penduduk->map(function ($person) {
            $ageInMonths = $person->tanggal_lahir ? $person->tanggal_lahir->diffInMonths(now()) : null;

            return [
                'id' => $person->id,
                'label' => $person->nama_lengkap.' - '.$person->nik,
                'is_bayi_balita' => $ageInMonths !== null && $ageInMonths <= 60,
                'is_lansia' => $person->tanggal_lahir?->age >= 60,
                'is_perempuan' => strtolower((string) $person->jenis_kelamin) === 'perempuan',
            ];
        })->values()->all()];
    })->all();
@endphp

<script>
    const toggleKesehatanForm = document.getElementById('toggle-kesehatan-form');
    const kesehatanForm = document.getElementById('kesehatan-form');
    const kesehatanRegisteredCard = document.getElementById('kesehatan-registered-card');
    const cancelKesehatanForm = document.getElementById('cancel-kesehatan-form');
    const kesehatanFamilySelect = document.getElementById('kesehatan-keluarga-id');
    const kesehatanBayiCheckbox = document.getElementById('kesehatan-ada-bayi');
    const kesehatanIbuCheckbox = document.getElementById('kesehatan-ada-ibu-hamil');
    const kesehatanLansiaCheckbox = document.getElementById('kesehatan-ada-lansia');
    const kesehatanBayiFollowup = document.getElementById('kesehatan-bayi-followup');
    const kesehatanIbuFollowup = document.getElementById('kesehatan-ibu-followup');
    const kesehatanLansiaFollowup = document.getElementById('kesehatan-lansia-followup');
    const kesehatanBayiMembers = document.getElementById('kesehatan-bayi-members');
    const kesehatanLansiaMembers = document.getElementById('kesehatan-lansia-members');
    const ibuFollowupRows = document.getElementById('ibu-followup-rows');
    const healthFamilyMembers = @json($healthFamilyMembers);
    let ibuFollowupIndex = 0;

    const selectedFamilyMembers = () => healthFamilyMembers[kesehatanFamilySelect?.value] ?? [];
    const setSectionEnabled = (section, enabled) => {
        section?.classList.toggle('hidden', !enabled);
        section?.querySelectorAll('input, select, textarea').forEach((field) => { field.disabled = !enabled; });
    };
    const fillMemberSelect = (select, predicate, emptyLabel) => {
        if (!select) return;
        select.innerHTML = '';
        const members = selectedFamilyMembers().filter(predicate);
        if (!members.length) {
            const option = new Option(emptyLabel, '');
            option.disabled = true;
            select.add(option);
            return;
        }
        members.forEach((member) => select.add(new Option(member.label, member.id)));
    };
    const addIbuFollowupRow = () => {
        const rowIndex = ibuFollowupIndex++;
        const row = document.createElement('div');
        row.className = 'grid gap-2 rounded-lg border border-amber-200 bg-white p-3 sm:grid-cols-2';
        row.innerHTML = `<div class="sm:col-span-2"><label class="block text-xs font-semibold text-slate-600">Penduduk ibu hamil<select name="ibu_hamil_followups[${rowIndex}][penduduk_id]" class="ibu-followup-member mt-1 block w-full border-slate-300 px-3 py-2 text-sm"></select></label></div><label class="block text-xs font-semibold text-slate-600">Usia kehamilan (minggu)<input type="number" min="0" max="45" name="ibu_hamil_followups[${rowIndex}][usia_kehamilan]" class="mt-1 block w-full border-slate-300 px-3 py-2 text-sm"></label><label class="block text-xs font-semibold text-slate-600">Pemeriksaan<input name="ibu_hamil_followups[${rowIndex}][pemeriksaan_kehamilan]" class="mt-1 block w-full border-slate-300 px-3 py-2 text-sm"></label><label class="block text-xs font-semibold text-slate-600">Tempat pemeriksaan<input name="ibu_hamil_followups[${rowIndex}][tempat_pemeriksaan]" class="mt-1 block w-full border-slate-300 px-3 py-2 text-sm"></label><div class="flex items-end justify-end"><button type="button" class="remove-ibu-followup rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700">Hapus</button></div>`;
        row.querySelector('.remove-ibu-followup').addEventListener('click', () => row.remove());
        ibuFollowupRows?.appendChild(row);
        fillMemberSelect(row.querySelector('.ibu-followup-member'), (member) => member.is_perempuan, 'Tidak ada penduduk perempuan pada keluarga ini.');
    };
    const refreshHealthFollowups = () => {
        const hasFamily = Boolean(kesehatanFamilySelect?.value);
        const showBayi = hasFamily && Boolean(kesehatanBayiCheckbox?.checked);
        const showIbu = hasFamily && Boolean(kesehatanIbuCheckbox?.checked);
        const showLansia = hasFamily && Boolean(kesehatanLansiaCheckbox?.checked);
        setSectionEnabled(kesehatanBayiFollowup, showBayi);
        setSectionEnabled(kesehatanIbuFollowup, showIbu);
        setSectionEnabled(kesehatanLansiaFollowup, showLansia);
        fillMemberSelect(kesehatanBayiMembers, (member) => member.is_bayi_balita, 'Tidak ada bayi dan balita terdata.');
        fillMemberSelect(kesehatanLansiaMembers, (member) => member.is_lansia, 'Tidak ada lansia terdata.');
        if (showIbu && !ibuFollowupRows?.children.length) addIbuFollowupRow();
        if (!showIbu && ibuFollowupRows) ibuFollowupRows.innerHTML = '';
    };

    toggleKesehatanForm?.addEventListener('click', () => {
        kesehatanRegisteredCard?.classList.add('hidden');
        kesehatanForm?.classList.remove('hidden');
        kesehatanForm?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    cancelKesehatanForm?.addEventListener('click', () => {
        kesehatanForm?.classList.add('hidden');
        kesehatanRegisteredCard?.classList.remove('hidden');
        kesehatanRegisteredCard?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    kesehatanFamilySelect?.addEventListener('change', refreshHealthFollowups);
    kesehatanBayiCheckbox?.addEventListener('change', refreshHealthFollowups);
    kesehatanIbuCheckbox?.addEventListener('change', refreshHealthFollowups);
    kesehatanLansiaCheckbox?.addEventListener('change', refreshHealthFollowups);
    document.getElementById('add-ibu-followup')?.addEventListener('click', addIbuFollowupRow);
    refreshHealthFollowups();

    @if ($errors->any())
        kesehatanRegisteredCard?.classList.add('hidden');
    @endif
</script>
<style>
    body.dark-mode .health-followup-panel {
        border-color: #92400e !important;
        background: #451a03 !important;
    }

    body.dark-mode .health-followup-panel .bg-white {
        background: #1e293b !important;
        border-color: #475569 !important;
    }
</style>
@endsection
