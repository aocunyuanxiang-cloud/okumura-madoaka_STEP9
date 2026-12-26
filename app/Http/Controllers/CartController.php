<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\SaleRequest;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Request $request, $id)
    {
        
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return redirect()->back()->with('error', '申し訳ありません。この商品は現在在庫切れです。');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

        if ($cart[$id]['quantity'] >= $product->stock) {
            return redirect()->back()
                ->with('error', '在庫数が不足しています。購入可能な数量は' . $product->stock . '個です。');
                }
        $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'product_name' => $product->product_name,
                'description' => $product->description,
                'img_path' => $product->img_path,
                'price' => $product->price,
                'stock' => $product->stock,
                'company_name' => $product->company?->company_name,
                'quantity' => 1,
            ];
        }
            
        session()->put('cart', $cart);

        return redirect()->route('sales')
        ->with('success', 'カートに商品を追加しました。');
    }

    public function index()
        {
            $cart = session()->get('cart', []);

            return view('sale', compact('cart'));
    }

    public function sales(SaleRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($request->quantity > $product->stock) {
            return redirect()->back()
                ->with('error', '在庫数が足りません。');
        }

        DB::transaction(function () use ($request, $product) {

                        
            Sale::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);

            $product->decrement('stock', $request->quantity);
        });

        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);
        
        return redirect()->route('index')
            ->with('success', '購入が完了しました。');
    }
}