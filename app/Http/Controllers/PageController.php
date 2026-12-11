<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;

class PageController extends Controller
{
    public function tentang()
    {
        return view('tentang', ['profile' => CompanyProfile::latest()->first()]);
    }

    public function kontak()
    {
        return view('kontak', ['profile' => CompanyProfile::latest()->first()]);
    }

    public function berita()
    {
        return view('berita.index', ['articles' => Article::latest()->paginate(6)]);
    }

    public function beritaShow(Article $article)
    {
        return view('berita.show', compact('article'));
    }

    public function galeri()
    {
        return view('galeri', ['galleries' => Gallery::latest()->get()]);
    }
}
