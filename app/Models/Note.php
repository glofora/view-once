<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Note extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'encrypted_content',
        'url_token',
        'sender_name',
        'password_hash',
        'expires_at',
        'destroy_on_read',
        'skip_confirm',
        'encrypted_file_data',
        'encrypted_file_name',
        'encrypted_file_mime',
        'file_hash',
        'encrypted_gallery',
        'file_size',
        'short_url',
    ];

    protected $casts = [
        'expires_at'       => 'datetime',
        'destroy_on_read'  => 'boolean',
        'skip_confirm'     => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Note $note) {
            if (empty($note->id)) {
                $note->id = (string) Str::uuid();
            }
            if (empty($note->url_token)) {
                $note->url_token = Str::random(40);
            }
        });
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function messages()
    {
        return $this->hasMany(NoteMessage::class, 'note_id')->orderBy('created_at', 'asc');
    }

    public function getIsDocAttribute(): bool
    {
        if (empty($this->encrypted_file_mime)) {
            return false;
        }
        try {
            $rawMime = \Illuminate\Support\Facades\Crypt::decryptString($this->encrypted_file_mime);
            return str_ends_with($rawMime, '::is_doc');
        } catch (\Exception $e) {
            return false;
        }
    }
}
