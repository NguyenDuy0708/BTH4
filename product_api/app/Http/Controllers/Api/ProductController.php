<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; 
use App\Models\Product; 
use Illuminate\Http\Request; 

class ProductController extends Controller
{
    
    public function index()
    {
        return Product::all();
    }


    public function store(Request $request)
    {
        $request->validate([ 
            'name' => 'required|string|unique:products,name',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
        ]); 
 
        $product = Product::create($request->all()); 
        return response()->json($product, 201); // 201 Created 
    }

    public function show(Product $product)
    {
        return $product;
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([ 
            'name' => 'string|max:255|unique:products,name,'.$product->id,
            'description' => 'nullable|string|max:500',
            'price' => 'numeric|min:0',
        ]); 
 
        $product->update($request->all()); 
        return response()->json($product, 200); // 200 OK
    } 
    
    public function destroy(Product $product)
    {
        $product->delete(); 
        return response()->json(null, 204); // 204 No Content 
    }
}
