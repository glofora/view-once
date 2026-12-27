<?php

namespace Tests\Feature;

use Tests\TestCase;

class PwaTest extends TestCase
{
    public function test_manifest_is_accessible_and_valid_json(): void
    {
        $manifestPath = public_path('manifest.json');
        $this->assertFileExists($manifestPath);

        $json = json_decode(file_get_contents($manifestPath), true);
        $this->assertIsArray($json);
        $this->assertEquals('View Once — Server-Encrypted Private Notes', $json['name']);
        $this->assertEquals('View Once', $json['short_name']);
        $this->assertEquals('standalone', $json['display']);
        $this->assertEquals('/?source=pwa', $json['start_url']);
        $this->assertArrayHasKey('icons', $json);
        $this->assertNotEmpty($json['icons']);
        $this->assertArrayHasKey('share_target', $json);
        $this->assertArrayHasKey('shortcuts', $json);
    }

    public function test_service_worker_file_exists_and_contains_privacy_rules(): void
    {
        $swPath = public_path('sw.js');
        $this->assertFileExists($swPath);

        $swContent = file_get_contents($swPath);
        $this->assertStringContainsString('view-once-pwa', $swContent);
        // Privacy rule: dynamic secret notes are never cached
        $this->assertStringContainsString('/n/', $swContent);
        $this->assertStringContainsString('/offline', $swContent);
    }

    public function test_pwa_client_controller_exists_and_has_install_handler(): void
    {
        $pwaJsPath = public_path('pwa.js');
        $this->assertFileExists($pwaJsPath);

        $content = file_get_contents($pwaJsPath);
        $this->assertStringContainsString('beforeinstallprompt', $content);
        $this->assertStringContainsString('triggerPwaInstall', $content);
        $this->assertStringContainsString('serviceWorker', $content);
        $this->assertStringContainsString('pwa-install-btn', $content);
        $this->assertStringContainsString('pwaSplashScreen', $content);
        $this->assertStringContainsString('pwa-progress-beam', $content);
        $this->assertStringContainsString('pwaInstallModal', $content);
    }

    public function test_offline_page_is_accessible(): void
    {
        $response = $this->get('/offline');
        $response->assertStatus(200);
        $response->assertSee('Offline Mode', false);
        $response->assertSee('manifest.json', false);
        $response->assertSee('pwa.js', false);
    }

    public function test_homepage_includes_pwa_meta_tags_and_scripts(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('rel="manifest"', false);
        $response->assertSee('/manifest.json', false);
        $response->assertSee('name="mobile-web-app-capable"', false);
        $response->assertSee('name="apple-mobile-web-app-capable"', false);
        $response->assertSee('/icons/apple-touch-icon.png', false);
        $response->assertSee('/pwa.js', false);
        $response->assertSee('pwa-install-btn', false);
        $response->assertSee('pwaSplashScreen', false);
        $response->assertSee('pwa-progress-beam', false);
        $response->assertSee('Server-side encryption', false);
    }

    public function test_pwa_icons_exist_with_valid_png_headers(): void
    {
        $requiredIcons = [
            'icon-72x72.png',
            'icon-96x96.png',
            'icon-128x128.png',
            'icon-144x144.png',
            'icon-152x152.png',
            'icon-192x192.png',
            'icon-384x384.png',
            'icon-512x512.png',
            'maskable-icon-192x192.png',
            'maskable-icon-512x512.png',
            'apple-touch-icon.png'
        ];

        // Standard PNG 8-byte header: \x89PNG\r\n\x1a\n
        $pngSignature = "\x89PNG\r\n\x1a\n";

        foreach ($requiredIcons as $icon) {
            $path = public_path("icons/{$icon}");
            $this->assertFileExists($path, "Icon {$icon} should exist.");
            $header = file_get_contents($path, false, null, 0, 8);
            $this->assertEquals($pngSignature, $header, "Icon {$icon} should have valid PNG signature.");
        }
    }
}
