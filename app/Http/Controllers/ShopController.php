<?php

namespace App\Http\Controllers;

use App\Support\RtData;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function menu(): View
    {
        return view('pages.menu', ['pageTitle' => 'Cardápio']);
    }

    public function item(string $slug): View
    {
        $item = RtData::getItem($slug);

        return view('pages.item', [
            'pageTitle' => $item['slug'] ?? 'Cardápio',
            'slug' => $slug,
            'item' => $item,
        ]);
    }

    public function cart(): View
    {
        return view('pages.cart', ['pageTitle' => 'Carrinho']);
    }

    public function checkout(): View
    {
        return view('pages.checkout', ['pageTitle' => 'Finalizar pedido']);
    }

    public function track(string $code): View
    {
        return view('pages.track', [
            'pageTitle' => 'Acompanhar pedido',
            'code' => $code,
        ]);
    }
}
