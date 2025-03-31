<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\BrandModelController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\CompanyDetailsController;
use App\Http\Controllers\CompanyPolicyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeSliderController;
use App\Http\Controllers\MasterAttributeController;
use App\Http\Controllers\MasterAttributeValueController;
use App\Http\Controllers\ProductAttributeController;
use App\Http\Controllers\ProductBrandModelController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductMediaController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\DiscountCouponController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductUploadController;
use App\Http\Controllers\ShippingChargeController;
use App\Http\Controllers\ProductUploadLogController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShippingDetailsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get("login", [AuthController::class, 'showLogin'])->name('login');
    Route::post("login", [AuthController::class, 'submitLogin'])->name('login.perform');
});

Route::middleware(['auth','checkWebAuth'])->group(function () {
    Route::get("change-password", [AuthController::class, 'showChangePassword'])->name('changePassword');
    Route::post("change-password", [AuthController::class, 'submitChangePassword'])->name('changePassword.perform');

    Route::get('dashboard',[DashboardController::class,'index'] )->name('dashboard');
    Route::redirect('/','dashboard');
    Route::get('logout',[AuthController::class,'logout'])->name('logout');

    Route::controller(HomeSliderController::class)->group(function () {
        Route::prefix('home-slider')->group(function () {
            Route::get('/', 'index')->name('home_slider.index');
            Route::post('/table', 'getDatatable')->name('home_slider.datatable');
            Route::get('/form/{id?}', 'form')->name('home_slider.form');
            Route::get('/status/{id}', 'activated')->name('home_slider.status');
            Route::get('/delete/{id}', 'delete')->name('home_slider.delete');
            Route::post('/save', 'submit_form')->name('home_slider.save');
        });
    });

    Route::controller(CompanyPolicyController::class)->group(function () {
        Route::prefix('company-policy')->group(function () {
            Route::get('/', 'index')->name('company_policy.index');
            Route::post('/table', 'getDatatable')->name('company_policy.datatable');
            Route::get('/form/{id?}', 'form')->name('company_policy.form');
            Route::get('/status/{id}', 'activated')->name('company_policy.status');
            Route::get('/delete/{id}', 'delete')->name('company_policy.delete');
            Route::post('/save', 'submit_form')->name('company_policy.save');
        });
    });

    Route::controller(CompanyDetailsController::class)->group(function () {
        Route::prefix('company-details')->group(function () {
            Route::get('/', 'index')->name('company_details.index');
            Route::post('/save', 'submit_form')->name('company_details.save');
        });
    });

    Route::controller(ShippingDetailsController::class)->group(function () {
        Route::prefix('shipping-details')->group(function () {
            Route::get('/', 'index')->name('shipping_details.index');
            Route::post('/save', 'submit_form')->name('shipping_details.save');
        });
    });

    Route::controller(CategoryController::class)->group(function () {
        Route::prefix('category')->group(function () {
            Route::get('/', 'index')->name('category.index');
            Route::post('/table', 'getDatatable')->name('category.datatable');
            Route::get('/form/{id?}', 'form')->name('category.form');
            Route::get('/status/{id}', 'activated')->name('category.status');
            Route::get('/home_display/{id}', 'home_display')->name('category.homeDisplay');
            Route::get('/delete/{id}', 'delete')->name('category.delete');
            Route::post('/save', 'submit_form')->name('category.save');
        });
    });

    Route::controller(SubCategoryController::class)->group(function () {
        Route::prefix('category/{id}')->group(function () {
            Route::get('/', 'index')->name('subCategory.index');
            Route::post('/table/{sub_id?}', 'getDatatable')->name('subCategory.datatable');
            Route::get('/form/{sub_id?}', 'form')->name('subCategory.form');
            Route::get('/status/{sub_id}', 'activated')->name('subCategory.status');
            Route::get('/delete/{sub_id}', 'delete')->name('subCategory.delete');
            Route::post('/save', 'submit_form')->name('subCategory.save');
        });
    });

    Route::controller(BrandController::class)->group(function () {
        Route::prefix('brand')->group(function () {
            Route::get('/', 'index')->name('brand.index');
            Route::post('/table', 'getDatatable')->name('brand.datatable');
            Route::get('/form/{id?}', 'form')->name('brand.form');
            Route::get('/status/{id}', 'activated')->name('brand.status');
            Route::get('/delete/{id}', 'delete')->name('brand.delete');
            Route::post('/save', 'submit_form')->name('brand.save');
        });
    });

    Route::controller(BrandModelController::class)->group(function () {
        Route::prefix('brand/{id}')->group(function () {
            Route::post('/table/{sub_id?}', 'getDatatable')->name('model.datatable');
            Route::get('/form/{sub_id?}', 'form')->name('model.form');
            Route::get('/status/{sub_id}', 'activated')->name('model.status');
            Route::get('/delete/{sub_id}', 'delete')->name('model.delete');
            Route::post('/save', 'submit_form')->name('model.save');
            Route::get('/', 'index')->name('model.index');
        });
    });

    Route::controller(MasterAttributeController::class)->group(function () {
        Route::prefix('attributes')->group(function () {
            Route::post('/table/{id?}', 'getDatatable')->name('attribute.datatable');
            Route::get('/form/{id?}', 'form')->name('attribute.form');
            Route::get('/status/{id}', 'activated')->name('attribute.status');
            Route::get('/delete/{id}', 'delete')->name('attribute.delete');
            Route::post('/save', 'submit_form')->name('attribute.save');
            Route::get('/', 'index')->name('attribute.index');
        });
    });

    Route::controller(MasterAttributeValueController::class)->group(function () {
        Route::prefix('attributes/{id}')->group(function () {
            Route::get('/', 'index')->name('attributeValue.index');
            Route::post('/table/{sub_id?}', 'getDatatable')->name('attributeValue.datatable');
            Route::get('/form/{sub_id?}', 'form')->name('attributeValue.form');
            Route::get('/status/{sub_id}', 'activated')->name('attributeValue.status');
            Route::get('/delete/{sub_id}', 'delete')->name('attributeValue.delete');
            Route::post('/save', 'submit_form')->name('attributeValue.save');
        });
    });

    Route::controller(TestimonialController::class)->group(function () {
        Route::prefix('testimonial')->group(function () {
            Route::get('/', 'index')->name('testimonial.index');
            Route::post('/table', 'getDatatable')->name('testimonial.datatable');
            Route::get('/form/{id?}', 'form')->name('testimonial.form');
            Route::get('/status/{id}', 'activated')->name('testimonial.status');
            Route::get('/delete/{id}', 'delete')->name('testimonial.delete');
            Route::post('/save', 'submit_form')->name('testimonial.save');
        });
    });

    Route::controller(ShippingChargeController::class)->group(function () {
        Route::prefix('shipping-charge')->group(function () {
            Route::get('/', 'index')->name('shipping_charge.index');
            Route::post('/table', 'getDatatable')->name('shipping_charge.datatable');
            Route::get('/form/{id?}', 'form')->name('shipping_charge.form');
            Route::get('/delete/{id}', 'delete')->name('shipping_charge.delete');
            Route::post('/save', 'submit_form')->name('shipping_charge.save');

            Route::get('/pincode', 'pincode_list')->name('shipping_charge.pincode_list');
        });
    });

    Route::prefix('product')->group(function () {
        Route::controller(ProductController::class)->group(function () {
            Route::get('/', 'index')->name('product.index');
            Route::post('/table', 'getDatatable')->name('product.datatable');
            Route::get('/form/{id?}', 'form')->name('product.form');
            Route::get('/status/{id}', 'activated')->name('product.status');
            Route::get('/delete/{id}', 'delete')->name('product.delete');
            Route::post('/save', 'submit_form')->name('product.save');

            Route::get('/media', 'media')->name('product.gallery');
            Route::post('/media_submit', 'submit_media')->name('product.submitGallery');
            Route::get('/media_delete/{id}', 'delete_media')->name('product.galleryDelete');
            Route::get('/media_details/{id}', 'get_media_details')->name('product.galleryDetails');
            Route::post('/media_update', 'update_media')->name('product.galleryUpdate');
        });

        Route::controller(ProductUploadController::class)->group(function () {
            Route::get('/upload-stock','upload_stock_form')->name('product.uploadStockForm');
            Route::post('/upload-stock','submit_upload_stock_form')->name('product.uploadStockSave');

            Route::get('/upload-images','upload_images_form')->name('product.uploadImagesForm');
            Route::post('/upload-images','submit_upload_images_form')->name('product.uploadImagesSave');
        });

        Route::controller(ProductUploadLogController::class)->group(function () {
            Route::prefix('upload-log')->group(function () {
                Route::get('/', 'index')->name('uploadLog.index');
                Route::post('/table', 'getDatatable')->name('uploadLog.datatable');
                Route::get('/error/{id}', 'error_details')->name('uploadLog.error');
            });
        });

        Route::controller(ProductBrandModelController::class)->group(function () {
            Route::get('/model/{id}', 'model_form')->name('product.model');
            Route::get('/setDefault/{id}', 'set_default')->name('product.setDefault');
            Route::post('/save_model', 'submit_model_form')->name('product.modelSave');
            Route::post('/update_model', 'update_model_form')->name('product.modelupdate');
            Route::get('/model_delete/{id}', 'delete')->name('product.modelDelete');
        });
        Route::controller(ProductAttributeController::class)->group(function () {
            Route::prefix('attribute/{id}')->group(function () {
                Route::get('/', 'attribute_form')->name('product.attribute');
                Route::get('/add', 'attribute_add_form')->name('product.addAttribute');
                Route::post('/add_row', 'add_form_row')->name('product.addFormRow');
                Route::post('/add_item_row', 'add_item_row')->name('product.addItemRow');
                Route::post('/attribute_value', 'get_attribute_value')->name('product.attributeValue');
                Route::post('/add', 'submit_add_attribute')->name('product.addAttributeSubmit');
                Route::get('/setDefaultAttribute/{sub_id}', 'set_default')->name('product.setDefaultAttribute');
                Route::post('/update_attribute', 'update_attribute_form')->name('product.attributeUpdate');

                Route::get('/singleAttribute/{sub_id}', 'get_attribute')->name('product.singleAttribute');
                Route::post('/singleAttribute', 'save_attribute')->name('product.saveAttribute');
                Route::get('/delete/{sub_id}', 'delete')->name('product.attributeDelete');
            });
        });
        Route::controller(ProductMediaController::class)->group(function () {
            Route::prefix('media/{id}')->group(function () {
                Route::get('/', 'index')->name('product.media');
                Route::post('/addImage', 'add_image')->name('product.addImage');
                Route::post('/addSkuLine', 'add_sku_line')->name('product.addSkuLine');
                Route::post('/skuDetails', 'get_sku_details')->name('product.skuDetails');

                Route::get('/singleMedia/{sub_id}', 'get_media_details')->name('product.singleMedia');
                Route::post('/updateMedia', 'update_media')->name('product.updateMedia');
                Route::get('/delete/{sub_id}', 'delete')->name('product.mediaDelete');
            });
        });
    });

    Route::controller(OrderController::class)->group(function () {
        Route::prefix('orders')->group(function () {
            Route::get('/', 'index')->name('orders.index');
            Route::get('/details/{id?}/{type?}', 'details')->name('orders.details');
            Route::get('/generate_invoice/{id}', 'generate_invoice')->name('orders.generate_invoice');
            Route::post('/table', 'getDatatable')->name('orders.datatable');
            Route::get('/form/{id?}', 'form')->name('orders.form');
            Route::get('/order_list', 'order_list')->name('orders.order_list');
            Route::get('/order_details', 'order_details')->name('orders.order_details');
            Route::post('/save', 'submit_form')->name('orders.save');
        });
    });

    Route::controller(RefundController::class)->group(function () {
        Route::prefix('refund')->group(function () {
            Route::get('/', 'index')->name('refund.index');
            Route::get('/details/{id}', 'details')->name('refund.details');
            Route::post('/table', 'getDatatable')->name('refund.datatable');
            Route::get('/form/{id?}', 'form')->name('refund.form');
            Route::get('/order_list', 'order_list')->name('refund.order_list');
            Route::get('/order_details', 'order_details')->name('refund.order_details');
            Route::post('/save', 'submit_form')->name('refund.save');
        });
    });

    Route::controller(ShipmentController::class)->group(function () {
        Route::prefix('shipment')->group(function () {
            Route::get('/', 'index')->name('shipment.index');
            Route::post('/table', 'getDatatable')->name('shipment.datatable');
            Route::get('/details/{id}', 'details')->name('shipment.details');
            Route::get('/form/{id}', 'form')->name('shipment.form');
            Route::post('/save', 'submit_form')->name('shipment.save');
            Route::get('/cancel_pickup/{id}', 'cancel_pickup')->name('shipment.cancel');
        });
    });

    Route::controller(CommonController::class)->group(function(){
        Route::prefix('common')->group(function(){
            Route::get('/category_list/{pid?}','get_category_list')->name('common.category_list');
            Route::post('/brands','brand_list')->name('common.brand_list');
            Route::get('/product','product_code')->name('common.product_code');
            Route::post('/product_sku','product_sku')->name('common.product_sku');
        });
    });

    Route::controller(CustomerController::class)->group(function () {
        Route::prefix('customer')->group(function () {
            Route::get('/', 'index')->name('customer.index');
            Route::post('/table', 'getDatatable')->name('customer.datatable');
            Route::get('/suspend/{id}', 'suspend')->name('customer.suspend');
            Route::get('/delete/{id}', 'delete')->name('customer.delete');
        });
    });

    Route::controller(DiscountCouponController::class)->group(function () {
        Route::prefix('coupon')->group(function () {
            Route::get('/', 'index')->name('discount_coupon.index');
            Route::post('/table', 'getDatatable')->name('discount_coupon.datatable');
            Route::get('/form/{id?}', 'form')->name('discount_coupon.form');
            Route::get('/status/{id}', 'activated')->name('discount_coupon.status');
            Route::get('/visibility/{id}', 'visibility')->name('discount_coupon.visibility');
            Route::post('/save', 'submit_form')->name('discount_coupon.save');
        });
    });
});


Route::fallback(function(){
    return view('errors.404');
})->name('pageNotFound');
