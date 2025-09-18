<?php

use App\Http\Controllers\Api\Client\Address\AddressController;
use App\Http\Controllers\Api\Client\Ads\AdsController;
use App\Http\Controllers\Api\Client\Auth\ChangePasswordController;
use App\Http\Controllers\Api\Client\Auth\CheckOtpController;
use App\Http\Controllers\Api\Client\Auth\DeleteAccountController;
use App\Http\Controllers\Api\Client\Auth\ForgetPasswordController;
use App\Http\Controllers\Api\Client\Auth\LoginController;
use App\Http\Controllers\Api\Client\Auth\LogoutController;
use App\Http\Controllers\Api\Client\Auth\RegisterController;
use App\Http\Controllers\Api\Client\Auth\ResendOtpController;
use App\Http\Controllers\Api\Client\Auth\ResetPasswordController;
use App\Http\Controllers\Api\Client\Category\CategoryController;
use App\Http\Controllers\Api\Client\ContactInfo\ContactInfoController;
use App\Http\Controllers\Api\Client\Coupon\CouponController;
use App\Http\Controllers\Api\Client\Favorite\FavoriteController;
use App\Http\Controllers\Api\Client\Favorite\ToggleFavoriteController;
use App\Http\Controllers\Api\Client\Governorate\GovernorateController;
use App\Http\Controllers\Api\Client\Order\OrderController;
use App\Http\Controllers\Api\Client\Product\LastProductController;
use App\Http\Controllers\Api\Client\Product\LastProductWithOfferController;
use App\Http\Controllers\Api\Client\Product\MostByControllyer;
use App\Http\Controllers\Api\Client\Product\ProductController;
use App\Http\Controllers\Api\Client\Product\ShowProductController;
use App\Http\Controllers\Api\Client\Product\TopSellingProductsController;
use App\Http\Controllers\Api\Client\Profile\ProfileController;
use App\Http\Controllers\Api\Client\Search\DeleteSearchHistoryController;
use App\Http\Controllers\Api\Client\Search\SearchHistoryController;
use App\Http\Controllers\Api\Client\SocialMedia\SocialMediaLinkController;
use App\Http\Controllers\Api\Client\TermsAndCondition\TermsAndConditionController;
use App\Http\Middleware\VerifyClientStatus;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->middleware(VerifyClientStatus::class)->group(function() {
    //   auth
    Route::prefix('auth')->group( function() {
        Route::post('login', LoginController::class);
        Route::post('register', RegisterController::class);

        //  otp
        Route::post('otp-check', CheckOtpController::class);
        Route::post('otp-resend', ResendOtpController::class);

        //  Password
        Route::post('forget-password', ForgetPasswordController::class);
        Route::post('reset-password', ResetPasswordController::class);

        Route::middleware('auth:sanctum')->group(function() {
            Route::post('logout', LogoutController::class);
            Route::delete('delete-account',DeleteAccountController::class);
            //  password
            Route::post('change-password', ChangePasswordController::class);
        });
    });

    Route::middleware('auth:sanctum')->group(function() {

        // Profile
        Route::prefix('profile')->group(function() {
            Route::get('', [ProfileController::class, 'get']);
            Route::post('', [ProfileController::class, 'update']);
        });

        // Search
        Route::prefix('search')->group(function() {
            //  Search History
            Route::prefix('history')->group(function() {
                Route::get('', SearchHistoryController::class);
                Route::delete('{searchHistory}', DeleteSearchHistoryController::class);
            });
        });

        // Favorite
        Route::prefix('favorite')->group(function() {
            Route::get('', FavoriteController::class);
            Route::put('toggle/{product}', ToggleFavoriteController::class);
        });

        // Order
        Route::prefix('order')->group(function() {
            Route::get('', [OrderController::class, 'get']);
            Route::get('{order}', [OrderController::class, 'show']);
            Route::post('', [OrderController::class, 'create']);
        });

        //  Address
        Route::prefix('address')->group(function() {
            Route::get('', [AddressController::class, 'index']);
            Route::post('', [AddressController::class, 'create']);
            Route::put('{address}', [AddressController::class, 'update']);
            Route::delete('{address}', [AddressController::class, 'delete']);
        });

        // Coupon
        Route::prefix('coupon')->group(function() {
            Route::put('check', CouponController::class);
        });
    });

    //  Ads
    Route::prefix('ads')->group(function() {
        Route::get('', AdsController::class);
    });

    //  Category
    Route::prefix('category')->group(function() {
        Route::get('', CategoryController::class);
    });

    //  Product
    Route::prefix('product')->group(function() {
        Route::get('', [ProductController::class, 'index']);
        Route::get('search', [ProductController::class, 'search']);
        Route::get('is_offer', [ProductController::class, 'is_offer']);
    
        Route::get('last-product', LastProductController::class);
        Route::get('product-with-offer', LastProductWithOfferController::class);
        Route::get('top-selling-products',TopSellingProductsController::class);
        Route::get('{product}', ShowProductController::class);
      
    });
       

    //  Governorate
    Route::prefix('governorate')->group(function() {
        Route::get('', GovernorateController::class);
    });

    //  Social media
    Route::get('social-media-link', SocialMediaLinkController::class);

    //  Contact Info
    Route::get('contact-info', ContactInfoController::class);

    //  Terms and Condition
    Route::get('terms-and-condition', TermsAndConditionController::class);
    //  Most By
    
});
   