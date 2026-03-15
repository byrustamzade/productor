<?php

namespace App\Http\Controllers;

use App\Jobs\Image\UploadImagesToAwsJob;
use App\Jobs\Product\ApproveProcessorJob;
use App\Jobs\Product\ApproveProductsJob;
use App\Jobs\Product\IntegrateProductsJob;
use App\Jobs\Product\UpdateParentJob;
use App\Jobs\Product\UploadIntegrationFilesToAwsJob;
use App\Jobs\Rabbitmq\ReceiveProductsJob;
use App\Jobs\Rabbitmq\SendProductsJob;
use App\Models\Category;
use App\Models\Company;
use App\Models\Product\ProductFamily;
use App\Traits\Integration\ProcessTrait;
use App\Jobs\Product\StoreProductJob;
use App\Traits\Product\ParentProductsTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Bus;
use App\Models\Product\Product;
use Illuminate\Http\Request;
use App\Models\Integration;
use App\Models\Variant;
use App\Models\Feature;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TestController extends Controller
{
    use ProcessTrait, ParentProductsTrait;

    public function test(Request $request)
    {
    }
}
