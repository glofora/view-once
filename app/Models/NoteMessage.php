<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class NoteMessage extends Model
{
    use SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'note_id',
        'sender_id',
        'encrypted_sender_name',
        'encrypted_content',
        'encrypted_file_data',
        'encrypted_file_name',
        'encrypted_file_mime',
        'read_at',
        'reply_to_id',
        'encrypted_reply_sender',
        'encrypted_reply_snippet',
        'reaction',
        'file_hash',
        'file_size',
    ];

    protected $casts = [
        'read_at'    => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (NoteMessage $msg) {
            if (empty($msg->id)) {
                $msg->id = (string) Str::uuid();
            }
        });
    }

    public function note()
    {
        return $this->belongsTo(Note::class, 'note_id');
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
