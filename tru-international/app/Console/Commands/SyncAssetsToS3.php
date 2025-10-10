<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SyncAssetsToS3 extends Command
{
    protected $signature = 'assets:sync-s3';
    protected $description = 'Upload local www/assets/images to S3 bucket';

    public function handle()
    {
        // Adjusted path — go up one level from Laravel project root
        $localPath = base_path('../www/assets/images');

        if (!File::exists($localPath)) {
            $this->error("❌ Path does not exist: {$localPath}");
            return;
        }

        $s3Disk = Storage::disk('s3');

        // Get all files recursively inside assets/images
        $files = collect(File::allFiles($localPath));

        foreach ($files as $file) {
            // Keep subfolder structure
            $relativePath = str_replace($localPath . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $targetPath = 'assets/images/' . str_replace('\\', '/', $relativePath);

            // Upload file to S3 with public visibility
            $s3Disk->put($targetPath, file_get_contents($file->getPathname()));

            $this->info("Uploaded: {$targetPath}");
        }

        $this->info('✅ All www/assets/images uploaded successfully!');
    }
}
