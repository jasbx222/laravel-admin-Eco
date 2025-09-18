<?php

namespace App\Http\Service\Admin\orders;

use App\Http\Resources\Admin\orders\OrderResource;
use App\Models\Order;

class OrderService
{
    /**
     * عرض كل الطلبات مع العلاقات
     */
    public function index()
    {
        $orders = Order::with(['client', 'address.governorate', 'coupon', 'products'])
            ->paginate(15);

        return response()->json([
            'orders' => OrderResource::collection($orders),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page'    => $orders->lastPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
            ]
        ]);
    }

    /**
     * عرض تفاصيل طلب واحد
     */
    public function show( $order)
    {
        $order->load(['client', 'address.governorate', 'products']);

        return new OrderResource($order);
    }

    /**
     * تحديث حالة الطلب
     */
    public function updateStatus($request,$order)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,completed,returned,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return response()->json([
            'message' => 'تم تعديل حالة الطلب بنجاح',
            'order'   => new OrderResource($order->fresh(['client', 'address.governorate', 'products'])),
        ]);
    }
}
