<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

final class MediaUpload
{
    public const MAX_BATCH_BYTES = 64 * 1024 * 1024;
    private const MAX_BYTES_PER_MINUTE = 128 * 1024 * 1024;
    private const MAX_IMAGE_PIXELS = 48000000;

    private const IMAGES = [
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
        'webp' => 'image/webp', 'gif' => 'image/gif', 'bmp' => 'image/bmp',
        'avif' => 'image/avif',
    ];

    private const AUDIO = [
        'mp3' => ['mp3', 'audio/mpeg'], 'wav' => ['wav', 'audio/wav'],
        'flac' => ['flac', 'audio/flac'], 'ogg' => ['ogg', 'audio/ogg'],
        'oga' => ['ogg', 'audio/ogg'], 'opus' => ['ogg', 'audio/ogg'],
        'webm' => ['webm', 'audio/webm'], 'weba' => ['webm', 'audio/webm'],
        'm4a' => ['mp4', 'audio/mp4'], 'aac' => ['aac', 'audio/aac'],
    ];

    public static function allowedName(string $name): bool
    {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return isset(self::IMAGES[$ext]) || isset(self::AUDIO[$ext]);
    }

    /** Validate the whole batch before writing any encrypted files. */
    public static function types(array $files): array
    {
        if (!$files) {
            return [];
        }

        $bytes = 0;
        foreach ($files as $file) {
            if (!$file instanceof UploadedFile || !$file->isValid()) {
                throw ValidationException::withMessages(['attachments' => 'Invalid upload.']);
            }
            $bytes += $file->getSize();
            if ($bytes > self::MAX_BATCH_BYTES) {
                throw ValidationException::withMessages(['attachments' => 'Send no more than 64 MB at a time.']);
            }
        }

        // Count invalid media too, before parsing or encrypting any payload.
        $bucket = 'media-bytes:'.hash('sha256', (string) request()->ip());
        if (RateLimiter::increment($bucket, 60, $bytes) > self::MAX_BYTES_PER_MINUTE) {
            throw new TooManyRequestsHttpException(max(1, RateLimiter::availableIn($bucket)), 'Upload limit reached. Try again in a minute.');
        }

        $types = [];
        foreach ($files as $index => $file) {
            $mime = $file instanceof UploadedFile && $file->isValid() ? self::detect($file) : null;
            if (!$mime) {
                throw ValidationException::withMessages([
                    "attachments.$index" => 'Choose an image or record a voice note with the microphone.',
                ]);
            }
            $types[] = $mime;
        }

        return $types;
    }

    private static function detect(UploadedFile $file): ?string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();
        if (isset(self::IMAGES[$ext])) {
            $image = @getimagesize($path);
            if (!$image || !$image[0] || !$image[1] || $image[0] * $image[1] > self::MAX_IMAGE_PIXELS) {
                return null;
            }

            return ($image['mime'] ?? null) === self::IMAGES[$ext] ? self::IMAGES[$ext] : null;
        }
        // Check the recorder's naming convention and verify the actual tracks below.
        if (!preg_match('/\AVoice-Note-[0-9]{13}\.(webm|m4a|ogg)\z/', $file->getClientOriginalName())) {
            return null;
        }

        // Audio-only browser recordings can be identified as video/webm by fileinfo.
        $type = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if (!str_starts_with($type, 'audio/') && !in_array($type, ['video/webm', 'video/mp4', 'application/ogg'], true)) {
            return null;
        }
        try {
            $parser = new \getID3();
            $parser->option_tags_process = false;
            $parser->option_save_attachments = false;
            $info = $parser->analyze($path);
        } catch (\Throwable $e) {
            return null;
        }
        [$format, $mime] = self::AUDIO[$ext];
        if (!empty($info['video']) || empty($info['audio']['dataformat'])
            || ($info['fileformat'] ?? null) !== $format) {
            return null;
        }

        // MediaRecorder may finish a live WebM without writing a segment length.
        // Only tolerate the parser reaching the exact EOF after reading audio tracks.
        $errors = $info['error'] ?? [];
        if ($format === 'webm') {
            $tracks = $info['matroska']['tracks']['tracks'] ?? [];
            if (!$tracks || array_filter($tracks, fn ($track) => ($track['TrackType'] ?? null) !== 2)) {
                return null;
            }
            if (($info['matroska']['segment'][0]['length'] ?? 0) > filesize($path)
                && $errors === ['EBML parser: ran out of file at offset '.filesize($path)]) {
                return $mime;
            }
        }
        // Safari records fragmented M4A. Track metadata is read before the fragments.
        if ($format === 'mp4' && !empty($info['quicktime']['audio']) && !empty($info['quicktime']['moof'])
            && $errors === ['fragmented mp4 files not currently supported']) {
            return $mime;
        }

        if ($errors) {
            return null;
        }

        return $mime;
    }
}
