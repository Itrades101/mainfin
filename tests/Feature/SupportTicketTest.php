<?php

namespace Tests\Feature;

use App\Mail\SupportTicketSubmitted;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SupportTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitting_a_support_ticket_persists_and_emails_the_alternative_email(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        Settings::query()->create(['id' => 1, 'contact_email' => 'admin@example.com']);

        $response = $this->actingAs($user)->post(route('enquiry'), [
            'subject' => 'Unable to transfer',
            'selectPriority' => 'high',
            'message' => 'The transfer form is not completing.',
            'alternative_email' => 'reachable@example.com',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', ['alternative_email' => 'reachable@example.com']);
        Mail::assertSent(SupportTicketSubmitted::class, function ($mail) {
            return $mail->ticket->alternative_email === 'reachable@example.com'
                && $mail->hasTo('admin@example.com');
        });
    }
}
