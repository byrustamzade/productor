<?php

namespace App\Jobs\Image;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use Intervention\Image\Facades\Image;
use App\Models\Image as ImageModel;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;

class UploadImagesToAwsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $tries = 5;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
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

            ImageModel::whereNull('s3_url')->where('original_url_broken', 0)->with('company')->chunk(5, function ($images) use ($fileStorage, $storage) {
                foreach ($images as $index => $image) {
                    try {
                        $file = Image::make(prUrlEncode($image->original_url));
                        $file->encode('jpg');

                        $uploadPath = 'images/' . $image->company->name . '/';
                        $uploadPath .= now()->timestamp . '_';
                        $uploadPath .= uniqid('', false) . '.jpg';

                        $fileStorage->put($uploadPath, $file->__toString(), 'public');
                        $url = Storage::disk($storage)->url($uploadPath);

                        $image->s3_url = $url;
                        $image->save();
                    } catch (\Exception $e) {
                        $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine();
                        Log::channel('daily')->info('Upload image to aws job error:', ['error' => $message, 'url' => $image->original_url]);
                        $image->original_url_broken = 1;
                        $image->save();
                        continue;
                    }
                }
            });
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine();
            Log::channel('daily')->info('Upload image to aws job error:', ['error' => $message]);
            if ($this->attempts() > 4) {
                $this->fail($message);
            }
        }
    }

    public function tags()
    {
        return ['image:upload-to-s3'];
    }
}
