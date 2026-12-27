<?php

namespace App\Services;

use App\Models\Note;
use App\Models\NoteMessage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AttachmentDownloads
{
    public static function sessionHash(string $token): string
    {
        return hash('sha256', session()->getId().'|'.$token);
    }

    public static function register(Note|NoteMessage $record, string $token, string $name, ?string $key, \DateTimeInterface $expires, ?string $mime = null): string
    {
        $id = (string) Str::uuid();
        DB::table('attachment_downloads')->insert([
            'id' => $id,
            'session_hash' => self::sessionHash($token),
            'expires_at' => $expires,
            'file_hash' => $record->file_hash,
            'encrypted_file_data' => $record->encrypted_file_data,
            'encrypted_context' => Crypt::encrypt([$name, $key, $mime]),
        ]);

        return route('notes.download', [$token, $id], false);
    }

    public static function find(string $token, string $id): object
    {
        $row = DB::table('attachment_downloads')
            ->where('id', $id)
            ->where('session_hash', self::sessionHash($token))
            ->where('expires_at', '>', now())->first();

        abort_unless($row, 404);

        return $row;
    }

    public static function purge(?string $token = null): void
    {
        $rows = DB::table('attachment_downloads')
            ->when($token !== null,
                fn ($query) => $query->where('session_hash', self::sessionHash($token)),
                fn ($query) => $query->where('expires_at', '<=', now()))
            ->select('id')->lazyById(100);

        foreach ($rows as $row) {
            DB::transaction(function () use ($row) {
                $file = DB::table('attachment_downloads')->lockForUpdate()->find($row->id);
                if (!$file) {
                    return;
                }
                DB::table('attachment_downloads')->where('id', $row->id)->delete();
                if (!FileShredderService::isDiskMarker($file->encrypted_file_data)) {
                    return;
                }
                $path = FileShredderService::resolveDiskPath($file->encrypted_file_data);
                if (!$path || !is_file($path)) {
                    return;
                }
                // Companion files use a different key and are unique to this upload.
                if ($file->file_hash && $path === FileShredderService::getFilePath($file->file_hash)
                    && FileShredderService::hasOtherActiveAssociation($file->file_hash)) {
                    return;
                }
                if (!FileShredderService::shredFileOnDisk($path) && is_file($path)) {
                    throw new \RuntimeException('Unable to remove expired attachment.');
                }
            });
        }
    }
}
