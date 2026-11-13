<?php

namespace App\Listeners;

use App\Models\User;
use App\Support\TelegramNotifier;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Login;

class SendTelegramLoginNotification
{
    public function __construct(private TelegramNotifier $telegram) {}

    public function handle(Login $event): void
    {
        if ($event->guard !== 'web' || ! $event->user instanceof User) {
            return;
        }

        $panel = Filament::getPanel('admin');

        if (! $event->user->canAccessPanel($panel)) {
            return;
        }

        $this->telegram->send(
            implode("\n", [
                'មានអ្នកចូល Admin Dashboard',
                'ឈ្មោះ៖ '.$event->user->name,
                'អ៊ីមែល៖ '.$event->user->email,
                'ពេលវេលា៖ '.now()->format('Y-m-d H:i:s T'),
            ]),
            'dashboard_login',
            ['user_id' => $event->user->getKey()],
        );
    }
}
