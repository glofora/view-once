<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\NoteMessage;
use App\Services\AttachmentDownloads;
use App\Services\PhotoGallery;
use App\Services\FileShredderService;
use App\Services\MediaUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NoteController extends Controller
{
    public const MAX_SINGLE_MEDIA_BYTES = 16 * 1024 * 1024; // 16MB for photos, videos, and audio
    public const MAX_ATTACHMENTS_COUNT = 30;

    /**
     * Ensure PHP has sufficient memory and execution time for large file encryption/decryption.
     */
    private function ensureUploadResources(): void
    {
        @ini_set('memory_limit', '512M');
        @set_time_limit(300);
    }

    /**
     * Show the note creation form.
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Store a new note.
     */
    public function store(Request $request)
    {
        $hasAttachment = $this->hasMediaUpload($request);
        $validated = $request->validate([
            'content'       => ['nullable', 'string', 'max:100000', $hasAttachment ? 'nullable' : 'required'],
            'expiration'    => ['required', 'in:read,1m,1h,24h,7d,30d'],
            'password'      => ['nullable', 'string', 'max:255'],
            'notify_email'  => ['nullable', 'email', 'max:255'],
            'skip_confirm'  => ['nullable', 'boolean'],
            'sender_name'   => ['nullable', 'string', 'max:100'],
            'attachment'    => ['prohibits:attachments', 'nullable', 'file', 'max:16384'],
            'attachments'   => $this->attachmentRules($request),
            'attachments.*' => ['required', 'file', 'max:16384'],
        ], [
            'content.required'            => 'Please enter a message or attach a file.',
            'attachment.required_without' => 'Please enter a message or attach an image.',
            'attachment.max'              => 'The attachment may not be greater than 16 MB.',
            'attachment.uploaded'         => 'The attachment failed to upload (exceeded server upload limits).',
            'attachments.size'            => 'Some files did not reach the server. Try sending fewer attachments.',
            'attachments.max'             => 'You can select up to 30 attachments at once.',
            'attachments.*.max'           => 'Each attachment may not be greater than 16 MB.',
            'attachments.*.uploaded'      => 'The attachment failed to upload (exceeded server upload limits).',
        ], [
            'attachments.*'               => 'attachment',
            'attachment'                  => 'attachment',
        ]);

        if ($hasAttachment) {
            $this->ensureUploadResources();
        }

        if ($hasAttachment && !in_array($validated['expiration'], ['read', '1m', '1h'])) {
            return back()->withErrors(['expiration' => 'File attachments are only allowed on notes set to destroy immediately or within 1 hour.'])->withInput($request->except(['password', 'content', 'notify_email']));
        }

        $content  = $validated['content'] ?? '';
        $password = $validated['password'] ?? null;

        // Encrypt content & attachment
        $encryptedFileData = null;
        $encryptedFileName = null;
        $encryptedFileMime = null;

        $filesToProcess = [];
        if ($request->hasFile('attachments')) {
            $filesToProcess = array_values($request->file('attachments'));
        } elseif ($request->hasFile('attachment')) {
            $filesToProcess = [$request->file('attachment')];
        }

        $mediaTypes = MediaUpload::types($filesToProcess);

        if ($password !== null && $password !== '') {
            // Derive a key from the password using PBKDF2
            $salt             = Str::random(16);
            $derivedKey       = hash_pbkdf2('sha256', $password, $salt, 100000, 32, true);
            $iv               = random_bytes(16);
            $encrypted        = openssl_encrypt($content, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $iv);
            $encryptedContent = base64_encode($salt . '::' . base64_encode($iv) . '::' . base64_encode($encrypted));
            $passwordHash     = Hash::make($password);

            // Stream-encrypt first attachment directly to disk
            if (count($filesToProcess) > 0) {
                $file = $filesToProcess[0];
                $realPath = $file->getRealPath();
                $firstFileHash = hash_file('sha256', $realPath);
                $fileName = $file->getClientOriginalName();
                $fileMime = $mediaTypes[0];

                $encryptedFileData = FileShredderService::encryptFileToDisk($realPath, $firstFileHash, $derivedKey);

                $nameIv = random_bytes(16);
                $encName = openssl_encrypt($fileName, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $nameIv);
                $encryptedFileName = base64_encode(base64_encode($nameIv) . '::' . base64_encode($encName));

                $mimeIv = random_bytes(16);
                $encMime = openssl_encrypt($fileMime, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $mimeIv);
                $encryptedFileMime = base64_encode(base64_encode($mimeIv) . '::' . base64_encode($encMime));
            }
        } else {
            $encryptedContent = Crypt::encryptString($content);
            $passwordHash     = null;

            // Stream-encrypt first attachment directly to disk
            if (count($filesToProcess) > 0) {
                $file = $filesToProcess[0];
                $realPath = $file->getRealPath();
                $firstFileHash = hash_file('sha256', $realPath);
                $fileName = $file->getClientOriginalName();
                $fileMime = $mediaTypes[0];

                $encryptedFileData = FileShredderService::encryptFileToDisk($realPath, $firstFileHash, null);
                $encryptedFileName = Crypt::encryptString($fileName);
                $encryptedFileMime = Crypt::encryptString($fileMime);
            }
        }

        // Determine expiry
        $destroyOnRead = false;
        $expiresAt     = null;

        match ($validated['expiration']) {
            'read' => $destroyOnRead = true,
            '1m'   => $expiresAt = now()->addMinute(),
            '1h'   => $expiresAt = now()->addHour(),
            '24h'  => $expiresAt = now()->addDay(),
            '7d'   => $expiresAt = now()->addDays(7),
            '30d'  => $expiresAt = now()->addDays(30),
        };

        // If destroy on read AND has expiry, we handle both, default: destroy on read only
        // Users can have both destroy_on_read and expires_at set (belt & suspenders)
        if ($validated['expiration'] !== 'read') {
            $destroyOnRead = false; // time-based expiry only
        }

        $senderName = !empty($validated['sender_name']) ? trim($validated['sender_name']) : null;

        $note = Note::create([
            'encrypted_content'   => $encryptedContent,
            'encrypted_gallery'   => $destroyOnRead ? PhotoGallery::create($filesToProcess, $mediaTypes, $derivedKey ?? null) : null,
            'sender_name'         => $senderName,
            'password_hash'       => $passwordHash,
            'expires_at'          => $expiresAt,
            'destroy_on_read'     => $destroyOnRead,
            'skip_confirm'        => $request->boolean('skip_confirm'),
            'encrypted_file_data' => $encryptedFileData,
            'encrypted_file_name' => $encryptedFileName,
            'encrypted_file_mime' => $encryptedFileMime,
            'file_hash'           => $firstFileHash ?? null,
            'file_size'           => isset($filesToProcess[0]) ? $filesToProcess[0]->getSize() : null,
        ]);

        if ($senderName) {
            cache()->put('note_sender_name_' . $note->url_token, $senderName, 86400 * 30);
        }

        // Cache sent timestamp for delivery receipts
        cache()->put('note_sent_' . $note->url_token, now()->toIso8601String(), 86400);
        $creatorId = $this->participantId($note->url_token);
        cache()->put('note_creator_' . $note->url_token, $creatorId, 86400 * 30);

        // Store additional files beyond the first as note messages
        $initExtraMsgIds = [];
        if (count($filesToProcess) > 1) {
            $encSenderName = $senderName ? Crypt::encryptString(trim($senderName)) : null;
            $sharedEncEmpty = isset($derivedKey) ? null : Crypt::encryptString('');

            for ($i = 1; $i < count($filesToProcess); $i++) {
                $file = $filesToProcess[$i];

                $realPath = $file->getRealPath();
                $fileHash = hash_file('sha256', $realPath);
                $storedMime = $mediaTypes[$i];

                if (isset($derivedKey)) {
                    $encFileData = FileShredderService::encryptFileToDisk($realPath, $fileHash, $derivedKey);

                    $nameIv = random_bytes(16);
                    $encName = openssl_encrypt($file->getClientOriginalName(), 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $nameIv);
                    $encFileName = base64_encode(base64_encode($nameIv) . '::' . base64_encode($encName));

                    $mimeIv = random_bytes(16);
                    $encMime = openssl_encrypt($storedMime, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $mimeIv);
                    $encFileMime = base64_encode(base64_encode($mimeIv) . '::' . base64_encode($encMime));

                    $emptyIv = random_bytes(16);
                    $encEmpty = openssl_encrypt('', 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $emptyIv);
                    $encContent = base64_encode(base64_encode($emptyIv) . '::' . base64_encode($encEmpty));
                } else {
                    $encFileData = FileShredderService::encryptFileToDisk($realPath, $fileHash, null);
                    $encFileName = Crypt::encryptString($file->getClientOriginalName());
                    $encFileMime = Crypt::encryptString($storedMime);
                    $encContent  = $sharedEncEmpty;
                }

                $msg = NoteMessage::create([
                    'note_id'                 => $note->id,
                    'sender_id'               => $creatorId,
                    'encrypted_sender_name'   => $encSenderName,
                    'encrypted_content'       => $encContent,
                    'encrypted_file_data'     => $encFileData,
                    'encrypted_file_name'     => $encFileName,
                    'encrypted_file_mime'     => $encFileMime,
                    'file_hash'               => $fileHash,
                    'file_size'               => $file->getSize(),
                ]);
                $initExtraMsgIds[] = $msg->id;
            }
            cache()->put('note_init_msg_ids_' . $note->url_token, $initExtraMsgIds, 86400 * 30);
        }

        // Store notification email separately (not directly linked by note id for privacy)
        // We'll store encrypted email in session only for the creator's session, not persisted
        // For the demo, we simply log it (in production, use a separate notifications table with hashed ref)
        if (!empty($validated['notify_email'])) {
            $encryptedEmail = Crypt::encryptString($validated['notify_email']);
            // Store in cache with note token as key (TTL matching note expiry or 30 days)
            $ttl = $expiresAt ? now()->diffInSeconds($expiresAt) : 2592000;
            cache()->put('note_notify_' . $note->url_token, $encryptedEmail, $ttl);
        }

        // Shorten link via Yink.in API if API key is configured
        $rawUrl = route('notes.show', ['token' => $note->url_token]);
        $shortUrl = null;
        if (config('services.yink.api_key')) {
            $title = !empty($senderName) ? "View Once Secret Note from {$senderName}" : 'View Once Secret Note';
            $customSlug = $request->input('custom_slug');
            $shortUrl = app(\App\Services\YinkLinkService::class)->shorten($rawUrl, $title, $customSlug);
            if ($shortUrl && $shortUrl !== $rawUrl) {
                cache()->put('note_short_url_' . $note->url_token, $shortUrl, 86400 * 30);
                $note->update(['short_url' => $shortUrl]);
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'token' => $note->url_token,
                'redirect_url' => route('notes.link', ['token' => $note->url_token]),
                'short_url' => $shortUrl ?: $rawUrl,
            ]);
        }

        return redirect()->route('notes.link', ['token' => $note->url_token]);
    }

    /**
     * Show the generated link page.
     */
    public function link(string $token)
    {
        $note = Note::where('url_token', $token)->first();
        $isDestroyed = false;
        $readAt = null;
        $deliveredAt = cache()->get('note_visited_' . $token);
        $sentAt = cache()->get('note_sent_' . $token);
        $isRead = false;

        if ($note) {
            if ($note->isExpired()) {
                FileShredderService::shredNoteAndAssociatedFiles($note, false);
                $isDestroyed = true;
                $isRead = true;
                $readAt = cache()->get('note_read_' . $token);
            } else {
                if (! $sentAt) {
                    $sentAt = $note->created_at ? $note->created_at->toIso8601String() : now()->toIso8601String();
                    cache()->put('note_sent_' . $token, $sentAt, 86400);
                }
                if (cache()->get('note_status_' . $token) === 'read') {
                    $isRead = true;
                    $readAt = cache()->get('note_read_' . $token);
                }
            }
        } else {
            $cachedStatus = cache()->get('note_status_' . $token);
            if ($cachedStatus === 'read' || $cachedStatus === 'manual_deleted') {
                $isDestroyed = true;
                $isRead = true;
                $readAt = cache()->get('note_read_' . $token);
            } else {
                abort(404);
            }
        }

        $shortUrl = cache()->get('note_short_url_' . $token);
        if (! $shortUrl && $note && $note->short_url) {
            $shortUrl = $note->short_url;
            cache()->put('note_short_url_' . $token, $shortUrl, 86400 * 30);
        }

        $senderName = ($note && $note->sender_name) ? $note->sender_name : cache()->get('note_sender_name_' . $token);

        if (! $shortUrl && $note && ! $note->isExpired() && config('services.yink.api_key')) {
            $rawUrl = route('notes.show', ['token' => $token]);
            $title = !empty($senderName) ? "View Once Secret Note from {$senderName}" : 'View Once Secret Note';
            $shortUrl = app(\App\Services\YinkLinkService::class)->shorten($rawUrl, $title);
            if ($shortUrl && $shortUrl !== $rawUrl) {
                cache()->put('note_short_url_' . $token, $shortUrl, 86400 * 30);
                $note->update(['short_url' => $shortUrl]);
            }
        }

        $url = $shortUrl ?: route('notes.show', ['token' => $token]);
        $creatorId = cache()->get('note_creator_' . $token, 'creator');

        $destroyOnRead = $note ? (bool)$note->destroy_on_read : true;

        return $this->secureResponse('notes.link', compact('url', 'token', 'isDestroyed', 'isRead', 'readAt', 'deliveredAt', 'sentAt', 'creatorId', 'senderName', 'destroyOnRead'));
    }

    /**
     * Show the warning / password prompt before revealing the note.
     */
    public function show(string $token)
    {
        $note = Note::where('url_token', $token)->first();

        if (! $note || $note->isExpired()) {
            if ($note && $note->isExpired()) {
                FileShredderService::shredNoteAndAssociatedFiles($note);
            }
            return $this->secureResponse('notes.destroyed');
        }

        // Detect common crawler user‑agents & pre-fetch headers to avoid premature self‑destruct
        $ua = request()->header('User-Agent', '');
        $botPatterns = [
            'bot', 'crawl', 'spider', 'preview', 'facebookexternalhit', 'twitterbot', 'slack',
            'whatsapp', 'telegram', 'discord', 'skype', 'linkedin', 'embedly', 'applebot',
            'google', 'yahoo', 'bing', 'threads', 'mastodon', 'curl', 'wget', 'python',
            'meta-externalagent', 'postman', 'tiktok', 'viber', 'line', 'google-inspectiontool'
        ];
        $isBot = false;
        foreach ($botPatterns as $p) {
            if (stripos($ua, $p) !== false) {
                $isBot = true;
                break;
            }
        }

        $isPrefetch = false;
        $purpose = request()->header('Purpose') ?? request()->header('Sec-Purpose') ?? request()->header('X-Purpose') ?? request()->header('Sec-Fetch-Dest') ?? '';
        if (stripos($purpose, 'prefetch') !== false || stripos(request()->header('X-Moz', ''), 'prefetch') !== false) {
            $isPrefetch = true;
        }

        $senderName = ($note && $note->sender_name) ? $note->sender_name : cache()->get('note_sender_name_' . $token);
        $attachmentCount = ($note && $note->encrypted_file_data ? 1 : 0) + ($note && $note->exists ? $note->messages()->whereNotNull('encrypted_file_data')->count() : 0);

        if ($isBot || $isPrefetch) {
            return $this->secureResponse($note->password_hash ? 'notes.password' : 'notes.warning', compact('token', 'note', 'senderName', 'attachmentCount'));
        }

        // Track that recipient has arrived at the link
        if (! cache()->has('note_visited_' . $token)) {
            cache()->put('note_visited_' . $token, now()->toIso8601String(), 86400);
        }

        // If password protected, check if session already has unlocked password
        if ($note->password_hash) {
            if (session()->has('note_key_'.$token)) {
                return $this->decryptAndDestroy($note, $token, Crypt::decryptString(session('note_key_'.$token)));
            }
            return $this->secureResponse('notes.password', compact('token', 'note', 'senderName', 'attachmentCount'));
        }

        // If note is configured to destroy on read and has already been read, destroy immediately
        if ($note->destroy_on_read && cache()->get('note_status_' . $token) === 'read') {
            if ($note->exists) {
                FileShredderService::shredNoteAndAssociatedFiles($note);
            }
            return $this->secureResponse('notes.destroyed');
        }

        // If explicit warning page requested (e.g. ?warn=1)
        if (request()->has('warn')) {
            return $this->secureResponse('notes.warning', compact('token', 'note', 'senderName', 'attachmentCount'));
        }

        // For View Once notes (destroy_on_read = true):
        // Show confirmation warning before revealing, unless skip_confirm is enabled
        if ($note->destroy_on_read) {
            if ($note->skip_confirm) {
                return $this->decryptAndDestroy($note, $token);
            }
            return $this->secureResponse('notes.warning', compact('token', 'note', 'senderName', 'attachmentCount'));
        }

        // For active time-based notes: automatically open the chat room
        return $this->decryptAndDestroy($note, $token);
    }

    /**
     * Process the note reveal (after warning click or password submit).
     */
    public function reveal(Request $request, string $token)
    {
        $note = Note::where('url_token', $token)->first();

        if (! $note || $note->isExpired()) {
            if ($note && $note->isExpired()) {
                FileShredderService::shredNoteAndAssociatedFiles($note);
            }
            return $this->secureResponse('notes.destroyed');
        }

        if ($note->password_hash && !$request->isMethod('post')) {
            return redirect()->route('notes.show', $token);
        }
        $password = $request->post('password');
        if ($request->isJson()) {
            $password = $request->json('password');
        }

        // Verify password if required
        if ($note->password_hash) {
            if (!is_string($password) || $password === '' || ! Hash::check($password, $note->password_hash)) {
                $attemptsKey = 'pwd_attempts_' . $token;
                $attempts = (int) cache()->get($attemptsKey, 0) + 1;
                cache()->put($attemptsKey, $attempts, 600); // 10 min window

                if ($attempts >= 3) {
                    cache()->forget($attemptsKey);
                    cache()->forget('note_notify_' . $token);
                    FileShredderService::shredNoteAndAssociatedFiles($note, false);
                    return redirect()->route('notes.show', $token)->withErrors(['brute_force' => 'Note self-destructed due to 3 incorrect password attempts.']);
                }

                $remaining = 3 - $attempts;
                return back()->withErrors(['password' => "Incorrect password. Note will self-destruct after {$remaining} more failed attempts."]);
            }
            // Clear attempts on success and retain only an encrypted key for timed chat
            cache()->forget('pwd_attempts_' . $token);
            $key = $this->deriveNotePasswordKey($note, $password);
            abort_unless($key, 403);
            if (!$note->destroy_on_read) {
                session()->put('note_key_'.$token, Crypt::encryptString($key));
            }
        }


        return $this->decryptAndDestroy($note, $token, $key ?? null);
    }

    /**
     * Decrypt a small metadata field (name/mime) using derived password key or Laravel Crypt.
     */
    private function decryptMetadataField(?string $encrypted, bool $isPasswordProtected, ?string $derivedKey, string $fallback): string
    {
        if (empty($encrypted)) {
            return $fallback;
        }

        if ($isPasswordProtected && $derivedKey) {
            try {
                $payload = base64_decode($encrypted, true);
                if ($payload !== false) {
                    $parts = explode('::', $payload, 2);
                    if (count($parts) === 2) {
                        [$ivB64, $encB64] = $parts;
                        $iv = base64_decode($ivB64, true);
                        $cipher = base64_decode($encB64, true);
                        if ($iv !== false && $cipher !== false && strlen($iv) === 16) {
                            $dec = openssl_decrypt($cipher, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $iv);
                            if ($dec !== false) {
                                return $dec;
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Fall back to Laravel Crypt (used by subsequent chat replies)
            }
        }

        try {
            return Crypt::decryptString($encrypted);
        } catch (\Throwable $e) {
            return $fallback;
        }
    }

    /**
     * Decrypt an attachment payload (data, name, mime) from either streaming v2 disk storage or legacy AES/Crypt records.
     */
    private function decryptFileRecord(?string $encData, ?string $encName, ?string $encMime, bool $isPasswordProtected, ?string $derivedKey, ?string $fileHash = null): ?array
    {
        if (empty($encData)) {
            return null;
        }

        $fileData = null;

        // Fast path: v2 streaming encrypted disk blob
        if (FileShredderService::isDiskMarker($encData)) {
            $fileData = FileShredderService::decryptFromDisk($encData, $fileHash, $derivedKey);
            if ($fileData === null) {
                Log::error('V2 disk file decryption failed for hash: ' . ($fileHash ?? 'unknown'));
                return null;
            }
            $fileName = $this->decryptMetadataField($encName, $isPasswordProtected, $derivedKey, 'attachment');
            $fileMime = $this->decryptMetadataField($encMime, $isPasswordProtected, $derivedKey, 'application/octet-stream');

            if (!MediaUpload::allowedName($fileName) || str_starts_with($fileMime, 'video/')) {
                return null;
            }
            $isDoc = str_ends_with($fileMime, '::is_doc');
            if ($isDoc) {
                $fileMime = substr($fileMime, 0, -8);
            }

            return [
                'name'        => $fileName,
                'mime'        => $fileMime,
                'is_document' => $isDoc,
                'size'        => strlen($fileData),
                'data'        => base64_encode($fileData),
            ];
        }

        $fileName = 'attachment';
        $fileMime = 'application/octet-stream';

        if ($isPasswordProtected && $derivedKey) {
            try {
                // Decrypt File Data
                $filePayload = base64_decode($encData);
                $fileParts   = explode('::', $filePayload, 2);
                if (count($fileParts) === 2) {
                    [$fileIvB64, $encFileB64] = $fileParts;
                    $fileDec = openssl_decrypt(base64_decode($encFileB64), 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, base64_decode($fileIvB64));
                    if ($fileDec !== false) {
                        $fileData = base64_decode($fileDec);
                    }
                }

                // Decrypt File Name & Mime
                $fileName = $this->decryptMetadataField($encName, true, $derivedKey, 'attachment');
                $fileMime = $this->decryptMetadataField($encMime, true, $derivedKey, 'application/octet-stream');
            } catch (\Throwable $e) {
                Log::warning('Password file decryption fallback: ' . $e->getMessage());
            }
        }

        // Fallback or non-password protected
        if ($fileData === null) {
            try {
                $fileData = base64_decode(Crypt::decryptString($encData));
                if ($encName) {
                    $fileName = Crypt::decryptString($encName);
                }
                if ($encMime) {
                    $fileMime = Crypt::decryptString($encMime);
                }
            } catch (\Throwable $e) {
                Log::error('Crypt file decryption failed: ' . $e->getMessage());
                return null;
            }
        }

        if ($fileData === null) {
            return null;
        }

        if (!MediaUpload::allowedName($fileName) || str_starts_with($fileMime, 'video/')) {
            return null;
        }
        $isDoc = str_ends_with($fileMime, '::is_doc');
        if ($isDoc) {
            $fileMime = substr($fileMime, 0, -8);
        }

        return [
            'name'        => $fileName,
            'mime'        => $fileMime,
            'is_document' => $isDoc,
            'size'        => strlen($fileData),
            'data'        => base64_encode($fileData),
        ];
    }

    /**
     * Derive the 32-byte key from a note's password salt header when available.
     */
    private function deriveNotePasswordKey(Note $note, ?string $password): ?string
    {
        if (!$note->password_hash || $password === null || $password === '' || empty($note->encrypted_content)) {
            return null;
        }
        $payload = base64_decode($note->encrypted_content, true);
        if ($payload === false) {
            return null;
        }
        $parts = explode('::', $payload, 3);
        if (count($parts) !== 3) {
            return null;
        }
        return hash_pbkdf2('sha256', $password, $parts[0], 100000, 32, true);
    }

    public function download(string $token, string $id)
    {
        $row = AttachmentDownloads::find($token, $id);
        [$name, $key, $mime] = array_pad(Crypt::decrypt($row->encrypted_context), 3, null);
        abort_unless(MediaUpload::allowedName($name), 404);
        $this->ensureUploadResources();
        if (FileShredderService::isDiskMarker($row->encrypted_file_data)) {
            $bytes = FileShredderService::decryptFromDisk($row->encrypted_file_data, $row->file_hash, $key);
        } else {
            // Older notes stored the ciphertext directly in the database.
            $file = $this->decryptFileRecord($row->encrypted_file_data, null, null, $key !== null, $key);
            $bytes = $file ? base64_decode($file['data'], true) : null;
        }
        abort_unless(is_string($bytes), 410);

        if (request()->boolean('preview')) {
            abort_unless(in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/bmp',
                'image/avif', 'audio/ogg', 'audio/webm', 'audio/mp4', 'audio/mpeg', 'audio/wav', 'audio/flac', 'audio/aac'], true), 404);

            return response($bytes, 200, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => "default-src 'none'; sandbox",
            ]);
        }

        return response()->streamDownload(static function () use ($bytes) {
            echo $bytes;
        }, basename(str_replace('\\', '/', $name)) ?: 'attachment', [
            'Content-Type' => 'application/octet-stream',
            'Content-Length' => strlen($bytes),
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function consumeOnce(Note $note, string $token, ?string $key): ?array
    {
        return DB::transaction(function () use ($note, $token, $key) {
            // Only one concurrent reveal may transfer ownership of these files.
            if (!Note::whereKey($note->id)->where('url_token', $token)->lockForUpdate()->first()) {
                return null;
            }
            $expires = now()->addMinutes(10)->startOfSecond();
            $files = [];
            $messages = $note->messages()->whereNotNull('encrypted_file_data')->get();
            $order = array_flip(cache()->get('note_init_msg_ids_'.$token, []));
            $records = $messages->sortBy(fn ($msg) => $order[$msg->id] ?? PHP_INT_MAX)->prepend($note);
            $previews = PhotoGallery::read($note->encrypted_gallery, $key);
            foreach ($records as $record) {
                if (!$record->encrypted_file_data) {
                    continue;
                }
                $name = $this->decryptMetadataField($record->encrypted_file_name, $key !== null, $key, 'attachment');
                $mime = $this->decryptMetadataField($record->encrypted_file_mime, $key !== null, $key, 'application/octet-stream');
                $url = AttachmentDownloads::register($record, $token, $name, $key, $expires, Str::before($mime, '::is_doc'));
                if (!MediaUpload::allowedName($name) || str_starts_with($mime, 'video/')) {
                    continue;
                }
                $files[] = [
                    'name' => $name,
                    'mime' => Str::before($mime, '::is_doc'),
                    'size' => $record->file_size,
                    'is_document' => false,
                    'thumbnail' => $previews[$record->file_hash] ?? null,
                    'url' => $url,
                ];
            }
            // The foreign key removes the initial messages. Only encrypted downloads remain.
            $note->delete();

            return [$files, $files ? $expires->timestamp : null];
        });
    }

    private function decryptAndDestroy(Note $note, string $token, ?string $derivedKey = null)
    {
        $this->ensureUploadResources();

        try {
            if ($note->password_hash && $derivedKey) {
                // Custom AES-256-CBC decryption
                $payload    = base64_decode($note->encrypted_content);
                $parts      = explode('::', $payload, 3);
                if (count($parts) !== 3) {
                    throw new \Exception('Invalid encrypted payload.');
                }
                [$salt, $ivB64, $encryptedB64] = $parts;
                $iv         = base64_decode($ivB64);
                $encrypted  = base64_decode($encryptedB64);
                $content    = openssl_decrypt($encrypted, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $iv);

                if ($content === false) {
                    throw new \Exception('Decryption failed.');
                }
            } else {
                $content = Crypt::decryptString($note->encrypted_content);
            }
        } catch (\Exception $e) {
            Log::error('Note decryption failed: ' . $e->getMessage());
            abort(500, 'Could not decrypt the note.');
        }

        $downloadExpires = null;
        $files = [];
        if ($note->destroy_on_read) {
            $result = $this->consumeOnce($note, $token, $derivedKey);
            if ($result === null) {
                return $this->secureResponse('notes.destroyed');
            }
            [$files, $downloadExpires] = $result;
            session()->forget('note_key_'.$token);
            foreach (['note_init_content_', 'note_init_file_', 'note_init_files_', 'note_init_msg_ids_'] as $prefix) {
                cache()->forget($prefix.$token);
            }
        }

        // Send notification email if registered
        $notifyKey = 'note_notify_' . $token;
        if (cache()->has($notifyKey)) {
            try {
                $recipientEmail = Crypt::decryptString(cache()->get($notifyKey));
                $appUrl  = url('/');
                $appName = config('app.name');
                $htmlBody = "
                    <div style='font-family:Arial,sans-serif;max-width:520px;margin:0 auto;background:#0a0a0f;color:#e2e8f0;padding:32px;border-radius:12px;border:1px solid rgba(255,255,255,0.08)'>
                        <div style='text-align:center;margin-bottom:24px'>
                            <div style='display:inline-block;background:linear-gradient(135deg,#7c3aed,#a855f7);padding:12px;border-radius:12px'>
                                <span style='font-size:28px'>🔒</span>
                            </div>
                        </div>
                        <h2 style='color:#ffffff;text-align:center;margin:0 0 8px'>Note Destroyed</h2>
                        <p style='color:#94a3b8;text-align:center;margin:0 0 24px;font-size:14px'>Your self-destructing note has been read and permanently deleted.</p>
                        <div style='background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:16px;margin-bottom:24px'>
                            <p style='color:#fca5a5;margin:0;font-size:13px;text-align:center'>
                                View Once attachments remain available to the reader for up to 10 minutes.
                            </p>
                        </div>
                        <p style='color:#64748b;font-size:12px;text-align:center'>
                            This notification was sent because you requested it when creating the note on <a href='{$appUrl}' style='color:#a78bfa'>{$appName}</a>.
                        </p>
                    </div>
                ";

                Mail::html($htmlBody, function ($msg) use ($recipientEmail, $appName) {
                    $msg->to($recipientEmail)
                        ->from(config('mail.from.address'), config('mail.from.name'))
                        ->subject("🔥 Your {$appName} note has been read and destroyed");
                });

                Log::info("Destruction notification sent to: {$recipientEmail}");
                cache()->forget($notifyKey);
            } catch (\Exception $e) {
                Log::error('Notification email failed: ' . $e->getMessage());
            }
        }

        $file = $files[0] ?? null;

        // Timed conversations retain their existing inline media previews.
        if (!$note->destroy_on_read && empty($files)) {
            if ($note->encrypted_file_data) {
                $primaryFile = $this->decryptFileRecord(
                    $note->encrypted_file_data,
                    $note->encrypted_file_name,
                    $note->encrypted_file_mime,
                    (bool)$note->password_hash,
                    $derivedKey ?? null,
                    $note->file_hash
                );
                if ($primaryFile) {
                    $files[] = $primaryFile;
                    $file = $primaryFile;
                }
            }

            if ($note->exists) {
                $initMsgIds = cache()->get('note_init_msg_ids_' . $token, []);
                $extraQuery = $note->messages()->whereNotNull('encrypted_file_data');
                if (!empty($initMsgIds)) {
                    $extraMap = $extraQuery->whereIn('id', $initMsgIds)->get()->keyBy('id');
                    $extraMessages = [];
                    foreach ($initMsgIds as $mid) {
                        if (isset($extraMap[$mid])) {
                            $extraMessages[] = $extraMap[$mid];
                        }
                    }
                } else {
                    $extraMessages = $extraQuery->orderBy('created_at', 'asc')->get();
                }

                foreach ($extraMessages as $extraMsg) {
                    $extraDecrypted = $this->decryptFileRecord(
                        $extraMsg->encrypted_file_data,
                        $extraMsg->encrypted_file_name,
                        $extraMsg->encrypted_file_mime,
                        (bool)$note->password_hash,
                        $derivedKey ?? null,
                        $extraMsg->file_hash
                    );
                    if ($extraDecrypted) {
                        $files[] = $extraDecrypted;
                    }
                }
            }

            if (!empty($files)) {
                $file = $files[0] ?? null;
            }
        }

        $isDestroyed = (bool) $note->destroy_on_read;
        if (!$isDestroyed && !$note->expires_at) {
            $note->update(['expires_at' => now()->addHour()]);
        }

        // Record real-time read & active state in cache
        if ($downloadExpires) {
            cache()->put('note_download_deadline_'.$token, $downloadExpires, 600);
        }
        cache()->put('note_status_' . $token, 'read', 86400);
        cache()->put('note_read_' . $token, now()->toIso8601String(), 86400);

        // Mark creator's unread messages as read when recipient reveals the note
        $creatorId = cache()->get('note_creator_' . $token, 'creator');
        if ($note->exists && $this->participantId($token) !== $creatorId) {
            $note->messages()
                ->where('sender_id', $creatorId)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $senderName = ($note && $note->sender_name) ? $note->sender_name : cache()->get('note_sender_name_' . $token);

        if (request()->wantsJson() || request()->ajax()) {
            $remainingSeconds = ($note->exists && $note->expires_at) ? max(0, now()->diffInSeconds($note->expires_at, false)) : null;

            return response()->json([
                'success'           => true,
                'content'           => $content,
                'file'              => $file,
                'files'             => $files,
                'token'             => $token,
                'sender_name'       => $senderName,
                'isDestroyed'       => $isDestroyed,
                'download_expires_at' => $downloadExpires,
                'expires_at'        => ($note->exists && $note->expires_at) ? $note->expires_at->toIso8601String() : null,
                'remaining_seconds' => $remainingSeconds,
            ])->header('Cache-Control', 'private, no-store');
        }

        return $this->secureResponse('notes.show', [
            'downloadExpires' => $downloadExpires,
            'content'     => $content,
            'note'        => $note,
            'file'        => $file,
            'files'       => $files,
            'token'       => $token,
            'creatorId'   => $creatorId,
            'participantId' => $this->participantId($token),
            'isDestroyed' => $isDestroyed,
            'senderName'  => $senderName,
        ]);
    }

    /**
     * Manually destroy a note (creator's option).
     */
    public function destroy(string $token)
    {
        $note = Note::where('url_token', $token)->first();
        abort_if($note?->password_hash && !session()->has('note_key_'.$token), 403);
        abort_if($note && $this->participantId($token) !== cache()->get('note_creator_'.$token), 403);
        AttachmentDownloads::purge($token);
        if ($note) {
            FileShredderService::shredNoteAndAssociatedFiles($note);
        }

        cache()->forget('note_init_content_' . $token);
        cache()->forget('note_init_file_' . $token);
        cache()->forget('note_init_files_' . $token);
        cache()->forget('note_init_msg_ids_' . $token);
        session()->forget('note_key_' . $token);

        cache()->put('note_status_' . $token, 'manual_deleted', 86400);
        cache()->put('note_deleted_at_' . $token, now()->toIso8601String(), 86400);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'status' => 'deleted']);
        }

        return $this->secureResponse('notes.destroyed', ['manual' => true]);
    }

    /**
     * Get real-time status of note for live WhatsApp delivery and read receipts.
     */
    public function status(string $token)
    {
        $status    = cache()->get('note_status_' . $token);
        $sentAt    = cache()->get('note_sent_' . $token);
        $visitedAt = cache()->get('note_visited_' . $token);
        $readAt    = cache()->get('note_read_' . $token);

        if ($status === 'read') {
            return response()->json([
                'status'         => 'read',
                'sent_at'        => $sentAt,
                'sent_time'      => $this->formatWhatsAppTime($sentAt),
                'delivered_at'   => $visitedAt,
                'delivered_time' => $this->formatWhatsAppTime($visitedAt) ?? $this->formatWhatsAppTime($readAt),
                'read_at'        => $readAt,
                'read_time'      => $this->formatWhatsAppTime($readAt),
                'time_text'      => $this->formatWhatsAppTime($readAt, false) ?? now()->format('g:i A'),
                'message'        => cache()->has('note_download_deadline_'.$token) ? 'Read. Link closed.' : 'Read & permanently destroyed',
            ]);
        }

        if ($status === 'manual_deleted') {
            return response()->json([
                'status'  => 'deleted',
                'message' => 'Deleted by creator',
            ]);
        }

        $note = Note::where('url_token', $token)->first();

        if (! $note || $note->isExpired()) {
            if ($note && $note->isExpired()) {
                FileShredderService::shredNoteAndAssociatedFiles($note, false);
            }
            return response()->json([
                'status'         => 'read',
                'sent_at'        => $sentAt,
                'sent_time'      => $this->formatWhatsAppTime($sentAt),
                'delivered_at'   => $visitedAt,
                'delivered_time' => $this->formatWhatsAppTime($visitedAt) ?? $this->formatWhatsAppTime(now()->toIso8601String()),
                'read_at'        => $readAt ?? now()->toIso8601String(),
                'read_time'      => $this->formatWhatsAppTime($readAt ?? now()->toIso8601String()),
                'time_text'      => $this->formatWhatsAppTime($readAt, false) ?? now()->format('g:i A'),
                'message'        => 'Destroyed',
            ]);
        }

        $isVisited = cache()->has('note_visited_' . $token);

        return response()->json([
            'status'         => $isVisited ? 'visited' : 'waiting',
            'sent_at'        => $sentAt,
            'sent_time'      => $this->formatWhatsAppTime($sentAt),
            'delivered_at'   => $visitedAt,
            'delivered_time' => $this->formatWhatsAppTime($visitedAt),
            'read_at'        => null,
            'read_time'      => null,
            'time_text'      => $this->formatWhatsAppTime($visitedAt ?? $sentAt, false) ?? now()->format('g:i A'),
            'message'        => $isVisited ? 'Recipient opened the link' : 'Waiting for recipient',
        ]);
    }

    /**
     * Format a timestamp into authentic WhatsApp display style (e.g., Today, 11:28 PM).
     */
    private function formatWhatsAppTime(?string $iso, bool $withDay = true): ?string
    {
        if (! $iso) {
            return null;
        }

        try {
            $dt = \Carbon\Carbon::parse($iso);
            $timePart = $dt->format('g:i A'); // 11:28 PM

            if (! $withDay) {
                return $timePart;
            }

            if ($dt->isToday()) {
                return 'Today, ' . $timePart;
            } elseif ($dt->isYesterday()) {
                return 'Yesterday, ' . $timePart;
            }

            return $dt->format('d/m/Y, ') . $timePart;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get all chat messages for this note link.
     */
    public function getMessages(Request $request, string $token)
    {
        $note = Note::where('url_token', $token)->first();
        abort_if($note?->password_hash && !session()->has('note_key_'.$token), 403);
        abort_if($note?->destroy_on_read, 404);

        if (! $note || $note->isExpired()) {
            if ($note && $note->isExpired()) {
                FileShredderService::shredNoteAndAssociatedFiles($note, false);
            }
            return response()->json([
                'status'    => 'destroyed',
                'messages'  => [],
            ], 404);
        }

        $knownFileIds = array_flip(array_filter(array_map('trim', explode(',', (string) $request->input('known_file_ids', '')))));
        $initMsgIdKey = 'msg_init_' . $note->id;
        $initFilesKnown = isset($knownFileIds[$initMsgIdKey]);

        $derivedKey = $note->password_hash ? Crypt::decryptString(session('note_key_'.$token)) : null;

        // Decrypt initial message
        try {
            if ($note->password_hash) {
                if ($derivedKey) {
                    $payload    = base64_decode($note->encrypted_content);
                    $parts      = explode('::', $payload, 3);
                    if (count($parts) === 3) {
                        [$salt, $ivB64, $encryptedB64] = $parts;
                        $iv         = base64_decode($ivB64);
                        $encrypted  = base64_decode($encryptedB64);
                        $initialContent = openssl_decrypt($encrypted, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $iv);
                    } else {
                        $initialContent = '';
                    }
                } else {
                    $initialContent = '🔒 [Password Protected Message]';
                }
            } else {
                $initialContent = Crypt::decryptString($note->encrypted_content);
            }
        } catch (\Exception $e) {
            $initialContent = '';
        }

        $creatorId = cache()->get('note_creator_' . $token, 'creator');

        $initialFiles = [];
        $initialFile = null;
        $initDeleted = (bool) cache()->get('note_init_deleted_' . $token, false);

        if (!$initDeleted && !$initFilesKnown) {
            if ($note->encrypted_file_data) {
                $this->ensureUploadResources();
                $firstFile = $this->decryptFileRecord(
                    $note->encrypted_file_data,
                    $note->encrypted_file_name,
                    $note->encrypted_file_mime,
                    (bool)$note->password_hash,
                    $derivedKey,
                    $note->file_hash
                );
                if ($firstFile) {
                    $initialFiles[] = $firstFile;
                    $initialFile = $firstFile;
                }

                // Also check initial messages
                $initMsgIds = cache()->get('note_init_msg_ids_' . $token, []);
                $extraQuery = $note->messages()->whereNotNull('encrypted_file_data');
                if (!empty($initMsgIds)) {
                    $extraMessages = $extraQuery->whereIn('id', $initMsgIds)->get();
                } else {
                    $extraMessages = $extraQuery->where('sender_id', $creatorId)->get();
                }
                foreach ($extraMessages as $extraMsg) {
                    $extraDecrypted = $this->decryptFileRecord(
                        $extraMsg->encrypted_file_data,
                        $extraMsg->encrypted_file_name,
                        $extraMsg->encrypted_file_mime,
                        (bool)$note->password_hash,
                        $derivedKey,
                        $extraMsg->file_hash
                    );
                    if ($extraDecrypted) {
                        $initialFiles[] = $extraDecrypted;
                    }
                }

                if (!empty($initialFiles)) {
                    $initialFile = $initialFiles[0] ?? null;
                }
            }
        }

        $clientId = $this->participantId($token);
        $creatorName = ($note && $note->sender_name) ? $note->sender_name : (cache()->get('note_sender_name_' . $token) ?? 'Creator');

        // Mark messages as read only when another participant is in the chat
        if ($clientId) {
            // Register client nickname if provided
            if ($request->filled('client_name') && is_string($request->input('client_name'))) {
                $clientName = mb_substr(trim($request->input('client_name')), 0, 100);
                cache()->put('note_participant_' . $token . '_' . $clientId, $clientName, 86400);
                if ($clientId !== $creatorId) {
                    cache()->put('note_recipient_name_' . $token, $clientName, 86400);
                }
            }

            // Keep active presence timestamp for this client
            cache()->put('note_active_' . $token . '_' . $clientId, now()->timestamp, 15);

            // Mark unread messages sent by the other party as read
            $note->messages()
                ->where('sender_id', '!=', $clientId)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            // If recipient opens/views chat for time-based notes, mark initial message as read
            if ($clientId !== $creatorId && ! $note->destroy_on_read) {
                cache()->put('note_status_' . $token, 'read', 86400);
                if (! cache()->has('note_read_' . $token)) {
                    cache()->put('note_read_' . $token, now()->toIso8601String(), 86400);
                }
            }
        }

        $recipientName = cache()->get('note_recipient_name_' . $token);

        $isInitRead = cache()->get('note_status_' . $token) === 'read';
        $initReadAt = cache()->get('note_read_' . $token);
        $initReaction = cache()->get('note_init_reaction_' . $token);

        $messages = [
            [
                'id'             => $initMsgIdKey,
                'sender_id'      => $creatorId,
                'sender_name'    => $creatorName,
                'is_initial'     => true,
                'is_read'        => $isInitRead,
                'read_at'        => $initReadAt,
                'content'        => $initDeleted ? 'This message was deleted' : $initialContent,
                'file'           => $initDeleted ? null : $initialFile,
                'files'          => $initDeleted ? [] : $initialFiles,
                'file_unchanged' => (!$initDeleted && $initFilesKnown),
                'reaction'       => $initReaction,
                'is_deleted'     => $initDeleted,
                'created_at'     => $note->created_at ? $note->created_at->format('H:i') : now()->format('H:i'),
                'created_at_raw' => $note->created_at ? $note->created_at->toIso8601String() : now()->toIso8601String(),
            ]
        ];

        // Fetch subsequent messages from note_messages table (including soft deleted)
        $noteMessages = $note->messages()->withTrashed()->get();
        $initMsgIds = cache()->get('note_init_msg_ids_' . $token, []);
        foreach ($noteMessages as $msg) {
            if (in_array($msg->id, $initMsgIds)) {
                continue; // Skip initial creation attachments because they are bundled into msg_init
            }
            $msgIdStr = (string) $msg->id;
            $isDeleted = $msg->trashed();
            $decrypted = '';
            if (! $isDeleted) {
                try {
                    $decrypted = Crypt::decryptString($msg->encrypted_content);
                } catch (\Exception $e) {
                    $decrypted = '';
                }
            } else {
                $decrypted = 'This message was deleted';
            }

            $fileData = null;
            $fileUnchanged = false;
            if (! $isDeleted && $msg->encrypted_file_data) {
                if (isset($knownFileIds[$msgIdStr])) {
                    $fileUnchanged = true;
                } else {
                    $this->ensureUploadResources();
                    $fileData = $this->decryptFileRecord(
                        $msg->encrypted_file_data,
                        $msg->encrypted_file_name,
                        $msg->encrypted_file_mime,
                        (bool)$note->password_hash,
                        $derivedKey,
                        $msg->file_hash
                    );
                }
            }

            $replyData = null;
            if ($msg->reply_to_id) {
                try {
                    $replyData = [
                        'id'      => $msg->reply_to_id,
                        'sender'  => $msg->encrypted_reply_sender ? Crypt::decryptString($msg->encrypted_reply_sender) : '',
                        'snippet' => $msg->encrypted_reply_snippet ? Crypt::decryptString($msg->encrypted_reply_snippet) : '',
                    ];
                } catch (\Exception $e) {}
            }

            $msgSenderName = null;
            if ($msg->encrypted_sender_name) {
                try {
                    $msgSenderName = Crypt::decryptString($msg->encrypted_sender_name);
                } catch (\Exception $e) {}
            }
            if (! $msgSenderName) {
                $msgSenderName = cache()->get('note_participant_' . $token . '_' . $msg->sender_id);
            }
            if (! $msgSenderName) {
                $msgSenderName = ($msg->sender_id === $creatorId) ? $creatorName : ($recipientName ?? 'Recipient');
            }

            $messages[] = [
                'id'             => $msgIdStr,
                'sender_id'      => $msg->sender_id,
                'sender_name'    => $msgSenderName,
                'is_initial'     => false,
                'is_read'        => ! empty($msg->read_at),
                'read_at'        => $msg->read_at ? $msg->read_at->toIso8601String() : null,
                'content'        => $decrypted,
                'file'           => $fileData,
                'file_unchanged' => $fileUnchanged,
                'reply'          => $replyData,
                'reply_to_id'    => $msg->reply_to_id,
                'reply_sender'   => $replyData ? $replyData['sender'] : null,
                'reply_snippet'  => $replyData ? $replyData['snippet'] : null,
                'reaction'       => $msg->reaction,
                'is_deleted'     => $isDeleted,
                'created_at'     => $msg->created_at ? $msg->created_at->format('H:i') : now()->format('H:i'),
                'created_at_raw' => $msg->created_at ? $msg->created_at->toIso8601String() : now()->toIso8601String(),
            ];
        }

        $remainingSeconds = $note->expires_at ? max(0, now()->diffInSeconds($note->expires_at, false)) : null;

        $typingData = cache()->get('note_typing_' . $token);
        $isTyping = false;
        if ($typingData && (! $clientId || $typingData['sender_id'] !== $clientId)) {
            if (now()->timestamp - $typingData['time'] <= 3) {
                $isTyping = true;
            }
        }

        return response()->json([
            'status'            => 'active',
            'token'             => $token,
            'creator_id'        => $creatorId,
            'creator_name'      => $creatorName,
            'recipient_name'    => $recipientName,
            'messages'          => $messages,
            'is_typing'         => $isTyping,
            'remaining_seconds' => $remainingSeconds,
            'expires_at'        => $note->expires_at ? $note->expires_at->toIso8601String() : null,
        ]);
    }

    /**
     * Broadcast typing state for real-time WhatsApp indicator.
     */
    public function updateTyping(Request $request, string $token)
    {
        $note = Note::where('url_token', $token)->first();
        abort_if($note?->destroy_on_read, 404);
        abort_if($note?->password_hash && !session()->has('note_key_'.$token), 403);
        if (! $note || $note->isExpired()) {
            if ($note && $note->isExpired()) {
                FileShredderService::shredNoteAndAssociatedFiles($note, false);
            }
            return response()->json(['status' => 'destroyed'], 404);
        }

        $senderId = $this->participantId($token);
        $isTyping = (bool) $request->input('typing', true);

        if ($senderId) {
            if ($isTyping) {
                cache()->put('note_typing_' . $token, [
                    'sender_id' => $senderId,
                    'time'      => now()->timestamp,
                ], 4);
            } else {
                $current = cache()->get('note_typing_' . $token);
                if ($current && $current['sender_id'] === $senderId) {
                    cache()->forget('note_typing_' . $token);
                }
            }
        }

        return response()->json(['success' => true]);
    }

    /**
     * Send a new chat message in the conversation.
     */
    public function sendMessage(Request $request, string $token)
    {
        $note = Note::where('url_token', $token)->first();
        abort_if($note?->password_hash && !session()->has('note_key_'.$token), 403);
        abort_if($note?->destroy_on_read, 404);

        if (! $note || $note->isExpired()) {
            if ($note && $note->isExpired()) {
                FileShredderService::shredNoteAndAssociatedFiles($note, false);
            }
            return response()->json([
                'status'  => 'destroyed',
                'message' => 'This chat has been deleted or expired.',
            ], 404);
        }

        $hasAttachment = $this->hasMediaUpload($request);
        $request->validate([
            'content'          => $hasAttachment ? 'nullable|string|max:100000' : 'required|string|max:100000',
            'attachment'       => 'prohibits:attachments|nullable|file|max:16384',
            'attachments'      => $this->attachmentRules($request),
            'attachments.*'    => 'file|max:16384',
            'sender_name'      => 'nullable|string|max:100',
            'reply_to_id'      => 'nullable|string|max:64',
            'reply_to_sender'  => 'nullable|string|max:64',
            'reply_to_snippet' => 'nullable|string|max:500',
        ], [
            'content.required'       => 'Please enter a message or attach a file.',
            'attachment.max'         => 'The attachment may not be greater than 16 MB.',
            'attachment.uploaded'    => 'The attachment failed to upload (exceeded server upload limits).',
            'attachments.size'       => 'Some files did not reach the server. Try sending fewer attachments.',
            'attachments.max'        => 'You can select up to 30 attachments at once.',
            'attachments.*.max'      => 'Each attachment may not be greater than 16 MB.',
            'attachments.*.uploaded' => 'The attachment failed to upload (exceeded server upload limits).',
        ], [
            'attachments.*'          => 'attachment',
            'attachment'             => 'attachment',
        ]);

        $filesToProcess = [];
        if ($request->hasFile('attachments')) {
            $filesToProcess = array_values($request->file('attachments'));
        } elseif ($request->hasFile('attachment')) {
            $filesToProcess = [$request->file('attachment')];
        }

        if ($hasAttachment) {
            $this->ensureUploadResources();
        }

        $mediaTypes = MediaUpload::types($filesToProcess);

        $senderId = $this->participantId($token);
        $senderName = $request->input('sender_name');
        $encSenderName = $senderName ? Crypt::encryptString(trim($senderName)) : null;

        $creatorId = cache()->get('note_creator_' . $token, 'creator');
        if ($senderName) {
            cache()->put('note_participant_' . $token . '_' . $senderId, trim($senderName), 86400);
            if ($senderId !== $creatorId) {
                cache()->put('note_recipient_name_' . $token, trim($senderName), 86400);
            }
        }

        $content = $request->input('content', '');
        $replyToId = $request->input('reply_to_id');
        $encReplySender = null;
        $encReplySnippet = null;
        $replyInfo = null;

        if ($replyToId) {
            $rawSender = $request->input('reply_to_sender', '');
            $rawSnippet = $request->input('reply_to_snippet', '');
            $encReplySender = Crypt::encryptString($rawSender);
            $encReplySnippet = Crypt::encryptString($rawSnippet);
            $replyInfo = [
                'id'      => $replyToId,
                'sender'  => $rawSender,
                'snippet' => $rawSnippet,
            ];
        }

        $createdMessages = [];


        if (count($filesToProcess) > 0) {
            $sharedEncEmpty = Crypt::encryptString('');
            foreach ($filesToProcess as $index => $file) {

                $realPath = $file->getRealPath();
                $fileHash = hash_file('sha256', $realPath);
                $encFileData = FileShredderService::encryptFileToDisk($realPath, $fileHash, null);
                $clientMime = $mediaTypes[$index];
                $encFileName = Crypt::encryptString($file->getClientOriginalName());
                $storedMime = $clientMime;
                $encFileMime = Crypt::encryptString($storedMime);

                $raw = file_get_contents($realPath);
                $fileInfo = [
                    'name'        => $file->getClientOriginalName(),
                    'mime'        => $clientMime,
                    'is_document' => false,
                    'size'        => strlen($raw),
                    'data'        => base64_encode($raw),
                ];
                unset($raw);

                // Text caption and reply are attached to the first file
                $itemContent = ($index === 0) ? $content : '';
                $itemEncContent = ($index === 0 && $itemContent !== '') ? Crypt::encryptString($itemContent) : $sharedEncEmpty;
                $itemReplyId = ($index === 0) ? $replyToId : null;
                $itemEncReplySender = ($index === 0) ? $encReplySender : null;
                $itemEncReplySnippet = ($index === 0) ? $encReplySnippet : null;
                $itemReplyInfo = ($index === 0) ? $replyInfo : null;

                $noteMsg = NoteMessage::create([
                    'note_id'                 => $note->id,
                    'sender_id'               => $senderId,
                    'encrypted_sender_name'   => $encSenderName,
                    'encrypted_content'       => $itemEncContent,
                    'encrypted_file_data'     => $encFileData,
                    'encrypted_file_name'     => $encFileName,
                    'encrypted_file_mime'     => $encFileMime,
                    'reply_to_id'             => $itemReplyId,
                    'encrypted_reply_sender'  => $itemEncReplySender,
                    'encrypted_reply_snippet' => $itemEncReplySnippet,
                    'file_hash'               => $fileHash,
                ]);

                $createdMessages[] = [
                    'id'             => (string) $noteMsg->id,
                    'sender_id'      => $senderId,
                    'sender_name'    => $senderName,
                    'is_read'        => false,
                    'content'        => $itemContent,
                    'file'           => $fileInfo,
                    'reply'          => $itemReplyInfo,
                    'reply_to_id'    => $itemReplyId,
                    'reply_sender'   => $itemReplyInfo ? $itemReplyInfo['sender'] : null,
                    'reply_snippet'  => $itemReplyInfo ? $itemReplyInfo['snippet'] : null,
                    'created_at'     => now()->format('H:i'),
                    'created_at_raw' => now()->toIso8601String(),
                ];
            }
        } else {
            // Text-only message
            $encContent = Crypt::encryptString($content);
            $noteMsg = NoteMessage::create([
                'note_id'                 => $note->id,
                'sender_id'               => $senderId,
                'encrypted_sender_name'   => $encSenderName,
                'encrypted_content'       => $encContent,
                'encrypted_file_data'     => null,
                'encrypted_file_name'     => null,
                'encrypted_file_mime'     => null,
                'reply_to_id'             => $replyToId,
                'encrypted_reply_sender'  => $encReplySender,
                'encrypted_reply_snippet' => $encReplySnippet,
            ]);

            $createdMessages[] = [
                'id'             => (string) $noteMsg->id,
                'sender_id'      => $senderId,
                'sender_name'    => $senderName,
                'is_read'        => false,
                'content'        => $content,
                'file'           => null,
                'reply'          => $replyInfo,
                'reply_to_id'    => $replyToId,
                'reply_sender'   => $replyInfo ? $replyInfo['sender'] : null,
                'reply_snippet'  => $replyInfo ? $replyInfo['snippet'] : null,
                'created_at'     => now()->format('H:i'),
                'created_at_raw' => now()->toIso8601String(),
            ];
        }

        // Update read receipt and activity cache
        cache()->put('note_last_message_' . $token, now()->toIso8601String(), 86400);
        // Clear typing indicator on message sent
        cache()->forget('note_typing_' . $token);

        return response()->json([
            'success'  => true,
            'message'  => $createdMessages[0],
            'messages' => $createdMessages,
        ]);
    }

    /**
     * Delete an individual message (Delete for Everyone).
     */
    public function deleteMessage(Request $request, string $token, string $messageId)
    {
        $note = Note::where('url_token', $token)->first();
        abort_if($note?->destroy_on_read, 404);
        abort_if($note?->password_hash && !session()->has('note_key_'.$token), 403);

        if (! $note || $note->isExpired()) {
            return response()->json(['status' => 'destroyed'], 404);
        }

        $senderId = $this->participantId($token);
        $creatorId = cache()->get('note_creator_' . $token, 'creator');

        if ($messageId === 'msg_init_' . $note->id || $messageId === 'msg_init_note') {
            // Only creator can delete initial message for everyone
            if ($senderId !== $creatorId) {
                return response()->json(['error' => 'Unauthorized to delete this message.'], 403);
            }

            // Clear encrypted content on disk & shred attachment if unassociated
            $initHash = $note->file_hash ?? (!empty($note->encrypted_file_data) ? hash('sha256', $note->encrypted_file_data) : null);
            if ($initHash && !FileShredderService::hasOtherActiveAssociation($initHash, $note->id)) {
                FileShredderService::shredFileOnDisk(FileShredderService::getFilePath($initHash));
            }

            $note->update([
                'encrypted_content'   => Crypt::encryptString(''),
                'encrypted_file_data' => null,
                'encrypted_file_name' => null,
                'encrypted_file_mime' => null,
                'file_hash'           => null,
            ]);
            cache()->put('note_init_deleted_' . $token, true, 86400);

            return response()->json([
                'success'    => true,
                'id'         => $messageId,
                'is_deleted' => true,
            ]);
        }

        $msg = $note->messages()->withTrashed()->where('id', $messageId)->first();

        if (! $msg) {
            return response()->json(['error' => 'Message not found.'], 404);
        }

        // Must be the message author or the note creator
        if ($msg->sender_id !== $senderId && $senderId !== $creatorId) {
            return response()->json(['error' => 'Unauthorized to delete this message.'], 403);
        }

        // Prevent data retention on disk & shred attachment if unassociated
        FileShredderService::shredMessageAttachment($msg);
        $msg->encrypted_content   = Crypt::encryptString('');
        $msg->encrypted_file_data = null;
        $msg->encrypted_file_name = null;
        $msg->encrypted_file_mime = null;
        $msg->file_hash           = null;
        $msg->save();
        $msg->delete(); // Soft delete

        return response()->json([
            'success'    => true,
            'id'         => $messageId,
            'is_deleted' => true,
        ]);
    }

    /**
     * React to an individual message with an emoji.
     */
    public function reactMessage(Request $request, string $token, string $messageId)
    {
        $note = Note::where('url_token', $token)->first();
        abort_if($note?->destroy_on_read, 404);
        abort_if($note?->password_hash && !session()->has('note_key_'.$token), 403);

        if (! $note || $note->isExpired()) {
            return response()->json(['status' => 'destroyed'], 404);
        }

        $reaction = $request->input('reaction');
        if ($reaction !== null) {
            $reaction = mb_substr(trim((string) $reaction), 0, 16);
            if ($reaction === '') {
                $reaction = null;
            }
        }

        if ($messageId === 'msg_init_' . $note->id) {
            $current = cache()->get('note_init_reaction_' . $token);
            if ($current === $reaction) {
                cache()->forget('note_init_reaction_' . $token);
                $reaction = null;
            } else {
                cache()->put('note_init_reaction_' . $token, $reaction, 86400);
            }

            return response()->json([
                'success'  => true,
                'id'       => $messageId,
                'reaction' => $reaction,
            ]);
        }

        $msg = $note->messages()->withTrashed()->where('id', $messageId)->first();

        if (! $msg) {
            return response()->json(['error' => 'Message not found.'], 404);
        }

        if ($msg->reaction === $reaction) {
            $msg->reaction = null;
            $reaction = null;
        } else {
            $msg->reaction = $reaction;
        }
        $msg->save();

        return response()->json([
            'success'  => true,
            'id'       => $messageId,
            'reaction' => $reaction,
        ]);
    }

    /**
     * Return a view response with security and anti-cache headers.
     */
    private function secureResponse($view, array $data = [])
    {
        return response(view($view, $data))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    // A room-specific pseudonym belongs to the server session, never to a form field.
    private function participantId(string $token): string
    {
        return session()->remember('participant_'.hash('sha256', $token), fn () => Str::random(40));
    }

    private function hasMediaUpload(Request $request): bool
    {
        if (array_diff(array_keys($request->allFiles()), ['attachment', 'attachments'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['attachments' => 'Unexpected file field.']);
        }

        return $request->hasFile('attachment') || $request->hasFile('attachments');
    }

    private function attachmentRules(Request $request): array
    {
        // PHP may silently discard files beyond max_file_uploads.
        return $request->has('attachment_count')
            ? ['required', 'array', 'max:30', 'size:'.$request->integer('attachment_count')]
            : ['nullable', 'array', 'max:30'];
    }
}
