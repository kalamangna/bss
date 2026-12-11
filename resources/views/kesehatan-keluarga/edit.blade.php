@extends('layouts.admin')
@section('title', 'Edit Kesehatan Keluarga')
@section('page_heading', 'Edit Kesehatan Keluarga')
@section('content')
<div id="kesehatan-edit-page" class="health-page">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
            <h1 class="text-3xl font-semibold tracking-tight leading-tight">Edit kesehatan keluarga</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui indikator kesehatan keluarga tanpa menghapus riwayat anggota.</p>
        </div>
        <a href="{{ route('kesehatan-keluarga.show', $kesehatan) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali ke detail</a>
    </header>

    @if ($errors->any())
        <div class="border-l-4 border-red-600 bg-red-50 px-4 py-3 text-red-800">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @php
        $existingHealthFollowups = $kesehatan->keluarga->penduduk->flatMap(fn ($person) => $person->kesehatan->map(fn ($record) => ['penduduk' => $person, 'record' => $record]))
            ->unique(fn ($followup) => in_array($followup['record']->kategori_khusus, ['BAYI_BALITA', 'LANSIA'], true)
                ? $followup['penduduk']->id.'-'.$followup['record']->kategori_khusus
                : $followup['record']->id);
        $existingBayiFollowups = $existingHealthFollowups->where('record.kategori_khusus', 'BAYI_BALITA');
        $existingIbuFollowups = $existingHealthFollowups->where('record.kategori_khusus', 'IBU_HAMIL');
        $existingLansiaFollowups = $existingHealthFollowups->where('record.kategori_khusus', 'LANSIA');
        $showBayiFollowup = old('ada_bayi_balita', $kesehatan->ada_bayi_balita) || $existingBayiFollowups->isNotEmpty();
        $showIbuFollowup = old('ada_ibu_hamil', $kesehatan->ada_ibu_hamil) || $existingIbuFollowups->isNotEmpty();
        $showLansiaFollowup = old('ada_lansia', $kesehatan->ada_lansia) || $existingLansiaFollowups->isNotEmpty();
    @endphp

    <form id="edit-kesehatan-form" action="{{ route('kesehatan-keluarga.update', $kesehatan) }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div class="border-b border-slate-200 pb-4">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Keluarga</p>
            <h2 class="mt-2 text-xl font-semibold text-slate-900">{{ $kesehatan->keluarga->nama_kepala_keluarga ?: '-' }}</h2>
            <p class="mt-1 text-sm text-slate-500">NOMOR KK {{ $kesehatan->keluarga->no_kk ?: '-' }}</p>
        </div>
        @if ($existingHealthFollowups->isNotEmpty())
            <div class="health-existing-followups space-y-3 rounded-lg border border-slate-200 bg-slate-50 p-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-700">Tindak lanjut tersimpan</h3>
                    <p class="mt-1 text-xs text-slate-500">Nama dan NIK anggota yang sudah dicatat.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-3 py-2">Penduduk</th><th class="px-3 py-2">NIK</th><th class="px-3 py-2">Kategori</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($existingHealthFollowups as $followup)
                                <tr>
                                    <td class="px-3 py-2 font-medium">{{ $followup['penduduk']->nama_lengkap }}</td>
                                    <td class="px-3 py-2">{{ $followup['penduduk']->nik }}</td>
                                    <td class="px-3 py-2">{{ str_replace('_', ' ', $followup['record']->kategori_khusus) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
        <div class="grid gap-3 text-sm sm:grid-cols-2">
            @foreach ([
                'ada_bayi_balita' => 'Ada bayi dan balita',
                'terdata_posyandu' => 'Terdata Posyandu',
                'rutin_posyandu' => 'Rutin Posyandu',
                'ada_ibu_hamil' => 'Ada ibu hamil',
                'butuh_pendampingan' => 'Butuh pendampingan',
                'ada_lansia' => 'Ada lansia',
            ] as $field => $label)
                <label class="flex items-center gap-2">
                    <input type="hidden" name="{{ $field }}" value="0">
                    <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $kesehatan->{$field})) class="text-amber-600">
                    {{ $label }}
                </label>
            @endforeach
        </div>
        <div id="edit-kesehatan-bayi-followup" data-persist="{{ $existingBayiFollowups->isNotEmpty() ? 'true' : 'false' }}" class="health-followup-panel space-y-2 rounded-lg border border-amber-200 bg-amber-50 p-4">
            <label class="block text-sm font-semibold text-slate-700">Anggota bayi dan balita</label>
            <select id="edit-kesehatan-bayi-members" name="bayi_balita_penduduk_ids[]" multiple class="block min-h-[92px] w-full border-slate-300 px-3 py-2 text-sm"></select>
            <p class="text-xs text-slate-500">Pilih anggota baru yang perlu ditindaklanjuti.</p>
        </div>
        <div id="edit-kesehatan-ibu-followup" data-persist="{{ $existingIbuFollowups->isNotEmpty() ? 'true' : 'false' }}" class="health-followup-panel space-y-3 rounded-lg border border-amber-200 bg-amber-50 p-4">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-semibold text-slate-700">Tindak lanjut ibu hamil</p>
                <button type="button" id="edit-add-ibu-followup" class="rounded-lg border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-800">+ Tambah ibu</button>
            </div>
            <div id="edit-ibu-followup-rows" class="space-y-3"></div>
        </div>
        <div id="edit-kesehatan-lansia-followup" data-persist="{{ $existingLansiaFollowups->isNotEmpty() ? 'true' : 'false' }}" class="health-followup-panel space-y-2 rounded-lg border border-amber-200 bg-amber-50 p-4">
            <label class="block text-sm font-semibold text-slate-700">Anggota lansia</label>
            <select id="edit-kesehatan-lansia-members" name="lansia_penduduk_ids[]" multiple class="block min-h-[92px] w-full border-slate-300 px-3 py-2 text-sm"></select>
            <p class="text-xs text-slate-500">Pilih anggota baru yang perlu ditindaklanjuti.</p>
        </div>
        <label class="block text-sm font-medium">
            Kondisi lansia
            <textarea name="kondisi_lansia" rows="4" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('kondisi_lansia', $kesehatan->kondisi_lansia) }}</textarea>
        </label>
        <button type="submit" class="w-full bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Simpan perubahan</button>
    </form>
