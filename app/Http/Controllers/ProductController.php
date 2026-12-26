<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Requests\PurchaseRequest;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $user_id = auth()->id();

        $products = (new Product())->getOtherProducts($user_id);

        return view('index', compact('products'));
    }

    public function search(Request $request)
    {
        $user_id = auth()->id();

        $query = Product::with('company')
            ->where('user_id', '!=', $user_id);

        if ($request->filled('product_name')) {
            $query->where('product_name', 'like', '%' . $request->input('product_name') . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        $products = $query->get();

        if ($request->expectsJson()) {
            $results = $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'product_name' => $product->product_name,
                    'description' => $product->description,
                    'img_url' => asset('storage/' . $product->img_path),
                    'price' => $product->price,
                    'detail_url' => route('detail', $product->id),
                ];
            });

            return response()->json($results);
        }

        return view('index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with('company')->findOrFail($id);

        return view('detail', compact('product'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(ProductRequest $request)
    {
        $imgPath = $request->file('img_path')->store('products', 'public');

        Product::create([
            'user_id' => auth()->id(),
            'company_id' => auth()->user()->company_id,
            'product_name' => $request->product_name,
            'price' => $request->price,
            'description' => $request->description,
            'stock' => $request->stock,
            'img_path' => $imgPath,
        ]);

        return redirect()
            ->route('mypage')
            ->with('success', '商品を登録しました。');
    }

    public function mypage()
    {
        $user = auth()->user();
    
        $products = Product::where('user_id', $user->id)
            ->orderBy('id', 'asc')
            ->get();

        $sales = Sale::with('product')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get();
    
        return view('mypage', compact('user', 'products', 'sales'));
    }

    public function mypageDetail($id)
    {
        $product = Product::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('mypage_detail', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::where('user_id', auth()->id())
            ->findOrFail($id);
        
        return view('product_edit', compact('product'));
    }

    public function update(ProductUpdateRequest $request, $id)
    {
        $product = Product::where('user_id', auth()->id())
            ->findOrFail($id);

        $product->product_name = $request->product_name;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->stock = $request->stock;

        if ($request->hasFile('img_path')) {
            if ($product->img_path) {
                Storage::disk('public')->delete($product->img_path);
            }

            $imgPath = $request->file('img_path')
                ->store('products', 'public');

            $product->img_path = $imgPath;
        }

        $product->save();

        return redirect()
            ->route('mypage.detail', $product->id)
            ->with('success', '商品を更新しました。');
    }

    public function destroy($id)
    {
        $product = Product::where('user_id', auth()->id())
            ->findOrFail($id);

        if($product->img_path){
            Storage::disk('public')->delete($product->img_path);
        }

        $product->delete();

        return redirect()
            ->route('mypage')
            ->with('success', '商品を削除しました。');
    }

    public function purchase(PurchaseRequest $request)
    {
        return DB::transaction(function () use ($request) {
    
            $product = Product::where('id', $request->product_id)
                ->lockForUpdate()
                ->firstOrFail();
    
            if ($product->stock < $request->quantity) {
                return response()->json([
                    'message' => '在庫が不足しています。'
                ], 400);
            }
    
            Sale::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);
    
            $product->decrement('stock', $request->quantity);
    
            return response()->json([
                'message' => '購入が完了しました'
            ], 201);
        });
    }
}
