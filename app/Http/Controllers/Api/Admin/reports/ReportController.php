<?php

namespace App\Http\Controllers\Api\Admin\reports;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\coupons\CouponsResource;
use App\Models\Client;
use App\Models\Product;
use App\Models\Coupon;

class ReportController extends Controller
{
    /**
     * تقرير المنتجات النافذة (كمية صفر أو أقل)
     */
    public function products()
    {
        $products = Product::with('category')
            ->withCount('orders')
            ->where('quantity', '<=', 0) 
            ->latest()
            ->paginate(20);

        return response()->json([
            'products' => $products,
        ]);
    }

    /**
     * تقرير العملاء الأكثر شراء
     */
    public function customers()
    {
        $customers = Client::withCount('orders')
            ->orderByDesc('orders_count') 
            ->paginate(20);
        return response()->json($customers);
    }

    /**
     * تقرير الكوبونات المنتهية الصلاحية
     */
    public function coupons()
    {
        $coupons = Coupon::whereDate('expires_at', '<', now()) // شرط انتهاء الصلاحية
            ->latest()
            ->paginate(20);

        return CouponsResource::collection($coupons);
    }
}
