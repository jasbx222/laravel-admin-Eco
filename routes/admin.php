<?php

use App\Http\Controllers\Api\Admin\Ads\AdsController;
use App\Http\Controllers\Api\Admin\Auth\AuthController;
use App\Http\Controllers\Api\Admin\categories\CategoriesController;
use App\Http\Controllers\Api\Admin\clients\ClientController;
use App\Http\Controllers\Api\Admin\contactInfo\ContactInfoController;
use App\Http\Controllers\Api\Admin\coupon\CouponController;
use App\Http\Controllers\Api\Admin\governorate\GovernorateController;
use App\Http\Controllers\Api\Admin\home\HomeController;
use App\Http\Controllers\Api\Admin\invoice\InvoiceController;
use App\Http\Controllers\Api\Admin\orders\OrdersController;
use App\Http\Controllers\Api\Admin\product\ProductController as ProductProductController;
use App\Http\Controllers\Api\Admin\product\TopSellingProductsController;
use App\Http\Controllers\Api\Admin\reports\ReportController;
use App\Http\Controllers\Api\Admin\social_media\SocialMediaLinkController;
use App\Http\Controllers\Api\Admin\termsAndCondition\TermsAndConditionController;


use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);




Route::middleware('auth:sanctum')->group(function () {

   


    // orders routes
    Route::apiResource('orders', OrdersController::class);
    Route::get('profile', [AuthController::class,'profile']);
    Route::post('update-profile', [AuthController::class,'update']);
    Route::post('logout', [AuthController::class,'logout']);
    
    Route::post('orders/{order}/status', [OrdersController::class, 'updateStatus']);
 // home page 

Route::get('get_status_sum', [HomeController::class, 'getOrdersCountByStatus']);
Route::get('top_clients', [HomeController::class, 'topClients']);
Route::get('dashboard-counts', [HomeController::class, 'CardsHomeCounts']);



    // clients routes 

    Route::apiResource('clients', ClientController::class);
    Route::post('clients/{client}/block', [ClientController::class, 'block_client']);
    Route::get('client/{client}/orders', [ClientController::class, 'getAllOrders']);

    // ads routes 

    Route::apiResource('ads', AdsController::class)->names([
        'index' => 'ads.index',
        'show' => 'ads.show',
        'store' => 'ads.store',
        'update' => 'ads.update',
        'destroy' => 'ads.destroy',
    ]);


    // categores routes 

    Route::apiResource('categories', CategoriesController::class)->names([
        'index' => 'categories.index',
        'show' => 'category.show',
        'store' => 'categories.store',
        'update' => 'category.update',
        'destroy' => 'category.destroy',
    ]);



    //coupons routes 


    Route::apiResource('coupons', CouponController::class)->names([
        'index' => 'coupons.index',
        'show' => 'coupons.show',
        'store' => 'coupons.store',
        'destroy' => 'coupons.destroy',
    ]);

    Route::post('coupons/{coupon}/edit', [CouponController::class, 'update']);


    // products routes 


    Route::apiResource('products', ProductProductController::class)->names([
        'index' => 'products.index',
        'show' => 'product.show',
        'store' => 'products.store',
        'update' => 'product.update',
        'destroy' => 'product.destroy',
    ]);
    Route::get('top-selling-products',TopSellingProductsController::class);
    // governorates routes 

    Route::get('/governorates', [GovernorateController::class, 'index']);
    Route::put('/governorates/{governorate}', [GovernorateController::class, 'update']);



    // social media route 


    Route::apiResource('socialMediaLinks', SocialMediaLinkController::class)->names([
        'index' => 'socialMediaLinks.index',
        'show' => 'socialMediaLinks.show',
        'store' => 'socialMediaLinks.store',
        'update' => 'socialMediaLinks.update',
        'destroy' => 'socialMediaLinks.destroy',
    ]);
    // TermsAndCondition route 


    Route::get('/terms-and-conditions', [TermsAndConditionController::class, 'index']);
    Route::put('/terms-and-conditions/{term}', [TermsAndConditionController::class, 'update']);


    //ContactInfo routes 


   
    Route::get('/contact-info', [ContactInfoController::class, 'index']);
    Route::put('/contact-info/{contact}', [ContactInfoController::class, 'update']);


    //reports


    Route::get('/reports_products',[ReportController::class,'products']);
    Route::get('/reports_coupons',[ReportController::class,'coupons']);
    Route::get('/reports_customers',[ReportController::class,'customers']);



    // invoice 


    Route::get('/invoice',[InvoiceController::class,'index']);
    Route::post('select/invoice',[InvoiceController::class,'deleteSelectedOrders']);
});
