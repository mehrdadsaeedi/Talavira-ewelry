<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index()
    {
        $products = Product::take(3)->get();

        $products->each(function ($product) {
            $product->short_description = Str::limit($product->description, 100);
        });

        return view('home', compact('products'));
    }
}
