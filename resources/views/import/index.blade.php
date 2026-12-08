@extends('layouts.admin')
@section('title', 'Import Staging')
@section('page_heading', 'Import Staging')
@section('content')
<header class="mb-2 space-y-0.5"><p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p><h2 class="text-2xl font-bold tracking-tight leading-tight text-[#17365d]">Import Staging</h2><p class="-mt-0.5 text-sm text-[#7a8fa7]">Semua sumber masuk staging sebelum validasi dan mapping.</p></header>
<section class="grid gap-6 lg:grid-cols-4"><form action="{{ route('import.csv.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-xl border bg-white p-5">@csrf<h3 class="font-bold">Upload CSV</h3><input name="sumber" value="CSV" required class="block w-full border px-3 py-2"><input name="nama_batch" placeholder="Nama batch" required class="block w-full border px-3 py-2"><input type="datetime-local" name="tanggal_import" required class="block w-full border px-3 py-2"><input type="file" name="file" accept=".csv,.txt" required class="block w-full border px-3 py-2"><button class="w-full bg-emerald-700 px-3 py-2 font-semibold text-white">Upload CSV</button></form><form action="{{ route('import.excel.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-xl border bg-white p-5">@csrf<h3 class="font-bold">Upload Excel</h3><input name="sumber" value="Excel" required class="block w-full border px-3 py-2"><input name="nama_batch" placeholder="Nama batch" required class="block w-full border px-3 py-2"><input type="datetime-local" name="tanggal_import" required class="block w-full border px-3 py-2"><input type="file" name="file" accept=".xlsx,.xls" required class="block w-full border px-3 py-2"><button class="w-full bg-emerald-700 px-3 py-2 font-semibold text-white">Upload Excel</button></form><form action="{{ route('import.google-sheets.store') }}" method="POST" class="space-y-4 rounded-xl border bg-white p-5">@csrf<h3 class="font-bold">Google Sheets</h3><input name="nama_batch" placeholder="Nama batch" required class="block w-full border px-3 py-2"><input type="datetime-local" name="tanggal_import" required class="block w-full border px-3 py-2"><input type="url" name="url" placeholder="URL CSV Google Sheet yang dipublish" required class="block w-full border px-3 py-2"><p class="text-xs text-slate-500">Gunakan link publik/CSV dari Google Sheets.</p><button class="w-full bg-emerald-700 px-3 py-2 font-semibold text-white">Ambil Sheet</button></form><form action="{{ route('import.batch.store') }}" method="POST" class="space-y-4 rounded-xl border bg-white p-5">@csrf<h3 class="font-bold">Batch Manual</h3><input name="sumber" placeholder="Sumber" required class="block w-full border px-3 py-2"><input name="nama_batch" placeholder="Nama batch" required class="block w-full border px-3 py-2"><input type="datetime-local" name="tanggal_import" required class="block w-full border px-3 py-2"><input name="status" value="DRAFT" required class="block w-full border px-3 py-2"><button class="w-full bg-slate-900 px-3 py-2 font-semibold text-white">Simpan batch</button></form></section><section class="mt-8 overflow-hidden rounded-xl border bg-white"><div class="border-b px-6 py-5"><h3 class="font-bold">Batch import</h3><p class="text-sm text-slate-500">{{ $batches->count() }} batch staging.</p></div><div class="overflow-x-auto"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase"><tr><th class="px-6 py-3">Batch</th><th class="px-6 py-3">Sumber</th><th class="px-6 py-3">Rows</th><th class="px-6 py-3">Status</th></tr></thead><tbody class="divide-y">@forelse ($batches as $batch)<tr><td class="px-6 py-4">{{ $batch->nama_batch }}</td><td class="px-6 py-4">{{ $batch->sumber }}</td><td class="px-6 py-4">{{ $batch->rows_count }}</td><td class="px-6 py-4">{{ $batch->status }}</td></tr>@empty<tr><td colspan="4" class="px-6 py-10 text-center">Belum ada batch import.</td></tr>@endforelse</tbody></table></div></section>
<section class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5">
	<h3 class="font-bold text-amber-900">Review batch</h3>
	<p class="mt-1 text-sm text-amber-800">Buka detail baris untuk memeriksa status dan pesan validasi setiap data.</p>
	<div class="mt-4 flex flex-wrap gap-2">
		@forelse ($batches as $batch)
			<a href="{{ route('import.review', $batch) }}" class="inline-flex items-center rounded-lg border border-amber-300 bg-white px-3 py-2 text-sm font-semibold text-amber-900 transition hover:-translate-y-0.5 hover:bg-amber-100">
				Review {{ $batch->nama_batch }}
			</a>
		@empty
			<span class="text-sm text-amber-800">Belum ada batch yang dapat direview.</span>
		@endforelse
	</div>