</div>
@php
    $editHealthFamilyMembers = $kesehatan->keluarga->penduduk->map(function ($person) {
        $ageInMonths = $person->tanggal_lahir ? $person->tanggal_lahir->diffInMonths(now()) : null;

        return [
            'id' => $person->id,
            'label' => $person->nama_lengkap.' - '.$person->nik,
            'is_bayi_balita' => $ageInMonths !== null && $ageInMonths <= 60,
            'is_lansia' => $person->tanggal_lahir?->age >= 60,
            'is_perempuan' => strtolower((string) $person->jenis_kelamin) === 'perempuan',
            'has_bayi_followup' => $person->kesehatan->contains('kategori_khusus', 'BAYI_BALITA'),
            'has_lansia_followup' => $person->kesehatan->contains('kategori_khusus', 'LANSIA'),
            'pregnancy_followups' => $person->kesehatan->where('kategori_khusus', 'IBU_HAMIL')->map(fn ($record) => [
                'record_id' => $record->id,
                'penduduk_id' => $person->id,
                'usia_kehamilan' => $record->usia_kehamilan,
                'pemeriksaan_kehamilan' => $record->pemeriksaan_kehamilan,
                'tempat_pemeriksaan' => $record->tempat_pemeriksaan,
            ])->values()->all(),
        ];
    })->values()->all();
