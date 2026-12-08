<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\View\View;

class PublicGaleriController extends Controller
{
    public function index(): View
    {
        return view('public.galeri', [
            'galeris' => Galeri::query()
                ->with('fotos')
                ->where('status', 'aktif')
                ->latest()
                ->paginate(12),
        ]);
    }
}
