<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('product')->get();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::all();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $product = Product::find($request->product_id);

        $total = $product->harga * $request->jumlah;

        Sale::create([
            'product_id' => $request->product_id,
            'nama_pembeli' => $request->nama_pembeli,
            'jumlah' => $request->jumlah,
            'total_harga' => $total,
        ]);

        $product->stok -= $request->jumlah;
        $product->save();

        return redirect()->route('sales.index');
    }
}