@endphp
<script>
    const editHealthMembers = @json($editHealthFamilyMembers);
    const editHealthForm = document.getElementById('edit-kesehatan-form');
    const editBayiCheckbox = editHealthForm?.querySelector('[name="ada_bayi_balita"]:not([type="hidden"])');
    const editIbuCheckbox = editHealthForm?.querySelector('[name="ada_ibu_hamil"]:not([type="hidden"])');
    const editLansiaCheckbox = editHealthForm?.querySelector('[name="ada_lansia"]:not([type="hidden"])');
    const editBayiPanel = document.getElementById('edit-kesehatan-bayi-followup');
    const editIbuPanel = document.getElementById('edit-kesehatan-ibu-followup');
    const editLansiaPanel = document.getElementById('edit-kesehatan-lansia-followup');
    const editBayiMembers = document.getElementById('edit-kesehatan-bayi-members');
    const editLansiaMembers = document.getElementById('edit-kesehatan-lansia-members');
    const editIbuRows = document.getElementById('edit-ibu-followup-rows');
    let editIbuIndex = 0;

    const setEditPanel = (panel, enabled) => {
        const persistent = panel?.dataset.persist === 'true';
        panel?.querySelectorAll('input, select, textarea').forEach((field) => { field.disabled = !(enabled || persistent); });
    };
    const fillEditMembers = (select, predicate, emptyLabel) => {
        if (!select) return;
        select.innerHTML = '';
        const members = editHealthMembers.filter(predicate);
        if (!members.length) {
            const option = new Option(emptyLabel, '');
            option.disabled = true;
            select.add(option);
            return;
        }
        members.forEach((member) => {
            const option = new Option(member.label, member.id);
            if (member.has_bayi_followup || member.has_lansia_followup) option.selected = true;
            select.add(option);
        });
    };
    const addEditIbuRow = (existing = null) => {
        const index = editIbuIndex++;
        const row = document.createElement('div');
        row.className = 'grid gap-2 rounded-lg border border-amber-200 bg-white p-3 sm:grid-cols-2';
        row.innerHTML = `<div class="sm:col-span-2"><label class="block text-xs font-semibold text-slate-600">Penduduk ibu hamil<select name="ibu_hamil_followups[${index}][penduduk_id]" class="edit-ibu-member mt-1 block w-full border-slate-300 px-3 py-2 text-sm"></select></label></div><label class="block text-xs font-semibold text-slate-600">Usia kehamilan (minggu)<input type="number" min="0" max="45" name="ibu_hamil_followups[${index}][usia_kehamilan]" class="mt-1 block w-full border-slate-300 px-3 py-2 text-sm"></label><label class="block text-xs font-semibold text-slate-600">Pemeriksaan<input name="ibu_hamil_followups[${index}][pemeriksaan_kehamilan]" class="mt-1 block w-full border-slate-300 px-3 py-2 text-sm"></label><label class="block text-xs font-semibold text-slate-600">Tempat pemeriksaan<input name="ibu_hamil_followups[${index}][tempat_pemeriksaan]" class="mt-1 block w-full border-slate-300 px-3 py-2 text-sm"></label><div class="flex items-end justify-end"><button type="button" class="remove-edit-ibu rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700">Hapus</button></div>`;
        const recordId = document.createElement('input');
        recordId.type = 'hidden';
        recordId.name = `ibu_hamil_followups[${index}][record_id]`;
        recordId.value = existing?.record_id ?? '';
        row.appendChild(recordId);
        row.querySelector('.remove-edit-ibu').addEventListener('click', () => row.remove());
        editIbuRows?.appendChild(row);
        fillEditMembers(row.querySelector('.edit-ibu-member'), (member) => member.is_perempuan, 'Tidak ada penduduk perempuan pada keluarga ini.');
        if (existing) {
            row.querySelector('.edit-ibu-member').value = existing.penduduk_id;
            row.querySelector(`[name="ibu_hamil_followups[${index}][usia_kehamilan]"]`).value = existing.usia_kehamilan ?? '';
            row.querySelector(`[name="ibu_hamil_followups[${index}][pemeriksaan_kehamilan]"]`).value = existing.pemeriksaan_kehamilan ?? '';
            row.querySelector(`[name="ibu_hamil_followups[${index}][tempat_pemeriksaan]"]`).value = existing.tempat_pemeriksaan ?? '';
        }
    };
    const refreshEditFollowups = () => {
        if (!editHealthForm || !editBayiCheckbox || !editIbuCheckbox || !editLansiaCheckbox) return;

        const existingPregnancyFollowups = editHealthMembers.flatMap((member) => member.pregnancy_followups);
        const showBayi = Boolean(editBayiCheckbox?.checked) || editHealthMembers.some((member) => member.has_bayi_followup);
        const showIbu = Boolean(editIbuCheckbox?.checked) || existingPregnancyFollowups.length > 0;
        const showLansia = Boolean(editLansiaCheckbox?.checked) || editHealthMembers.some((member) => member.has_lansia_followup);
        setEditPanel(editBayiPanel, showBayi);
        setEditPanel(editIbuPanel, showIbu);
        setEditPanel(editLansiaPanel, showLansia);
        fillEditMembers(editBayiMembers, (member) => member.is_bayi_balita, 'Tidak ada bayi dan balita terdata.');
        fillEditMembers(editLansiaMembers, (member) => member.is_lansia, 'Tidak ada lansia terdata.');
        if (showIbu && !editIbuRows?.children.length) {
            if (existingPregnancyFollowups.length) existingPregnancyFollowups.forEach((followup) => addEditIbuRow(followup));
            else addEditIbuRow();
        }
        if (!showIbu && editIbuRows) editIbuRows.innerHTML = '';
    };
    editBayiCheckbox?.addEventListener('change', refreshEditFollowups);
    editIbuCheckbox?.addEventListener('change', refreshEditFollowups);
    editLansiaCheckbox?.addEventListener('change', refreshEditFollowups);
    document.getElementById('edit-add-ibu-followup')?.addEventListener('click', addEditIbuRow);
    refreshEditFollowups();
