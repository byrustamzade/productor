<?php

use App\Http\Controllers\Api\Product\ProductController as ApiProductController;
use App\Http\Controllers\Api\Company\ProductController;
use App\Http\Controllers\Api\Product\SearchController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\OauthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['prefix' => 'v1', 'as' => 'v1.'], function () {


    Route::group(['prefix' => 'companies'], function () {
        Route::post('/login', [OauthController::class, 'companiesLogin']);

        Route::group(['middleware' => ['auth:api_company']], function () {
            Route::post('/products', [ProductController::class, 'store']);
            Route::put('/products', [ProductController::class, 'update']);
            Route::get('/products/{product}', [ProductController::class, 'show']);
            Route::get('/products', [ProductController::class, 'index']);
            Route::delete('/products/{product}', [ProductController::class, 'destroy']);
        });
    });

    Route::group(['prefix' => 'partners'], function () {
        Route::post('/login', [OauthController::class, 'partnersLogin']);

        Route::group(['middleware' => ['auth:api_partner']], function () {

            Route::get('search/products', [SearchController::class, 'searchProducts']);

            Route::group(['prefix' => 'get'], function () {
                Route::get('/products', [ApiProductController::class, 'getProducts']);
                Route::get('/product', [ApiProductController::class, 'getProductsById']);
                Route::get('/product/{slug}', [ApiProductController::class, 'getProductBySlug']);
                Route::get('/companies', [CompanyController::class, 'getCompanies']);
            });
        });
    });


});
