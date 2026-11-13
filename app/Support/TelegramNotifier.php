<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramNotifier
{
    public function send(string $text, string $event, array $context = []): void
    {
        $botToken = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (! is_string($botToken) || trim($botToken) === '' || ! is_string($chatId) || trim($chatId) === '') {
            Log::warning('Telegram notification was skipped because the bot token or chat ID is not configured.', [
                'event' => $event,
                ...$context,
            ]);

            return;
        }

        if (mb_strlen($text) > 4000) {
            $text = mb_substr($text, 0, 3990)."\n[...truncated]";
        }

        try {
            $response = Http::timeout(5)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
            ]);
        } catch (ConnectionException) {
            Log::warning('Telegram notification could not connect to Telegram.', [
                'event' => $event,
                ...$context,
            ]);

            return;
        }

        if (! $response->successful() || $response->json('ok') !== true) {
            Log::warning('Telegram rejected a notification.', [
                'event' => $event,
                'http_status' => $response->status(),
                ...$context,
            ]);
        }
    }
}
