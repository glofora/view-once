<?php

namespace App\Services;

use App\Models\Note;
use App\Models\NoteMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FileShredderService
{
    public const DISK_MARKER_PREFIX = '__DISK_V2__::';
    private const ENVELOPE_MAGIC = 'VOFC2';
    private const HEADER_BYTES = 70;
    private const CHUNK_BYTES = 1048576; // 1 MB streaming chunks
    private const SHRED_CHUNK_BYTES = 65536; // 64 KB overwrite buffer

    /**
     * Directory on server disk where encrypted media blobs are stored.
     */
    public static function getStorageDir(): string
    {
        $dir = storage_path('app/media');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return $dir;
    }

    /**
     * Get the absolute filesystem path for a media file by hash.
     */
    public static function getFilePath(string $fileHash): string
    {
        return self::getStorageDir() . DIRECTORY_SEPARATOR . $fileHash . '.enc';
    }

    /**
     * Check whether an encrypted_file_data column stores a v2 disk marker.
     */
    public static function isDiskMarker(?string $encryptedFileData): bool
    {
        return is_string($encryptedFileData) && str_starts_with($encryptedFileData, self::DISK_MARKER_PREFIX);
    }

    /**
     * Resolve the raw 32-byte AES key from Laravel's app key.
     */
    private static function resolveAppKeyBinary(): string
    {
        try {
            $encrypter = app('encrypter');
            if ($encrypter && method_exists($encrypter, 'getKey')) {
                $key = $encrypter->getKey();
                if (is_string($key) && strlen($key) >= 16) {
                    return hash('sha256', $key, true);
                }
            }
        } catch (\Throwable $e) {
            // Fallback to config('app.key')
        }

        $raw = (string) config('app.key', '');
        if (str_starts_with($raw, 'base64:')) {
            $decoded = base64_decode(substr($raw, 7), true);
            if ($decoded !== false) {
                $raw = $decoded;
            }
        }

        return hash('sha256', $raw, true);
    }

    /**
     * Stream-encrypt a source file directly to disk using 1 MB chunked AES-256-CBC + HMAC-SHA256.
     * Peak RAM stays under ~3 MB even for 25 MB+ uploads.
     * Returns the compact disk marker string for database storage.
     */
    public static function encryptFileToDisk(string $sourcePath, string $fileHash, ?string $derivedKey = null): string
    {
        $isPassword = !empty($derivedKey);
        $masterKey = $isPassword ? $derivedKey : self::resolveAppKeyBinary();
        $encKey = hash('sha256', $masterKey . '|vo_enc_v2', true);
        $macKey = hash('sha256', $masterKey . '|vo_mac_v2', true);
        $modeByte = $isPassword ? 'P' : 'A';
        $keyCheck = hash_hmac('sha256', 'VOFC2|KEYCHECK', $encKey, true);

        $primaryPath = self::getFilePath($fileHash);
        $targetPath = $primaryPath;

        if (file_exists($primaryPath)) {
            $fpCheck = @fopen($primaryPath, 'rb');
            if ($fpCheck) {
                $existingHeader = fread($fpCheck, self::HEADER_BYTES);
                fclose($fpCheck);
                if (
                    is_string($existingHeader)
                    && strlen($existingHeader) === self::HEADER_BYTES
                    && substr($existingHeader, 0, 5) === self::ENVELOPE_MAGIC
                    && $existingHeader[5] === $modeByte
                    && hash_equals(substr($existingHeader, 22, 32), $keyCheck)
                ) {
                    return self::DISK_MARKER_PREFIX . basename($primaryPath);
                }
            }
            // Key/format mismatch with an existing hash file: write a companion file so active links don't collide
            $targetPath = self::getStorageDir() . DIRECTORY_SEPARATOR . $fileHash . '.' . Str::lower(Str::random(8)) . '.enc';
        }

        $ivSeed = random_bytes(16);
        $header = self::ENVELOPE_MAGIC . $modeByte . $ivSeed . $keyCheck . str_repeat("\0", 16);

        $tmpPath = $targetPath . '.tmp.' . Str::random(6);
        $in = @fopen($sourcePath, 'rb');
        if (!$in) {
            throw new \RuntimeException('Failed to open uploaded file for encryption.');
        }
        $out = @fopen($tmpPath, 'wb');
        if (!$out) {
            fclose($in);
            throw new \RuntimeException('Failed to allocate encrypted disk storage.');
        }

        try {
            $macCtx = hash_init('sha256', HASH_HMAC, $macKey);
            hash_update($macCtx, $header);
            fwrite($out, $header);

            $chunkIndex = 0;
            while (!feof($in)) {
                $chunk = fread($in, self::CHUNK_BYTES);
                if ($chunk === false || $chunk === '') {
                    break;
                }
                $chunkIv = substr(hash_hmac('sha256', pack('N', $chunkIndex), $ivSeed, true), 0, 16);
                $cipher = openssl_encrypt($chunk, 'AES-256-CBC', $encKey, OPENSSL_RAW_DATA, $chunkIv);
                if ($cipher === false) {
                    throw new \RuntimeException('Chunk encryption failed.');
                }
                $lenPacked = pack('N', strlen($cipher));
                fwrite($out, $lenPacked . $cipher);
                hash_update($macCtx, $lenPacked);
                hash_update($macCtx, $cipher);
                $chunkIndex++;
            }

            $finalMac = hash_final($macCtx, true);
            fwrite($out, $finalMac);
            fflush($out);
        } catch (\Throwable $e) {
            @fclose($in);
            @fclose($out);
            @unlink($tmpPath);
            throw $e;
        }

        fclose($in);
        fclose($out);

        if (!@rename($tmpPath, $targetPath)) {
            @copy($tmpPath, $targetPath);
            @unlink($tmpPath);
        }

        return self::DISK_MARKER_PREFIX . basename($targetPath);
    }

    /**
     * Resolve a disk marker (`__DISK_V2__::filename.enc`) to its filesystem path.
     */
    public static function resolveDiskPath(?string $marker, ?string $fileHash = null): ?string
    {
        if (self::isDiskMarker($marker)) {
            $fileName = basename(substr($marker, strlen(self::DISK_MARKER_PREFIX)));
            if ($fileName !== '' && str_ends_with($fileName, '.enc')) {
                return self::getStorageDir() . DIRECTORY_SEPARATOR . $fileName;
            }
        }
        if (!empty($fileHash)) {
            return self::getFilePath($fileHash);
        }
        return null;
    }

    /**
     * Stream-decrypt a v2 encrypted disk blob back into raw binary bytes.
     */
    public static function decryptFromDisk(?string $marker, ?string $fileHash = null, ?string $derivedKey = null): ?string
    {
        $path = self::resolveDiskPath($marker, $fileHash);
        if (!$path || !is_file($path)) {
            return null;
        }

        $totalSize = @filesize($path);
        if ($totalSize === false || $totalSize < (self::HEADER_BYTES + 32)) {
            return null;
        }

        $fp = @fopen($path, 'rb');
        if (!$fp) {
            return null;
        }

        try {
            $header = fread($fp, self::HEADER_BYTES);
            if (!is_string($header) || strlen($header) !== self::HEADER_BYTES) {
                return null;
            }
            if (substr($header, 0, 5) !== self::ENVELOPE_MAGIC) {
                return null;
            }

            $modeByte = $header[5];
            if ($modeByte === 'P' && empty($derivedKey)) {
                return null;
            }

            $masterKey = ($modeByte === 'P') ? $derivedKey : self::resolveAppKeyBinary();
            $encKey = hash('sha256', $masterKey . '|vo_enc_v2', true);
            $macKey = hash('sha256', $masterKey . '|vo_mac_v2', true);

            $ivSeed = substr($header, 6, 16);
            $keyCheck = substr($header, 22, 32);
            if (!hash_equals($keyCheck, hash_hmac('sha256', 'VOFC2|KEYCHECK', $encKey, true))) {
                return null;
            }

            $macCtx = hash_init('sha256', HASH_HMAC, $macKey);
            hash_update($macCtx, $header);

            $bodyEnd = $totalSize - 32;
            $offset = self::HEADER_BYTES;
            $chunkIndex = 0;
            $plaintext = '';

            while ($offset < $bodyEnd) {
                $lenRaw = fread($fp, 4);
                if (!is_string($lenRaw) || strlen($lenRaw) !== 4) {
                    return null;
                }
                $unpacked = unpack('Nlen', $lenRaw);
                $chunkLen = $unpacked['len'] ?? 0;
                if ($chunkLen <= 0 || ($offset + 4 + $chunkLen) > $bodyEnd) {
                    return null;
                }

                $cipher = '';
                $remaining = $chunkLen;
                while ($remaining > 0) {
                    $part = fread($fp, $remaining);
                    if (!is_string($part) || $part === '') {
                        return null;
                    }
                    $cipher .= $part;
                    $remaining -= strlen($part);
                }

                hash_update($macCtx, $lenRaw);
                hash_update($macCtx, $cipher);

                $chunkIv = substr(hash_hmac('sha256', pack('N', $chunkIndex), $ivSeed, true), 0, 16);
                $dec = openssl_decrypt($cipher, 'AES-256-CBC', $encKey, OPENSSL_RAW_DATA, $chunkIv);
                if ($dec === false) {
                    return null;
                }

                $plaintext .= $dec;
                $offset += 4 + $chunkLen;
                $chunkIndex++;
            }

            $storedMac = fread($fp, 32);
            if (!is_string($storedMac) || strlen($storedMac) !== 32) {
                return null;
            }

            $computedMac = hash_final($macCtx, true);
            if (!hash_equals($computedMac, $storedMac)) {
                return null;
            }

            return $plaintext;
        } finally {
            fclose($fp);
        }
    }

    /**
     * Store an encrypted media blob on server disk.
     */
    public static function storeEncryptedBlob(string $fileHash, string $content): string
    {
        $filePath = self::getFilePath($fileHash);
        if (!file_exists($filePath)) {
            file_put_contents($filePath, $content, LOCK_EX);
        }
        return $filePath;
    }

    /**
     * Cryptographically shred a file on disk using streaming 64 KB chunks:
     * Overwrites content with random bytes, zeros, flushes buffers, and unlinks.
     */
    public static function shredFileOnDisk(string $filePath): bool
    {
        if (!file_exists($filePath)) {
            return false;
        }

        try {
            $fileSize = filesize($filePath);
            if ($fileSize > 0) {
                $fp = @fopen($filePath, 'r+b');
                if ($fp) {
                    // Pass 1: Cryptographically secure random bytes in 64 KB chunks
                    $remaining = $fileSize;
                    while ($remaining > 0) {
                        $writeLen = min(self::SHRED_CHUNK_BYTES, $remaining);
                        @fwrite($fp, random_bytes($writeLen));
                        $remaining -= $writeLen;
                    }
                    @fflush($fp);
                    @fseek($fp, 0);

                    // Pass 2: Overwrite with zero bytes in 64 KB chunks
                    $zeroChunk = str_repeat("\0", min(self::SHRED_CHUNK_BYTES, $fileSize));
                    $zeroChunkLen = strlen($zeroChunk);
                    $remaining = $fileSize;
                    while ($remaining > 0) {
                        $writeLen = min($zeroChunkLen, $remaining);
                        @fwrite($fp, $writeLen === $zeroChunkLen ? $zeroChunk : substr($zeroChunk, 0, $writeLen));
                        $remaining -= $writeLen;
                    }
                    @fflush($fp);
                    @fclose($fp);
                }
            }
        } catch (\Throwable $e) {
            Log::warning("File shredding overwrite warning for {$filePath}: " . $e->getMessage());
        }

        return @unlink($filePath);
    }

    /**
     * Check if any other ACTIVE (non-expired, non-deleted) note or message link
     * is associated with this file hash.
     */
    public static function hasOtherActiveAssociation(string $fileHash, ?string $excludeNoteId = null, ?string $excludeMessageId = null): bool
    {
        if (\Illuminate\Support\Facades\DB::table('attachment_downloads')
            ->where('file_hash', $fileHash)->where('expires_at', '>', now())->exists()) {
            return true;
        }

        // 1. Check if any other active Note has this file_hash
        $otherNoteQuery = Note::where(function ($q) use ($fileHash) {
            $q->where('file_hash', $fileHash);
        })->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });

        if ($excludeNoteId) {
            $otherNoteQuery->where('id', '!=', $excludeNoteId);
        }

        if ($otherNoteQuery->exists()) {
            return true;
        }

        // 2. Check if any other active NoteMessage has this file_hash
        $otherMsgQuery = NoteMessage::where('file_hash', $fileHash)
            ->whereNull('deleted_at')
            ->whereHas('note', function ($q) use ($excludeNoteId) {
                if ($excludeNoteId) {
                    $q->where('id', '!=', $excludeNoteId);
                }
                $q->where(function ($q2) {
                    $q2->whereNull('expires_at')
                       ->orWhere('expires_at', '>', now());
                });
            });

        if ($excludeMessageId) {
            $otherMsgQuery->where('id', '!=', $excludeMessageId);
        }

        return $otherMsgQuery->exists();
    }

    /**
     * Shred all expired notes/messages across the server.
     * Any associated files with no remaining active links will also be shredded.
     */
    public static function purgeExpiredLinks(?string $excludeNoteId = null): int
    {
        $query = Note::whereNotNull('expires_at')
            ->where('expires_at', '<=', now());

        if ($excludeNoteId) {
            $query->where('id', '!=', $excludeNoteId);
        }

        $expiredNotes = $query->lazyById(100);
        $count = 0;

        foreach ($expiredNotes as $expiredNote) {
            self::shredNoteAndAssociatedFiles($expiredNote, false);
            $count++;
        }

        return $count;
    }

    /**
     * Permanently shred a Note and its associated files:
     * - First cleans up any expired notes/messages.
     * - Checks if each associated file is referenced by any other active note/message link.
     * - If another active link exists, keeps the file on server unshredded.
     * - If no other active link exists, cryptographically shreds the file from disk.
     * - Cleans up cache, messages, and note records.
     */
    public static function shredNoteAndAssociatedFiles(Note $note, bool $triggerPurgeExpired = true): void
    {
        $token = $note->url_token;

        // Purge expired notes/links first so they cannot hold files unshredded
        if ($triggerPurgeExpired) {
            self::purgeExpiredLinks($note->id);
        }

        // Collect all file hashes and explicit companion disk markers associated with this note
        $associatedHashes = [];
        $explicitDiskPaths = [];

        if (!empty($note->file_hash)) {
            $associatedHashes[] = $note->file_hash;
        } elseif (!empty($note->encrypted_file_data) && !self::isDiskMarker($note->encrypted_file_data)) {
            $associatedHashes[] = hash('sha256', $note->encrypted_file_data);
        }
        if (self::isDiskMarker($note->encrypted_file_data)) {
            $p = self::resolveDiskPath($note->encrypted_file_data, $note->file_hash);
            if ($p && $p !== self::getFilePath((string) $note->file_hash)) {
                $explicitDiskPaths[] = $p;
            }
        }

        $messages = $note->messages()->withTrashed()->get();
        foreach ($messages as $msg) {
            if (!empty($msg->file_hash)) {
                $associatedHashes[] = $msg->file_hash;
            } elseif (!empty($msg->encrypted_file_data) && !self::isDiskMarker($msg->encrypted_file_data)) {
                $associatedHashes[] = hash('sha256', $msg->encrypted_file_data);
            }
            if (self::isDiskMarker($msg->encrypted_file_data)) {
                $p = self::resolveDiskPath($msg->encrypted_file_data, $msg->file_hash);
                if ($p && $p !== self::getFilePath((string) $msg->file_hash)) {
                    $explicitDiskPaths[] = $p;
                }
            }
        }

        $associatedHashes = array_unique(array_filter($associatedHashes));
        $explicitDiskPaths = array_unique(array_filter($explicitDiskPaths));

        // Shred unique companion blobs first
        foreach ($explicitDiskPaths as $extraPath) {
            self::shredFileOnDisk($extraPath);
        }

        // For each associated file, shred it only if no other active link is associated with it
        foreach ($associatedHashes as $hash) {
            $hasOtherActive = self::hasOtherActiveAssociation($hash, $note->id);

            if (!$hasOtherActive) {
                $diskPath = self::getFilePath($hash);
                self::shredFileOnDisk($diskPath);
            }
        }

        // Wipe cache & session
        cache()->forget('note_init_content_' . $token);
        cache()->forget('note_init_file_' . $token);
        cache()->forget('note_init_files_' . $token);
        cache()->forget('note_init_msg_ids_' . $token);
        cache()->forget('note_notify_' . $token);
        cache()->forget('note_pwd_' . $token);
        session()->forget('note_unlocked_' . $token);
        session()->forget(['note_pwd_'.$token, 'note_key_'.$token]);

        // Wipe messages and note
        foreach ($messages as $msg) {
            $msg->forceDelete();
        }

        $note->delete();
    }

    /**
     * Shred an individual message's attachment:
     * Checks if any other active link or message shares the file.
     * If not, cryptographically shreds the file on disk.
     */
    public static function shredMessageAttachment(NoteMessage $msg): void
    {
        self::purgeExpiredLinks();

        if (self::isDiskMarker($msg->encrypted_file_data)) {
            $explicit = self::resolveDiskPath($msg->encrypted_file_data, $msg->file_hash);
            if ($explicit && $explicit !== self::getFilePath((string) $msg->file_hash)) {
                self::shredFileOnDisk($explicit);
            }
        }

        $hash = $msg->file_hash ?? ((!empty($msg->encrypted_file_data) && !self::isDiskMarker($msg->encrypted_file_data)) ? hash('sha256', $msg->encrypted_file_data) : null);

        if ($hash) {
            $hasOtherActive = self::hasOtherActiveAssociation($hash, null, $msg->id);
            if (!$hasOtherActive) {
                $diskPath = self::getFilePath($hash);
                self::shredFileOnDisk($diskPath);
            }
        }

        $msg->encrypted_file_data = null;
        $msg->encrypted_file_name = null;
        $msg->encrypted_file_mime = null;
        $msg->file_hash           = null;
        $msg->save();
    }
}
