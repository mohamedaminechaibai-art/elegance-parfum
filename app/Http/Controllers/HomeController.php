<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Show the landing page with both versions of the perfume.
     */
    public function index(): View
    {
        $products = Product::query()
            ->orderByRaw("case when version = 'him' then 0 else 1 end")
            ->get();

        return view('home', [
            'products' => $products,
            'defaultTheme' => 'him',
            'wilayas' => config('wilayas'),
        ]);
    }
}
