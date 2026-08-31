<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuPageController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::query()
            ->when($request->filled('paket'), function ($query) use ($request) {
                $query->where('paket', $request->paket);
            })
            ->latest()
            ->paginate(12);

        return view('menu.index', compact('menus'));
    }

    public function show(Menu $menu)
    {
        return view('menu.detail', compact('menu'));
    }
}