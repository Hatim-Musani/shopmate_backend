<?php

namespace App\Jobs;

use App\Models\ProductMedia;
use App\Models\ProductUploadLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class ImageZipUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $zipFileName;
    public $uploadPath;
    public $zipPath;
    public $created_by;
    public $log_id;

    /**
     * Create a new job instance.
     */
    public function __construct($req_data)
    {
        $this->log_id = $req_data['logId'];
        $this->uploadPath = $req_data['uploadPath'];
        $this->zipFileName = $req_data['fileName'];
        $this->zipPath = getPublicPath($this->uploadPath) . $this->zipFileName;
        $this->created_by = $req_data['created_by'];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Job run - Log ID :- '.$this->log_id.', File Name:- '.$this->zipPath);

        $log = ProductUploadLog::find($this->log_id);
        createDirectory(getConst('PRODUCT_DIR'));
        $extractPath = getPublicPath(getConst('PRODUCT_DIR'));
        $count = 0;
        $zip = new ZipArchive;
        if ($zip->open($this->zipPath) === TRUE) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $fileName = $zip->getNameIndex($i);
                if (!str_ends_with($fileName, '/')) {
                    $isMediaExist = ProductMedia::where('media_url',basename($fileName))->first();
                    if(!empty($isMediaExist)){
                        $destinationPath = $extractPath . basename($fileName);
                        copy("zip://".$this->zipPath."#".$fileName, $destinationPath);
                        $count++;
                    }
                }
            }

            $zip->close();
            deleteFile($this->zipFileName,$this->uploadPath);
            $log->status = 'success';
            $log->save();
            Log::info('Job Complete - '.$count.' product images uploaded successfully.');
        } else {
            deleteFile($this->zipFileName,$this->uploadPath);
            $log->status = 'failed';
            $log->save();
            Log::info('Job failed - Failed to open ZIP file, please try again.');
        }
    }
}
