<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\CompanyProfile;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProduk = Project::where('kategori', 'pokemon')->count();

        $totalArtikel = Article::count();

        $totalGaleri = Gallery::count();

        $totalProfil = CompanyProfile::count();

        $totalAdmin = User::whereRaw('LOWER(role) = ?', ['admin'])->count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalArtikel',
            'totalGaleri',
            'totalProfil',
            'totalAdmin'
        ));
    }
}