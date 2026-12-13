<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $hewans = Hewan::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama_hewan', 'like', "%{$q}%")
                      ->orWhere('jenis', 'like', "%{$q}%")
                      ->orWhere('ras_spesies', 'like', "%{$q}%");
                });
            })
            ->latest('id_hewan')
            ->get();

        $totalHewan = Hewan::count();
        $totalJenis = Hewan::distinct('jenis')->count('jenis');

        return view('welcome', compact('hewans', 'q', 'totalHewan', 'totalJenis'));
    }
}
