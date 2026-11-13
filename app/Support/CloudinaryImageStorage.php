<?php

namespace App\Support;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use UnexpectedValueException;

final class CloudinaryImageStorage
{
    public function upload(string $contents, string $filename, string $mimeType, string $directory): string
    {
        $credentials = $this->credentials();
        $parameters = [
            'folder' => trim($this->folderPrefix().'/'.trim($directory, '/'), '/'),
            'public_id' => Str::uuid()->toString(),
            'timestamp' => (string) now()->timestamp,
        ];

        $response = Http::attach('file', $contents, $filename, ['Content-Type' => $mimeType])
            ->post($this->endpoint($credentials['cloud_name'], 'image/upload'), [
                ...$parameters,
                'api_key' => $credentials['api_key'],
                'signature' => $this->signature($parameters, $credentials['api_secret']),
            ])
            ->throw();

        $url = $response->json('secure_url');

        if (! is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new UnexpectedValueException('Cloudinary returned an invalid secure image URL.');
        }

        return $url;
    }

    /**
     * Resolve Cloudinary URLs directly and keep legacy local image paths working.
     */
    public function url(string $path): string
    {
        if (filter_var($path, FILTER_VALIDATE_URL) !== false) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Delete a Cloudinary image or a legacy image stored on the public disk.
     *
     * @throws RequestException
     */
    public function delete(string $path): void
    {
        if (filter_var($path, FILTER_VALIDATE_URL) === false) {
            Storage::disk('public')->delete($path);

            return;
        }

        $credentials = $this->credentials();
        $publicId = $this->publicIdFromUrl($path, $credentials['cloud_name']);
        $parameters = [
            'invalidate' => 'true',
            'public_id' => $publicId,
            'timestamp' => (string) now()->timestamp,
        ];

        $response = Http::asForm()
            ->post($this->endpoint($credentials['cloud_name'], 'image/destroy'), [
                ...$parameters,
                'api_key' => $credentials['api_key'],
                'signature' => $this->signature($parameters, $credentials['api_secret']),
            ])
            ->throw();

        if (! in_array($response->json('result'), ['ok', 'not found'], true)) {
            throw new UnexpectedValueException('Cloudinary did not confirm image deletion.');
        }
    }

    /**
     * @return array{cloud_name: string, api_key: string, api_secret: string}
     */
    private function credentials(): array
    {
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        if (! is_string($cloudName) || trim($cloudName) === ''
            || ! is_string($apiKey) || trim($apiKey) === ''
            || ! is_string($apiSecret) || trim($apiSecret) === '') {
            throw new RuntimeException('Cloudinary credentials are not configured.');
        }

        return [
            'cloud_name' => $cloudName,
            'api_key' => $apiKey,
            'api_secret' => $apiSecret,
        ];
    }

    /**
     * @param  array<string, string>  $parameters
     */
    private function signature(array $parameters, string $apiSecret): string
    {
        ksort($parameters);

        $parts = [];

        foreach ($parameters as $key => $value) {
            $parts[] = "{$key}={$value}";
        }

        return sha1(implode('&', $parts).$apiSecret);
    }

    private function endpoint(string $cloudName, string $action): string
    {
        return "https://api.cloudinary.com/v1_1/{$cloudName}/{$action}";
    }

    private function folderPrefix(): string
    {
        $folder = config('services.cloudinary.folder', 'prei');

        return is_string($folder) ? trim($folder, '/') : 'prei';
    }

    private function publicIdFromUrl(string $url, string $cloudName): string
    {
        $host = parse_url($url, PHP_URL_HOST);
        $path = parse_url($url, PHP_URL_PATH);
        $prefix = "/{$cloudName}/image/upload/";

        if ($host !== 'res.cloudinary.com' || ! is_string($path) || ! str_starts_with($path, $prefix)) {
            throw new InvalidArgumentException('The image URL does not belong to the configured Cloudinary account.');
        }

        $publicId = substr($path, strlen($prefix));
        $segments = explode('/', $publicId);

        if (isset($segments[0]) && preg_match('/^v\d+$/', $segments[0]) === 1) {
            array_shift($segments);
        }

        $publicId = implode('/', $segments);
        $extension = pathinfo($publicId, PATHINFO_EXTENSION);

        if ($extension !== '') {
            $publicId = substr($publicId, 0, -(strlen($extension) + 1));
        }

        if ($publicId === '') {
            throw new InvalidArgumentException('The Cloudinary image URL does not contain a public ID.');
        }

        return $publicId;
    }
}
