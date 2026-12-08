<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\View\View;

class PublicPengumumanController extends Controller
{
    public function show(Pengumuman $pengumuman): View
    {
        abort_unless(
            Pengumuman::query()->publiclyVisible()->whereKey($pengumuman->id)->exists(),
            404,
        );

        return view('public.pengumuman.show', [
            'pengumuman' => $pengumuman,
            'pengumumanTerbaru' => Pengumuman::query()
                ->publiclyVisible()
                ->whereKeyNot($pengumuman->id)
                ->orderByDesc('tanggal_publish')
                ->latest()
                ->limit(3)
                ->get(),
        ]);
    }
}