<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_messages_are_unread(): void
    {
        $message = ContactMessage::factory()->create();

        $this->assertTrue($message->isUnread());
        $this->assertNull($message->read_at);
    }

    public function test_marking_a_message_as_read_sets_the_read_timestamp(): void
    {
        $message = ContactMessage::factory()->create();

        $message->markAsRead();

        $this->assertNotNull($message->fresh()->read_at);
        $this->assertFalse($message->fresh()->isUnread());
    }

    public function test_unread_scope_only_returns_unread_messages(): void
    {
        $unread = ContactMessage::factory()->create();
        ContactMessage::factory()->create(['read_at' => now()]);

        $messages = ContactMessage::query()->unread()->get();

        $this->assertCount(1, $messages);
        $this->assertTrue($messages->first()->is($unread));
    }
}
