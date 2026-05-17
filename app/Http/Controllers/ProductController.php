<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $gambar = null;

        if($request->hasFile('gambar')){
            $gambar = $request->file('gambar')->store('products','public');
        }

        Product::create([
            'nama_hp' => $request->nama_hp,
            'merk' => $request->merk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $gambar = $product->gambar;

        if($request->hasFile('gambar')){
            $gambar = $request->file('gambar')->store('products','public');
        }

        $product->update([
            'nama_hp' => $request->nama_hp,
            'merk' => $request->merk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}