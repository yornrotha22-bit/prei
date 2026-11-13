<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManageContactMessages extends ManageRecords
{
    protected static string $resource = ContactMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label(__('admin.contact.export'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(function (): StreamedResponse {
                    $messages = ContactMessage::query()->latest()->get();

                    return response()->streamDownload(function () use ($messages): void {
                        $handle = fopen('php://output', 'w');

                        if ($handle === false) {
                            return;
                        }

                        fputcsv($handle, ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Read at', 'Received at']);

                        foreach ($messages as $message) {
                            fputcsv($handle, [
                                $message->id,
                                $message->name,
                                $message->email,
                                $message->phone,
                                $message->subject,
                                $message->message,
                                $message->read_at?->toDateTimeString(),
                                $message->created_at?->toDateTimeString(),
                            ]);
                        }

                        fclose($handle);
                    }, 'contact-messages-'.now()->format('Y-m-d').'.csv');
                }),
        ];
    }
}
