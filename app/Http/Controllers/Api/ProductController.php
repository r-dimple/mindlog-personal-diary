<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
   public function index()
    {
        $products = Product::get();
        if($products){
            return ProductResource::collection($products);
        }
        else{
            return response()->json(['message'=>'no record available'],200);
        }
    }

    // POST /api/products
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required',
        ]);
        if($validator->fails()){
            return response()->json([
                'error'=>$validator->messages(),
                'message'=>'All fields are mandetory',
            ],422);
        }

        $product = Product::create([
             'title' => $request->title,
            'notes' => $request->notes,
            'date' => $request->date,
        ]);

        

        return response()->json([
            'message'=>'Product created Successfully !!',
            'date'=>new ProductResource($product)
        ],200);
    }

    // GET /api/products/{id}
    public function show(Product $product)
    {
        return new ProductResource($product);
    }

    // PUT /api/products/{id}
    public function update(Request $request, Product $product)
    {
         $validator = Validator::make($request->all(),[
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required',
        ]);
        if($validator->fails()){
            return response()->json([
                'error'=>$validator->messages(),
                'message'=>'All fields are mandetory',
            ],422);
        }

        $product->update([
             'title' => $request->title,
            'notes' => $request->notes,
            'date' => $request->date,
        ]);

        

        return response()->json([
            'message'=>'Product Updated Successfully !!',
            'date'=>new ProductResource($product)
        ],200);
    }

    // DELETE /api/products/{id}
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json([
            'message'=>'Deleted Successfully !!',
        ],200);
    }
}
