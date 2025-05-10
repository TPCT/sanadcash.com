<?php

use App\Http\Controllers\FormsController;
use App\Http\Controllers\StorageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/minify/{any}', [\App\Http\Controllers\MinifyController::class, 'minify'])->name('minify')->where('any', '.*');
Route::get("sitemap.xml", [\App\Http\Controllers\SiteController::class, "sitemap"]);
Route::get('/storage/{path}', [StorageController::class, "show"])->where('path', '.*');

Route::prefix('{locale?}')
    ->middleware([
        \App\Http\Middleware\SetLocale::class,
        \App\Http\Middleware\StatusChecker::class
    ])
    ->group(function(){
        Route::resource('news', \App\Http\Controllers\NewsController::class)->only([
            'show', 'index'
        ]);

        Route::controller(\App\Http\Controllers\ProductsController::class)
            ->prefix('/products')
            ->group(function(){
            Route::get('/{product}', 'show')->name('products.show');
            Route::get('/{product}/features/{feature}', 'feature')->name('products.features.show');
        });

        Route::controller(\App\Http\Controllers\CalculatorsController::class)->group(function(){
            Route::any('/roi-calculator', 'roiCalculator')->name('calculators.roi-calculator');
        });

        Route::controller(FormsController::class)->group(function(){
            Route::any('/book-a-demo', 'bookDemo')->name('forms.book-demo');
            Route::any('/contact-us', 'contactUs')->name('forms.contact-us');
            Route::any('/thank-you', 'thank_you')->name('thank-you');
        });

        Route::controller(\App\Http\Controllers\SiteController::class)
            ->group(function(){
                Route::get('/', 'index')->name('site.index');
                Route::get('/about-us', 'aboutUs')->name('site.about-us');
                Route::get('/how-it-works', 'howItWorks')->name('site.how-it-works');
                Route::get('/pricing', 'pricing')->name('site.pricing');
                Route::get('/product-features', 'productFeatures')->name('site.product-features');
            });

        Route::get('/{page}', [\App\Http\Controllers\SiteController::class, 'show'])->name('page.show');

        Route::fallback([\App\Http\Controllers\SiteController::class, 'show']);
    });
