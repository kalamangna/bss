<?php
namespace App\Http\Controllers;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class SettingsController extends Controller {
    public function index(): View { return view('settings.index', ['settings' => Setting::query()->orderBy('key')->get()]); }
    public function update(Request $request): RedirectResponse { $data = $request->validate(['site_name' => ['required','string','max:255'], 'default_import_source' => ['required','string','max:255']]); foreach ($data as $key => $value) Setting::updateOrCreate(['key' => $key], ['value' => $value]); return to_route('settings.index')->with('success', 'Pengaturan berhasil disimpan.'); }
}