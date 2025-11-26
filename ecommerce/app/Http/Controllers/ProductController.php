<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\CreateProductsRequest;
use App\Http\Requests\UpdateProductsRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return Product::paginate();
    }

    public function store(CreateProductsRequest $request)
    {
       $product = $request->user()->products()->create($request->validated());

       return $product;
    }

    public function update(UpdateProductsRequest $request, Product $product)
    {
       if ($product->user_id !== $request->user()->id) {
           return response()->json(['message' => 'Unauthorized'], 403);
       }
       $product->fill($request->only(['name', 'description', 'price']));
       $product->save();
       return $product;
    }
}
