<?php

namespace Tests\Feature;

use App\Services\FileShredderService;
use Tests\TestCase;

class AttachmentEncryptionTest extends TestCase
{
    public function test_multi_chunk_attachments_round_trip_with_both_key_modes(): void
    {
        foreach ([null, random_bytes(32)] as $key) {
            $bytes = random_bytes(1048577);
            $source = tmpfile();
            $path = stream_get_meta_data($source)['uri'];
            $target = null;
            try {
                fwrite($source, $bytes);
                fflush($source);
                $hash = hash('sha256', $bytes);
                $marker = FileShredderService::encryptFileToDisk($path, $hash, $key);
                $target = FileShredderService::resolveDiskPath($marker);
                $this->assertSame($bytes, FileShredderService::decryptFromDisk($marker, $hash, $key));
            } finally {
                fclose($source);
                if ($target && is_file($target)) {
                    unlink($target);
                }
            }
        }
    }
}
