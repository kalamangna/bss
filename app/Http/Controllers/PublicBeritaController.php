<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\View\View;

class PublicBeritaController extends Controller
{
    public function index(): View
    {
        return view('public.berita.index', [
            'beritas' => Berita::query()
                ->with('fotos')
                ->publiclyVisible()
                ->orderByDesc('tanggal_publish')
                ->latest()
                ->paginate(9),
        ]);
    }

    public function show(Berita $berita): View
    {
        abort_unless(
            Berita::query()->publiclyVisible()->whereKey($berita->id)->exists(),
            404,
        );

        return view('public.berita.show', [
            'berita' => $berita->load('fotos'),
            'beritaTerbaru' => Berita::query()
                ->with('fotos')
                ->publiclyVisible()
                ->where('id', '!=', $berita->id)
                ->orderByDesc('tanggal_publish')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
