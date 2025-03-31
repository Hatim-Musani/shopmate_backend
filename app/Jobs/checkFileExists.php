<?php

namespace App\Jobs;

use App\Models\ProductMedia;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class checkFileExists implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {

    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Image checking started...');
        ProductMedia::orderBy('id')->select('id','media_url')->chunkById(500, function ($mediaRecords) {
            $updateData = [];
            foreach ($mediaRecords as $media) {
                $fileExists = Storage::disk('public')->exists(getConst('PRODUCT_DIR').$media->media_url);

                $updateData[] = [
                    'id' => $media->id,
                    'is_file_exists' => $fileExists ? 1 : 0,
                ];
            }
            ProductMedia::upsert($updateData, ['id'], ['is_file_exists']);
        });
        Log::info('Image checking end...');
    }
}