</section>

<section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
	<div class="border-b border-slate-200 px-6 py-5">
		<h3 class="font-bold">Aksi batch import</h3>
		<p class="mt-1 text-sm text-slate-500">Kelola nama, sumber, status, atau hapus batch staging.</p>
	</div>
	<div class="overflow-x-auto">
		<table class="min-w-full text-left text-sm">
			<thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
				<tr><th class="px-6 py-3">Batch</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Aksi</th></tr>
			</thead>
			<tbody class="divide-y divide-slate-100">
				@forelse ($batches as $batch)
					<tr>
						<td class="px-6 py-4 font-medium">{{ $batch->nama_batch }}</td>
						<td class="px-6 py-4">{{ $batch->status }}</td>
						<td class="whitespace-nowrap px-6 py-4 text-right">
							<div class="flex justify-end gap-2">
								<a href="{{ route('import.review', $batch) }}" class="detail-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Review batch" aria-label="Review batch"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 17.99 18.75 12 18.75 2.25 12 2.25 12Zm9.75 3.375A3.375 3.375 0 1 0 12 8.625a3.375 3.375 0 0 0 0 6.75Z"/></svg></a>
								<details class="relative text-left">
									<summary class="edit-toggle inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg list-none" title="Edit batch" aria-label="Edit batch"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg></summary>
									<form action="{{ route('import.batch.update', $batch) }}" method="POST" class="mt-2 w-72 max-w-[calc(100vw-2rem)] space-y-3 rounded-xl border border-slate-200 bg-white p-4 text-left shadow-xl">
										@csrf @method('PUT')
										<label class="block text-xs font-semibold text-slate-600">Nama batch<input name="nama_batch" value="{{ $batch->nama_batch }}" required class="mt-1 block w-full px-2 py-1.5 text-sm"></label>
										<label class="block text-xs font-semibold text-slate-600">Sumber<input name="sumber" value="{{ $batch->sumber }}" required class="mt-1 block w-full px-2 py-1.5 text-sm"></label>
										<label class="block text-xs font-semibold text-slate-600">Tanggal import<input type="datetime-local" name="tanggal_import" value="{{ optional($batch->tanggal_import)->format('Y-m-d\\TH:i') }}" required class="mt-1 block w-full px-2 py-1.5 text-sm"></label>
										<label class="block text-xs font-semibold text-slate-600">Status<input name="status" value="{{ $batch->status }}" required class="mt-1 block w-full px-2 py-1.5 text-sm"></label>
										<button type="submit" class="w-full bg-slate-900 px-3 py-2 text-xs font-semibold text-white">Simpan perubahan</button>
									</form>
								</details>
								<form action="{{ route('import.batch.destroy', $batch) }}" method="POST" onsubmit="return confirm('Hapus batch import ini beserta seluruh baris staging?')">@csrf @method('DELETE')<button type="submit" class="delete-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Hapus batch" aria-label="Hapus batch"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/><path d="M9 7V4h6v3"/><path d="M10 11v6M14 11v6"/></svg></button></form>
							</div>
						</td>
					</tr>
				@empty
					<tr><td colspan="3" class="px-6 py-10 text-center text-slate-500">Belum ada batch import.</td></tr>
				@endforelse
			</tbody>
		</table>
	</div>
</section>
@endsection
