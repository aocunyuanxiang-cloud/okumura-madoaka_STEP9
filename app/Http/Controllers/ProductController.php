<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('index', compact('products'));
    }

    public function search(Request $request)
    {
        $query = Product::query();

        if($request->filled('product_name')){
            $query->where('product-name', 'like', '%' . $request->input('product_name') . '%');
        }

        if($request->filled('min_price')){
            $query->where('price', '>=', $request->input('min_price'));
        }

        if($request->filled('max_price')){
            $query->where('price', '<=', $request->input('max_price'));
        }

        $products = $query->get();
        return view('index', compact('products'));
    }
}
