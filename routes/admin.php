<?php

use App\Http\Controllers\Admin\IntegrationFieldController;
use App\Http\Controllers\Admin\CompanyCategoryController;
use App\Http\Controllers\Admin\Product\ProductController;
use App\Http\Controllers\Admin\IntegrationController;
use App\Http\Controllers\Admin\UrlCheckerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\VariantController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\GenderController;
use App\Http\Controllers\Admin\BrandController;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;

Route::group(['prefix' => 'proudmin'], function () {
    Voyager::routes();


    //Route::get('productors', [ProductorController::class, index])->name('productors.index');

    Route::middleware('admin.user')->middleware('inertia_admin')->group(function () {
        //Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('voyager.dashboard');

        //Products
        Route::post('products/send-to-partner/{product}',
            [ProductController::class, 'sendProductToPartner'])
            ->name('products.send-to-partner');
        Route::resource('products', ProductController::class);

        //INTEGRATIONS
        Route::get('/integrations/parameters', function () {
            return redirect()->route('integrations.index');
        });

        Route::get('integrations/download-files-view/{integration}',
            [IntegrationController::class, 'downloadFilesView'])
            ->name('integrations.download-files.view');

        Route::post('integrations/download-files/{integration}',
            [IntegrationController::class, 'downloadFiles'])
            ->name('integrations.files.download');

        Route::get('integrations/parameters/{integration}',
            [IntegrationController::class, 'parametersView'])
            ->name('integrations.parameters.edit');

        Route::get('integrations/validation/{integration}',
            [IntegrationController::class, 'integrationValidationView'])
            ->name('integrations.validation.view');

        Route::get('integrations/history/{integration}',
            [IntegrationController::class, 'showHistory'])
            ->name('integrations.history.view');

        Route::post('integrations/parameters/{integration}',
            [IntegrationController::class, 'storeParameters'])
            ->name('integrations.parameters.store');

        Route::post('integrations/validate/{integration}',
            [IntegrationController::class, 'integrationValidate'])
            ->name('integrations.validate');

        Route::get('integrations/integrate/{integration}',
            [IntegrationController::class, 'integrate'])
            ->name('integrations.integrate');

        Route::get('integrations/{integration}/approve',
            [IntegrationController::class, 'approveIntegration'])
            ->name('integrations.approve');

        Route::resource('integrations', IntegrationController::class);

        Route::resource('integration-fields', IntegrationFieldController::class)->except(['show']);
        Route::resource('brands', BrandController::class)->except(['show']);

        Route::resource('companies', CompanyController::class)->except(['show']);

        Route::get('companies/{company}/send-products',
            [CompanyController::class, 'sendProductsToRabbit'])
            ->name('companies.send-products-to-rabbit');

        Route::get('companies/{company}/update-parent-products',
            [CompanyController::class, 'updateParents'])
            ->name('companies.update-parent-products');

        Route::resource('partners', PartnerController::class)->except(['show']);

        Route::resource('variants', VariantController::class)->only(['index', 'edit', 'update']);
        Route::resource('categories', CategoryController::class)->only(['index', 'edit', 'update']);
        Route::resource('genders', GenderController::class)->only(['index', 'edit', 'update']);
        Route::resource('features', FeatureController::class)->except(['show']);

        Route::resource('company-categories', CompanyCategoryController::class)->only(['index']);

        Route::get('url-checker', [UrlCheckerController::class, 'index'])->name('url-checker.index');
        Route::post('url-checker', [UrlCheckerController::class, 'checkUrl'])->name('url-checker.check');
    });
});
