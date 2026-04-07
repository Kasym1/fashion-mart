<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['client', 'category', 'tags'])->get();
        return view('product.index', compact('products'));
    }

    public function create()
    {
        $clients = Client::all();
        $categories = Category::all();
        $tags = Tag::all();
        return view('product.create', compact('clients', 'categories', 'tags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'price' => 'required|integer',
            'client_id' => 'required|exists:clients,id',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'array'
        ]);

        $tags = $data['tags'] ?? [];
        unset($data['tags']);

        $product = Product::create($data);
        $product->tags()->attach($tags);

        return redirect()->route('product.index')->with('success', 'Продукт создан');
    }

    public function edit(Product $product)
    {
        $clients = Client::all();
        $categories = Category::all();
        $tags = Tag::all();

        return view('product.edit', compact('product', 'clients', 'categories', 'tags'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'price' => 'required|integer',
            'client_id' => 'required|exists:clients,id',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'array'
        ]);

        $tags = $data['tags'] ?? [];
        unset($data['tags']); // @review: Нет же смысла в unset()

        $product->update($data);
        $product->tags()->sync($tags);

        return redirect()->route('product.index')->with('success', 'Продукт обновлен');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Продукт удален');
    }
}
