<?php

use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\EnquiryController;
use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\SettingController;
use App\Http\Controllers\Api\V1\TestimonialController;
use Illuminate\Support\Facades\Route;

/*
| Public website API (consumed by the React frontend in /front).
| Read endpoints: throttle:api. Form endpoints: throttle:api-forms.
*/

Route::prefix('v1')->name('api.v1.')->middleware('throttle:api')->group(function () {
    Route::get('settings', SettingController::class)->name('settings');

    Route::get('pages/{slug}', [PageController::class, 'show'])->name('pages.show');

    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');

    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/filters', [ProductController::class, 'filters'])->name('products.filters');
    Route::get('products/{slug}', [ProductController::class, 'show'])->name('products.show');

    Route::get('services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('services/{slug}', [ServiceController::class, 'show'])->name('services.show');

    Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');

    Route::get('catalogs', [CatalogController::class, 'index'])->name('catalogs.index');
    Route::get('catalogs/{slug}/download', [CatalogController::class, 'download'])->name('catalogs.download');

    Route::middleware('throttle:api-forms')->group(function () {
        Route::post('enquiries/contact', [EnquiryController::class, 'contact'])->name('enquiries.contact');
        Route::post('enquiries/service-booking', [EnquiryController::class, 'serviceBooking'])->name('enquiries.service-booking');
        Route::post('newsletter', [EnquiryController::class, 'newsletter'])->name('newsletter');
    });
});
