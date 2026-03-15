<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\DB;
use App\Models\Product\Product;
use Illuminate\Console\Command;
use App\Models\Company;

class DeleteProductsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:products {--company= : Company name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will delete products for given company';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $companyName = $this->option('company');
        $company = Company::where('name', $companyName)->first();

        $totalProducts = Product::where('company_id', $company->id)->count();
        $totalProducts = is_int($totalProducts / 1000) ? $totalProducts / 1000 + 1 : $totalProducts;

        $bar = $this->output->createProgressBar($totalProducts);

        Product::where('company_id', $company->id)->chunk(1000, function ($products) use ($bar) {
            $productIds = $products->pluck('id')->toArray();
            $total = $products->count();

            DB::transaction(function () use ($productIds) {
                DB::table('product_variants')->whereIn('product_id', $productIds)->delete();
                DB::table('product_images')->whereIn('product_id', $productIds)->delete();
                DB::table('product_families')->whereIn('product_id', $productIds)->delete();
                DB::table('product_categories')->whereIn('product_id', $productIds)->delete();
                DB::table('products')->whereIn('id', $productIds)->delete();
            }, 5);

            $bar->advance($total);
        });

        return 0;
    }
}
