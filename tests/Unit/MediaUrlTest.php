<?php

namespace Tests\Unit;

use App\Support\MediaUrl;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaUrlTest extends TestCase
{
    /** @var array<int, string> */
    private array $createdPublicFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdPublicFiles as $relativePath) {
            $fullPath = public_path($relativePath);
            if (File::isFile($fullPath)) {
                File::delete($fullPath);
            }
        }
        $this->createdPublicFiles = [];

        parent::tearDown();
    }

    private function createDummyPublicFile(string $relativePath, string $contents = 'dummy-image-bytes'): void
    {
        $fullPath = public_path($relativePath);
        File::ensureDirectoryExists(dirname($fullPath));
        File::put($fullPath, $contents);
        $this->createdPublicFiles[] = $relativePath;
    }

    public function test_resolves_public_file_without_storage_prefix_even_with_storage_input(): void
    {
        $relative = 'images/attractions/test-resolve-123.jpg';
        $this->createDummyPublicFile($relative);

        $expected = asset($relative);

        $this->assertSame($expected, MediaUrl::resolve($relative));
        $this->assertSame($expected, MediaUrl::resolve('/storage/' . $relative));
        $this->assertSame($expected, MediaUrl::resolve('storage/' . $relative));
        $this->assertSame($expected, MediaUrl::resolve('test-resolve-123.jpg', ['images/attractions']));
    }

    public function test_ignores_placeholder_urls_and_preserves_valid_http_urls(): void
    {
        $this->assertNull(MediaUrl::resolve('https://placehold.co/600x400'));
        $this->assertNull(MediaUrl::resolve('https://via.placeholder.com/1200x800'));

        $validUrl = 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c26e?w=600';
        $this->assertSame($validUrl, MediaUrl::resolve($validUrl));
    }

    public function test_falls_back_to_storage_disk_only_when_missing_from_public(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/payments/only-storage-proof.jpg', 'proof-bytes');

        $this->assertSame(
            asset('storage/images/payments/only-storage-proof.jpg'),
            MediaUrl::payment('images/payments/only-storage-proof.jpg')
        );
    }

    public function test_helper_methods_resolve_public_files_and_sensible_fallbacks(): void
    {
        $this->createDummyPublicFile('profile_photos/test-avatar.jpg');
        $this->createDummyPublicFile('images/tickets/test-ticket.jpg');
        $this->createDummyPublicFile('images/payments/test-payment.jpg');
        $this->createDummyPublicFile('images/ulasan/test-review.jpg');
        $this->createDummyPublicFile('images/Images/test-gallery.jpg');

        $this->assertSame(
            asset('profile_photos/test-avatar.jpg'),
            MediaUrl::avatar('/storage/profile_photos/test-avatar.jpg', 'Budi')
        );
        $this->assertStringContainsString(
            'https://ui-avatars.com/api/',
            MediaUrl::avatar(null, 'Budi Santoso')
        );

        $this->assertSame(
            asset('images/tickets/test-ticket.jpg'),
            MediaUrl::ticket('storage/images/tickets/test-ticket.jpg')
        );
        $this->assertSame(
            asset('images/Logos/Wanderlust Logo Circle.png'),
            MediaUrl::ticket(null)
        );

        $this->assertSame(
            asset('images/payments/test-payment.jpg'),
            MediaUrl::payment('images/payments/test-payment.jpg')
        );

        $this->assertSame(
            asset('images/ulasan/test-review.jpg'),
            MediaUrl::review('images/ulasan/test-review.jpg')
        );

        $this->assertSame(
            asset('images/Images/test-gallery.jpg'),
            MediaUrl::gallery('test-gallery.jpg')
        );

        $bromoFallback = MediaUrl::destination('https://via.placeholder.com/1200x800', 'Gunung Bromo', 'Alam');
        $this->assertStringContainsString('https://images.unsplash.com/', $bromoFallback);
    }

    public function test_data_uri_encodes_local_public_image_for_dompdf(): void
    {
        $tinyPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2dIAAAAASUVORK5CYII='
        );
        $relative = 'images/attractions/test-dompdf.png';
        $this->createDummyPublicFile($relative, $tinyPng);

        $dataUri = MediaUrl::dataUri('storage/' . $relative, ['images/attractions']);

        $this->assertNotNull($dataUri);
        $this->assertStringStartsWith('data:image/png;base64,', $dataUri);
    }
}