</script>
<style>
    #kesehatan-edit-page {
        view-transition-name: none;
        animation: none !important;
    }

    .health-persistent-followup {
        display: block !important;
    }

    body.dark-mode .health-existing-followups {
        border-color: #334155 !important;
        background: #1e293b !important;
    }

    body.dark-mode .health-existing-followups th,
    body.dark-mode .health-existing-followups td,
    body.dark-mode .health-existing-followups h3,
    body.dark-mode .health-existing-followups p {
        border-color: #475569 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode #edit-kesehatan-form .health-followup-panel {
        border-color: #92400e !important;
        background: #451a03 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode #edit-kesehatan-form .health-followup-panel label,
    body.dark-mode #edit-kesehatan-form .health-followup-panel p {
        color: #fed7aa !important;
    }

    body.dark-mode #edit-kesehatan-form .health-followup-panel select,
    body.dark-mode #edit-kesehatan-form .health-followup-panel input,
    body.dark-mode #edit-kesehatan-form .health-followup-panel textarea,
    body.dark-mode #edit-kesehatan-form .health-followup-panel .bg-white {
        border-color: #475569 !important;
        background: #1e293b !important;
        color: #f8fafc !important;
    }

    body.dark-mode #edit-kesehatan-form .health-followup-panel select option {
        background: #1e293b !important;
        color: #f8fafc !important;
    }

    body.dark-mode #edit-kesehatan-form .health-followup-panel select option:checked,
    body.dark-mode #edit-kesehatan-form .health-followup-panel select option:hover {
        background: #334155 !important;
        color: #ffffff !important;
    }

    body.dark-mode #edit-kesehatan-form .health-followup-panel button {
        border-color: #f59e0b !important;
        background: #451a03 !important;
        color: #fed7aa !important;
    }
</style>
@endsection
