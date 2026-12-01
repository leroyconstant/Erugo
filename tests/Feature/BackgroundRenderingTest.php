<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackgroundRenderingTest extends TestCase
{
    public function test_background_thumbnail_is_rendered_and_cached_as_webp(): void
    {
        Storage::fake('backgrounds');
        $image = imagecreatetruecolor(200, 100);
        ob_start();
        imagepng($image);
        $contents = ob_get_clean();
        imagedestroy($image);
        Storage::disk('backgrounds')->put('background.png', $contents);

        $response = $this->get('/api/backgrounds/background.png/thumb')->assertOk();
        $response->assertHeader('Content-Type', 'image/webp');
        $dimensions = getimagesizefromstring($response->getContent());
        $this->assertSame(100, $dimensions[0]);
        $this->assertSame(50, $dimensions[1]);
        $this->assertSame('image/webp', $dimensions['mime']);
        Storage::disk('backgrounds')->assertExists('cache/thumbs/background.webp');
        $this->get('/api/backgrounds/background.png/thumb')->assertOk();
    }
}
