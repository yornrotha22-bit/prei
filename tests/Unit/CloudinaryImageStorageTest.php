<?php

namespace Tests\Unit;

use App\Support\CloudinaryImageStorage;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class CloudinaryImageStorageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.cloudinary.cloud_name' => 'example-cloud',
            'services.cloudinary.api_key' => 'example-key',
            'services.cloudinary.api_secret' => 'example-secret',
            'services.cloudinary.folder' => 'prei',
        ]);
    }

    public function test_uploads_an_image_with_a_signed_cloudinary_request(): void
    {
        Http::fake([
            'api.cloudinary.com/*' => Http::response([
                'secure_url' => 'https://res.cloudinary.com/example-cloud/image/upload/v123/prei/posts/image.webp',
            ]),
        ]);

        $url = app(CloudinaryImageStorage::class)->upload(
            'encoded-webp',
            'image.webp',
            'image/webp',
            'posts',
        );

        $this->assertSame(
            'https://res.cloudinary.com/example-cloud/image/upload/v123/prei/posts/image.webp',
            $url,
        );

        Http::assertSent(function (Request $request): bool {
            $fields = collect($request->data())
                ->mapWithKeys(fn (array $part): array => [$part['name'] => $part['contents']])
                ->all();
            $parameters = [
                'folder' => $fields['folder'],
                'public_id' => $fields['public_id'],
                'timestamp' => $fields['timestamp'],
            ];
            ksort($parameters);

            $signature = sha1(implode('&', array_map(
                fn (string $key, string $value): string => "{$key}={$value}",
                array_keys($parameters),
                array_values($parameters),
            )).'example-secret');

            return $request->url() === 'https://api.cloudinary.com/v1_1/example-cloud/image/upload'
                && $request->method() === 'POST'
                && $fields['folder'] === 'prei/posts'
                && $fields['api_key'] === 'example-key'
                && $fields['signature'] === $signature;
        });
    }

    public function test_deletes_a_cloudinary_image_using_its_public_id(): void
    {
        Http::fake([
            'api.cloudinary.com/*' => Http::response(['result' => 'ok']),
        ]);

        app(CloudinaryImageStorage::class)->delete(
            'https://res.cloudinary.com/example-cloud/image/upload/v123/prei/posts/image.webp',
        );

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.cloudinary.com/v1_1/example-cloud/image/destroy'
            && $request['public_id'] === 'prei/posts/image'
            && $request['api_key'] === 'example-key');
    }

    public function test_url_resolves_cloudinary_and_legacy_local_images(): void
    {
        Storage::fake('public');

        $storage = app(CloudinaryImageStorage::class);
        $cloudinaryUrl = 'https://res.cloudinary.com/example-cloud/image/upload/image.webp';

        $this->assertSame($cloudinaryUrl, $storage->url($cloudinaryUrl));
        $this->assertSame('/storage/legacy/image.webp', $storage->url('legacy/image.webp'));
    }

    public function test_upload_requires_cloudinary_credentials(): void
    {
        config(['services.cloudinary.api_secret' => null]);

        $this->expectException(RuntimeException::class);

        app(CloudinaryImageStorage::class)->upload('image', 'image.webp', 'image/webp', 'posts');
    }
}
