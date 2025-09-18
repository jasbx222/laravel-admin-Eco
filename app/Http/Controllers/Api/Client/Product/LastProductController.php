<?php

namespace App\Http\Controllers\Api\Client\Product;

use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class LastProductController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
    

$products = Product::where('quantity', '>', 0) 
    ->latest()
    ->limit(20)
    ->get();

return ProductResource::collection($products);

    }
}
