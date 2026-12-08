<label class="block text-sm font-medium text-slate-700">Nama Lengkap
    <input name="nama_lengkap" value="{{ old('nama_lengkap', $aparatur->nama_lengkap ?? '') }}" maxlength="255" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">NIP <span class="font-normal text-slate-500">(opsional)</span>
    <input name="nip" value="{{ old('nip', $aparatur->nip ?? '') }}" maxlength="30" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Tempat Lahir
    <input name="tempat_lahir" value="{{ old('tempat_lahir', $aparatur->tempat_lahir ?? '') }}" maxlength="100" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Tanggal Lahir
    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($aparatur->tanggal_lahir) ? $aparatur->tanggal_lahir->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Agama
    <input name="agama" value="{{ old('agama', $aparatur->agama ?? '') }}" maxlength="50" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Pendidikan Terakhir
    <input name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir', $aparatur->pendidikan_terakhir ?? '') }}" maxlength="100" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Pangkat / Golongan
    <input name="pangkat_golongan" value="{{ old('pangkat_golongan', $aparatur->pangkat_golongan ?? '') }}" maxlength="100" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Nomor Keputusan Pengangkatan
    <input name="nomor_sk_pengangkatan" value="{{ old('nomor_sk_pengangkatan', $aparatur->nomor_sk_pengangkatan ?? '') }}" maxlength="255" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Nomor Keputusan Pemberhentian
    <input name="nomor_sk_pemberhentian" value="{{ old('nomor_sk_pemberhentian', $aparatur->nomor_sk_pemberhentian ?? '') }}" maxlength="255" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="block text-sm font-medium text-slate-700">Jabatan
    <select name="jabatan_id" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
        <option value="">Pilih jabatan</option>
        @foreach ($jabatans as $jabatan)
            <option value="{{ $jabatan->id }}" @selected((string) old('jabatan_id', $aparatur->jabatan_id ?? '') === (string) $jabatan->id)>{{ $jabatan->nama }}</option>
        @endforeach
    </select>
</label>
<label class="block text-sm font-medium text-slate-700">Foto (JPG, PNG, atau WEBP; maksimal 2 MB)
    <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2">
</label>
@if (!empty($aparatur?->foto_path))
    <div class="flex items-center gap-3 text-sm text-slate-600">
        <img src="{{ asset('storage/'.ltrim($aparatur->foto_path, '/')) }}" alt="Foto {{ $aparatur->nama_lengkap }}" class="h-16 w-16 rounded-full object-cover">
        Foto saat ini
    </div>
@endif
<label class="block text-sm font-medium text-slate-700">Urutan dalam Jabatan
    <input type="number" name="urutan" min="0" max="65535" value="{{ old('urutan', $aparatur->urutan ?? 0) }}" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2">
</label>
<label class="flex items-center gap-3 text-sm font-medium text-slate-700">
    <input type="hidden" name="status_aktif" value="0">
    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $aparatur->status_aktif ?? true))>
    Aparatur aktif dan ditampilkan pada struktur publik
</label>
