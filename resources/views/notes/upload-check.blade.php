        const voiceRecordings = new WeakSet();

        function attachmentKind(file) {
            const ext = file.name.split('.').pop().toLowerCase();
            if (/^(jpg|jpeg|png|gif|webp|bmp|avif|heic|heif)$/.test(ext) && (!file.type || file.type.startsWith('image/'))) return 'image';
            if (voiceRecordings.has(file)) return 'audio';
            return null;
        }

        function uploadError(files) {
            if (files.some(file => !attachmentKind(file))) return 'Choose an image or use the microphone to record a voice note.';
            const maxCount = {{ min(30, (int) ini_get('max_file_uploads')) }};
            const postLimit = {{ ini_parse_quantity(ini_get('post_max_size')) }};
            if (files.length > maxCount) {
                return `This server accepts up to ${maxCount} attachments per send. Remove some files and try again.`;
            }
            if (files.reduce((total, file) => total + file.size, 0) > {{ \App\Services\MediaUpload::MAX_BATCH_BYTES }}) return 'Send no more than 64 MB at a time.';
            // Leave room for message text, form fields and multipart boundaries.
            const budget = postLimit - Math.min(524288, postLimit * 0.1);
            if (postLimit > 0 && files.reduce((sum, file) => sum + file.size, 0) > budget) {
                return `Attachments exceed the combined limit of ${(budget / 1048576).toFixed(1)} MB. Send fewer files at a time.`;
            }
            return null;
        }
