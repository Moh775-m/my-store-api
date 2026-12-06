<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // جلب كل المنتجات
    public function index()
    {
        return Product::all();
    }

    // إضافة منتج جديد
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string',
        'price' => 'required|numeric',
        'description' => 'nullable|string',
        'category' => 'nullable|string',
        'stock' => 'nullable|numeric',
        'image' => 'nullable|string',
    ]);

    $product = Product::create($validated);
    return response()->json($product, 201);
}

    // جلب منتج واحد
    public function show(Product $product)
    {
        return $product;
    }

    // تعديل منتج
    public function update(Request $request, Product $product)
    {
        $product->update($request->all());
        return $product;
    }

    // حذف منتج
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
