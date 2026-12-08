<label class="block text-sm font-medium text-slate-700">Nama Jabatan
    <input name="nama" value="{{ old('nama', $jabatan->nama ?? '') }}" maxlength="100" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Jabatan Atasan
    <select name="parent_id" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
        <option value="">Tidak memiliki atasan</option>
        @foreach ($parentJabatans as $parent)
            <option value="{{ $parent->id }}" @selected((string) old('parent_id', $jabatan->parent_id ?? '') === (string) $parent->id)>{{ $parent->nama }}</option>
        @endforeach
    </select>
</label>
<label class="block text-sm font-medium text-slate-700">Urutan
    <input type="number" name="urutan" min="0" max="65535" value="{{ old('urutan', $jabatan->urutan ?? 0) }}" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="flex items-center gap-3 text-sm font-medium text-slate-700">
    <input type="hidden" name="status_aktif" value="0">
    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $jabatan->status_aktif ?? true))>
    Jabatan aktif
</label>
