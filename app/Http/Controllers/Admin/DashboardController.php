<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProduk'  => Product::count(),
            'totalArtikel' => Article::count(),
            'totalGaleri'  => Gallery::count(),
            'totalProfil'  => CompanyProfile::count(),
            'totalStok'    => (int) Product::sum('stok'),
            'produkTerbaru' => Product::latest()->take(5)->get(),
            'artikelTerbaru' => Article::latest()->take(5)->get(),
        ]);
    }
}
