<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::with('category')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('name', 'like', '%' . $q . '%');
            })
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('store.index', compact('products', 'q'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('store.show', compact('product'));
    }
}
