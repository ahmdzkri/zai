<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class FrontendController extends Controller
{
    public function home()
    {
        $menusPaket = Menu::where('jenis_menu', 'Paket')->get();
        $menusSatuan = Menu::where('jenis_menu', 'Satuan')->get();

        return view('home', compact('menusPaket', 'menusSatuan'));
    }

    public function menu()
    {
        $menus = Menu::all();
        return view('menu', compact('menus'));
    }

    public function kontak()
    {
        return view('kontak');
    }
}
