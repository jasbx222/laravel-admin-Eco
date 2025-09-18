<?php

namespace App\Http\Service\Admin\product;

use App\Helpers\ImageUploader;
use App\Http\Resources\Product\ProductResource;
use Illuminate\Http\UploadedFile;
use App\Models\Product;


class ProductService 
{


    // عرض كل المنتجات مع pagination
    public function index()
    {
        $products = Product::with('category')->paginate(15);
     return response()->json([
            'products' => ProductResource::collection($products),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }

    //  عرض منتج واحد
    public function show($product)
    {
        return new ProductResource($product);
    }


public function store(array $data)
{
    // إنشاء uploader
    $uploader = new ImageUploader();

    // رفع الصورة أو الاحتفاظ بالمسار إذا موجود
    $data['image'] = $uploader->upload($data['image']);

    // إنشاء المنتج
    $product = Product::create($data);

    // تجهيز رابط كامل للصورة قبل الإرجاع (اختياري)
    $product->image = $uploader->getUrl($product->image);

    return response()->json($product, 201);
}


      // تحديث إعلان موجود
public function update(array $data,  $product)
{
    $uploader = new ImageUploader();

    // إذا اكو صورة جديدة نرفعها، إذا لا نحتفظ بالقديمة
    if (isset($data['image']) && $data['image']) {
        $data['image'] = $uploader->upload($data['image']);
    } else {
        unset($data['image']); // لا تحدث حقل الصورة
    }
    $product->update($data);
    return response()->json([
        'message' => 'product updated successfully',
    ], 200);
}






    //  حذف منتج
    public function destroy( $product)
    {
        $product->delete();
        return response()->json(['message' => 'تم حذف المنتج بنجاح']);
    }
}
