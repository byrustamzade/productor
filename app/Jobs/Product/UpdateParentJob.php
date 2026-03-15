<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Traits\Product\ParentProductsTrait;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Product\Product;
use Illuminate\Bus\Queueable;

class UpdateParentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, ParentProductsTrait;

    private $company;
    public $timeout = 1800;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($company)
    {
        $this->company = $company;
        $this->onQueue('default');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            //SET PRODUCT PARENT
            Product::where('company_id', $this->company->id)
                ->where('is_disabled', 0)
                ->selectRaw('family_code, MIN(id) as id')
                ->groupBy('family_code')
                ->orderByRaw('MIN(id)')
                ->chunk(1000, function ($familyItems) {
                    $parenProductIds = $familyItems->pluck('id')->toArray();

                    if (!empty($parenProductIds)) {

                        DB::transaction(function () use ($parenProductIds) {
                            DB::table('products')
                                ->whereIn('id', $parenProductIds)
                                ->update(['parent_id' => null]);
                        }, 5);
                    }

                    foreach ($familyItems as $family) {
                        DB::transaction(function () use ($family) {
                            DB::table('products')
                                ->where('family_code', $family->family_code)
                                ->where('id', '!=', $family->id)
                                ->update(['parent_id' => $family->id]);
                        }, 5);
                    }
                });
        } catch (\Throwable $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Update parent job error:', ['error' => $message]);
            if ($this->attempts() > 3) {
                $this->fail($e);
            }
        }
    }

    public function tags()
    {
        return ['product:update-parent'];
    }
}
