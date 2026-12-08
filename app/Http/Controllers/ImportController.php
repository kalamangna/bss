<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImportBatchRequest;
use App\Http\Requests\StoreImportRowRequest;
use App\Http\Requests\StoreImportCsvRequest;
use App\Models\ImportBatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Services\ImportStagingService;
use App\Services\ImportMasterService;
use App\Http\Requests\StoreImportSpreadsheetRequest;
use App\Http\Requests\StoreGoogleSheetRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Http;
use App\Models\SystemNotification;
use App\Imports\SpreadsheetRowsImport;
use App\Services\ImportSourceService;

class ImportController extends Controller
{
    public function index(): View
    {
        return view('import.index', [
            'batches' => ImportBatch::query()
                ->withCount('rows')
                ->with('importer')
                ->latest('tanggal_import')
                ->get(),
        ]);
    }

    public function review(ImportBatch $batch, ImportStagingService $stagingService): View
    {
        $stagingService->reclassify($batch);
        $batch->load(['rows' => fn ($query) => $query->orderBy('row_number')]);

        return view('import.review', [
            'batch' => $batch,
            'summary' => $batch->rows->countBy('status'),
        ]);
    }

    public function commit(ImportBatch $batch, ImportMasterService $service): RedirectResponse
    {
        $result = $service->commit($batch);

        return to_route('import.review', $batch)->with(
            'success',
            "Import selesai: {$result['imported']} berhasil, {$result['failed']} gagal, {$result['skipped']} ditahan untuk review."
        );
    }

    public function updateRow(Request $request, \App\Models\ImportRow $row, ImportStagingService $stagingService): RedirectResponse
    {
        $data = $request->validate([
            'raw_data' => ['required', 'array'],
            'raw_data.*' => ['nullable', 'string', 'max:1000'],
        ]);

        $rawData = array_merge($row->raw_data ?? [], $data['raw_data']);
        $normalized = $stagingService->normalize($rawData);
        $classification = $stagingService->classify($normalized);
        $row->update([
            'raw_data' => $normalized,
            'status' => $classification['status'],
            'error_code' => $classification['error_code'],
            'error_field' => $classification['error_field'],
            'error_value' => $classification['error_value'],
            'error_message' => $classification['message'],
            'processed_at' => null,
        ]);

        return to_route('import.review', $row->import_batch_id)->with('success', "Data row {$row->row_number} berhasil diperbarui.");
    }

    public function storeBatch(StoreImportBatchRequest $request): RedirectResponse
    {
        ImportBatch::create($request->validated());

        return to_route('import.index')->with('success', 'Import batch berhasil dibuat sebagai staging.');
    }

    public function updateBatch(StoreImportBatchRequest $request, ImportBatch $batch): RedirectResponse
    {
        $batch->update($request->validated());

        return to_route('import.index')->with('success', 'Batch import berhasil diperbarui.');
    }

    public function destroyBatch(ImportBatch $batch): RedirectResponse
    {
        $batch->delete();

        return to_route('import.index')->with('success', 'Batch import berhasil dihapus.');
    }

    public function storeRow(StoreImportRowRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?: 'REVIEW';

        $batch = ImportBatch::query()->findOrFail($data['import_batch_id']);
        $batch->rows()->create($data);
        $batch->increment('total_rows');

        return to_route('import.index')->with('success', 'Import row berhasil disimpan di staging.');
    }

    public function storeCsv(StoreImportCsvRequest $request, ImportSourceService $sourceService): RedirectResponse
    {
        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'rb');
        $rows = $sourceService->fromCsvHandle($handle);
        if ($rows === []) {
            return back()->withErrors(['file' => 'CSV harus memiliki baris header.']);
        }
        $batch = app(ImportStagingService::class)->createBatch($request->validated('sumber'), $request->validated('nama_batch'), $request->validated('tanggal_import'), $rows);
        fclose($handle);
        SystemNotification::create(['title' => 'Import CSV baru', 'message' => "Batch {$batch->nama_batch} masuk staging dan menunggu review."]);

        return to_route('import.index')->with('success', "CSV berhasil masuk staging sebagai batch {$batch->nama_batch}.");
    }

    public function storeSpreadsheet(StoreImportSpreadsheetRequest $request, ImportSourceService $sourceService): RedirectResponse
    {
        $spreadsheetImport = new SpreadsheetRowsImport();
        Excel::import($spreadsheetImport, $request->file('file'));
        $mapped = $sourceService->fromRows((get_object_vars($spreadsheetImport)['rows'] ?? collect())->toArray());
        app(ImportStagingService::class)->createBatch('Excel', $request->validated('nama_batch'), $request->validated('tanggal_import'), $mapped);
        SystemNotification::create(['title' => 'Import Excel baru', 'message' => 'File Excel masuk staging dan menunggu review.']);

        return to_route('import.index')->with('success', 'Excel berhasil masuk staging.');
    }

    public function storeGoogleSheet(StoreGoogleSheetRequest $request, ImportSourceService $sourceService): RedirectResponse
    {
        $response = Http::timeout(20)->get($request->validated('url'));
        if ($response->failed()) {
            return back()->withErrors(['url' => 'Google Sheet tidak dapat diakses. Pastikan URL published sebagai CSV.']);
        }
        $handle = fopen('php://memory', 'r+');
        fwrite($handle, $response->body()); rewind($handle);
        $rows = $sourceService->fromCsvHandle($handle);
        fclose($handle);
        app(ImportStagingService::class)->createBatch('Google Sheets', $request->validated('nama_batch'), $request->validated('tanggal_import'), $rows);
        SystemNotification::create(['title' => 'Google Sheets baru', 'message' => 'Data Google Sheets masuk staging dan menunggu review.']);

        return to_route('import.index')->with('success', 'Google Sheets berhasil masuk staging.');
    }
}
