<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;
use Illuminate\Http\File;

class UploadIntegrationFilesToAwsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $tries = 5;
    private $files;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $files)
    {
        $this->files = $files;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $storage = config('settings.file_storage');
            $fileStorage = Storage::disk($storage);

            foreach ($this->files as $company => $companyFiles) {
                foreach ($companyFiles as $file) {
                    $filePath = Storage::disk('public')->path($file);
                    $path = 'integration-files/' . $company . '/' . date('d-m-Y');
                    $fileStorage->putFile($path, new File($filePath));

                    //Delete file after upload
                    Storage::disk('public')->delete($file);
                }
            }

        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine();
            Log::channel('daily')->info('Upload integration file job error:', ['error' => $message]);
            if ($this->attempts() > 4) {
                $this->fail($message);
            }
        }
    }

    public function tags()
    {
        return ['product:integration-files-to-aws'];
    }
}
