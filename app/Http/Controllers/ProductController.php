<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private $file = 'products.json';

    public function index()
    {
        return view('products');
    }

    public function getProducts()
    {
        $products = $this->readProducts();
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $products = $this->readProducts();

        $products[] = [
            'id' => time(),
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'datetime' => now()->format('Y-m-d H:i:s'),
            'total_value' => $request->quantity * $request->price,
        ];

        Storage::disk('local')->put($this->file, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully'
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required|string',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $products = $this->readProducts();

        foreach ($products as &$product) {
            if ($product['id'] == $id) {
                $product['product_name'] = $request->product_name;
                $product['quantity'] = $request->quantity;
                $product['price'] = $request->price;
                $product['total_value'] = $request->quantity * $request->price;
            }
        }

        Storage::disk('local')->put($this->file, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully'
        ]);
    }

    private function readProducts()
    {
        if (!Storage::disk('local')->exists($this->file)) {
            Storage::disk('local')->put($this->file, json_encode([]));
        }

        return json_decode(Storage::disk('local')->get($this->file), true);
    }
}