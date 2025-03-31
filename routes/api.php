<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\CartController;
use App\Http\Controllers\api\CheckoutController;
use App\Http\Controllers\api\HomeController;
use App\Http\Controllers\api\MasterController;
use App\Http\Controllers\api\OrderController;
use App\Http\Controllers\api\ProductController;
use App\Http\Controllers\api\UserAddressController;
use App\Http\Controllers\api\UserProfileController;
use App\Http\Controllers\api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('accountVerify/{token}',[AuthController::class,'accountVerify'])->name('accountVerify');
Route::middleware(['ApiLog','checkApiKey'])->group(function () {
    Route::middleware(['guest'])->group(function () {
        Route::controller(AuthController::class)->group(function(){
            Route::post('/login','login');
            Route::post('/register','register');
            Route::post('/send_otp','send_otp');
            Route::post('/verify_otp','verify_otp');
        });

        Route::get('/checkout/coupons',[CheckoutController::class,'get_coupons']);

        Route::controller(HomeController::class)->group(function(){
            Route::prefix('home')->group(function(){
                Route::get('/','index');
            });
            Route::get('/latest','get_latest_products');
            Route::get('/testimonials','testimonials');
        });

        Route::controller(MasterController::class)->group(function(){
            Route::prefix('master')->group(function(){
                Route::get('/category','category_list');
                Route::get('/brand_model/{id?}','brand_model_list');
                Route::get('/get_common','get_common');
                Route::get('/policy_details/{slug}','policy_details');
                Route::get('/state','state_list');
                Route::post('/pincode','pincode_details');
            });
        });

        Route::controller(ProductController::class)->group(function(){
            Route::prefix('product')->group(function(){
                Route::post('/','index');
                Route::post('/filter','list_filter');
                Route::post('/details','details');
            });
        });

        Route::controller(CartController::class)->group(function(){
            Route::prefix('cart')->group(function(){
                Route::post('/only','only_cart');
            });
        });
    });

    Route::middleware(['checkAuth'])->group(function () {

        Route::controller(CartController::class)->group(function(){
            Route::prefix('cart')->group(function(){
                Route::get('/','index');
                Route::post('/','store');
                Route::delete('/{sku_id?}','delete');
            });
        });

        Route::controller(WishlistController::class)->group(function(){
            Route::prefix('wishlist')->group(function(){
                Route::get('/','index');
                Route::post('/','store');
                Route::delete('/{sku_id?}','delete');
            });
        });

        Route::controller(CheckoutController::class)->group(function(){
            Route::prefix('checkout')->group(function(){
                Route::post('/','index');
                Route::post('/payment_init','payment_init');
                Route::post('/payment_verify','payment_verify');
            });
        });

        Route::controller(OrderController::class)->group(function(){
            Route::prefix('order')->group(function(){
                Route::post('/','index');
                Route::post('/details','details');
                Route::post('/review','save_review');
            });
        });

        Route::prefix('user')->group(function(){
            Route::controller(UserProfileController::class)->group(function(){
                Route::prefix('profile')->group(function(){
                    Route::get('/','index');
                    Route::post('/','store');
                    Route::post('/send_otp','send_otp');
                });
            });
            Route::controller(UserAddressController::class)->group(function(){
                Route::prefix('address')->group(function(){
                    Route::get('/{id?}','index');
                    Route::post('/','store');
                    Route::delete('/delete/{id}','delete');
                    Route::get('/set_default/{id}','set_default');
                });
            });
        });
    });
});


Route::fallback(function() {
    return response(array(
        'status' => false,
        'message' => 'Invalid request.',
    ),400);
});
