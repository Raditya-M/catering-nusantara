<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuPageController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::latest();

        // Filter berdasarkan query parameter 'paket' jika ada
        if ($request->filled('paket')) {
            $query->where('paket', $request->paket);
        }

        // withQueryString() menjaga parameter filter tetap terbawa saat klik halaman pagination
        $menus = $query->paginate(12)->withQueryString();

        return view('menu.index', compact('menus'));
    }

    public function show(Menu $menu)
    {
        return view('menu.detail', compact('menu'));
    }
}