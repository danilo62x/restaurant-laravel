<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function kitchen(): View
    {
        return view('pages.app.kitchen', ['pageTitle' => 'Pedidos']);
    }

    public function manageMenu(): View
    {
        return view('pages.app.manage-menu', ['pageTitle' => 'Cardápio']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
