![View Once — disappearing notes and timed group chats with photos and voice messages](docs/images/view-once-social.jpg)

<p align="center">
  <a href="composer.json"><img alt="PHP 8.3+" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&amp;logo=php&amp;logoColor=white&amp;labelColor=18272F"></a>
  <a href="composer.json"><img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&amp;logo=laravel&amp;logoColor=white&amp;labelColor=18272F"></a>
  <a href="https://github.com/glofora/view-once/stargazers"><img alt="GitHub stars" src="https://img.shields.io/github/stars/glofora/view-once?style=for-the-badge&amp;logo=github&amp;logoColor=white&amp;labelColor=18272F&amp;label=Stars&amp;color=F4BF50"></a>
  <a href="https://github.com/glofora/view-once/forks"><img alt="GitHub forks" src="https://img.shields.io/github/forks/glofora/view-once?style=for-the-badge&amp;logo=github&amp;logoColor=white&amp;labelColor=18272F&amp;label=Forks&amp;color=00B894"></a>
</p>

<p align="center">
  <a href="https://viewonce.glofora.com"><img src="https://img.shields.io/badge/%E2%96%B6%20%20Try%20the%20live%20demo-007F69?style=for-the-badge" height="40" alt="Try the live demo"></a>
</p>

<h1 align="center">View Once</h1>

[![View Once checks](https://github.com/glofora/view-once/actions/workflows/checks.yml/badge.svg)](https://github.com/glofora/view-once/actions/workflows/checks.yml) · [MIT license](LICENSE) · [Security guide](SECURITY.md)

<p align="center">Share a note that opens once, or start a group chat that closes at a time you choose. View Once runs on your own Laravel server. Recipients open a link in their browser.</p>

## From a draft to a single reveal

| 1. Write the note | 2. Open the link | 3. Reveal the message |
| :---: | :---: | :---: |
| ![A note about meeting for stargazing in the message composer](docs/images/compose.png) | ![The recipient sees a warning before revealing the note](docs/images/preview.png) | ![The revealed note with the meeting details](docs/images/read.png) |

Opening the link shows a warning. **Revealing the message closes the link.** If you send photos or a voice recording, the reader has up to ten minutes in that session to open or download the media.

## Choose how to share

| Desktop composer | Privacy and expiration settings |
| :---: | :---: |
| ![A draft with formatting, attachment and send controls](docs/images/desktop.png) | ![Settings panel with the disappearing timer and optional password](docs/images/settings.png) |

- **View Once** works well for a one-way handoff. Write a message, optionally add a password, and send the generated link. Share the password through a separate channel.
- **Timed chat** lets several people exchange messages until the deadline. Use it when you need replies, such as coordinating a meetup.
- **Photos and voice** work in both modes. A grouped gallery loads thumbnails first and fetches originals on demand. Record a voice message with the microphone.

## Inside a timed chat

| Private group chat | Image gallery | Voice message player |
| :---: | :---: | :---: |
| ![Three people planning a stargazing trip with the shared countdown above their messages](docs/images/group-chat.png) | ![Four illustrated landscapes grouped in a two-by-two image gallery](docs/images/gallery.png) | ![A voice message playing with a waveform, elapsed time and playback speed control](docs/images/audio-player.png) |

## Privacy and limits

Anyone with the link and any required password can open the message. A display name does not verify someone's identity. Recipients can save copies.

The server processes plaintext and encrypts stored message content. **There is no end-to-end encryption.** Use a trusted host and HTTPS. Expiry blocks access, while scheduled cleanup and later visits remove expired data. Storage can outlast the deadline. See [SECURITY.md](SECURITY.md) for the full security model.

## Local setup

Use PHP 8.4 with GD, OpenSSL, Fileinfo, mbstring, PDO SQLite and the usual Laravel extensions, Composer 2, Node.js 24 and npm. Start with an empty SQLite database. The following commands use a POSIX shell.

```sh
git clone https://github.com/glofora/view-once.git
cd view-once
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci --ignore-scripts
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. The asset build compiles Tailwind CSS and copies browser libraries to public/build. Run it again after changing templates. No external script CDN is required.

## Updating an existing installation

The repository includes compiled CSS and browser scripts in public/build. Deploy the entire public directory. No Node.js installation is needed on the web host. Clear old decrypted message caches in the dedicated application cache, invalidate existing sessions and enable SESSION_ENCRYPT before reopening. Readers of password-protected timed chats must unlock again. Do not regenerate APP_KEY on an existing installation.

## Deployment

- Serve only the **public/** directory. Deny direct access to source files, dotfiles, storage and backups. Keep storage and bootstrap/cache writable by the service account.
- Set APP_ENV=production, APP_DEBUG=false, APP_URL to the HTTPS origin, SESSION_SECURE_COOKIE=true and SESSION_ENCRYPT=true. Generate an independent APP_KEY once per installation and protect it. Never use a production database for tests.
- Use a dedicated database, session store and cache namespace. Configure mail only if needed. Leave YINK_API_KEY empty to avoid sending secret links to a URL shortener.
- When changing frontend files, rebuild with the locked dependencies and commit public/build. Deploy with `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` and `php artisan optimize`. Test the installation with synthetic messages first.
- Redact note URLs, message bodies, passwords and session identifiers from logs and monitoring. Set upload limits, rate limits, backup retention and access controls at the host.

## Media and scheduled cleanup

Each upload allows at most 30 files, 16 MiB per file, 64 MiB combined and 48 megapixels per image. PHP and web server limits can be lower. The app limits processing to 128 MiB per IP per minute across uploads. Configure the web server to limit incoming bodies before PHP and use a shared cache on multiple servers.

Run Laravel's scheduler every minute for cleanup without traffic. Configure one cron entry for the installation. Replace the project path and PHP binary with your host's values.

```cron
* * * * * cd /path/to/project && /opt/alt/php84/usr/bin/php artisan schedule:run
```

Check registration with `php artisan schedule:list`. Run `php artisan notes:purge-expired` to clean up expired records directly. Access deadlines are enforced separately from physical deletion. Keep session and cache storage private. Changes to session identity invalidate moderation rights from older builds, so let existing timed rooms expire before upgrading if their owners still need access.

## Verification

```sh
composer audit --locked
npm audit
php artisan test
node --test tests/chat-notifications.test.mjs
```

## License

[MIT](LICENSE). Third-party packages retain their respective licenses. Review the bundled libraries and their notices before redistributing built assets.
