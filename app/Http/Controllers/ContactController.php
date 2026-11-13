<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Support\TelegramNotifier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $contactMessage = ContactMessage::create($validated);
        app(TelegramNotifier::class)->send(
            implode("\n", [
                'សារថ្មីពីគេហទំព័រ',
                'ឈ្មោះ៖ '.$contactMessage->name,
                'អ៊ីមែល៖ '.$contactMessage->email,
                'ទូរស័ព្ទ៖ '.($contactMessage->phone ?: '—'),
                'ប្រធានបទ៖ '.($contactMessage->subject ?: '—'),
                '',
                'សារ៖',
                $contactMessage->message,
            ]),
            'contact_message',
            ['contact_message_id' => $contactMessage->id],
        );

        return redirect()
            ->route('contact.show')
            ->with('contact_success', __('site.contact.success'));
    }
}
