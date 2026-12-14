<?php

namespace Tests\Feature;

use App\Http\Controllers\NewsletterController;
use App\Mail\NewsletterSubscribed;
use App\Mail\NewsletterUnsubscribeLink;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_subscribe_to_the_newsletter(): void
    {
        Mail::fake();

        $response = $this->post(route('newsletter.subscribe'), [
            'email' => 'Partner@Example.com',
            'consent' => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('newsletter_status', 'success');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'partner@example.com',
            'unsubscribed_at' => null,
        ]);

        Mail::assertSent(NewsletterSubscribed::class);
    }

    public function test_subscription_requires_a_valid_email_and_consent(): void
    {
        $response = $this->from('/')->post(route('newsletter.subscribe'), [
            'email' => 'not-an-email',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['email', 'consent'], null, 'newsletter');
        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }

    public function test_honeypot_submissions_are_not_stored(): void
    {
        $response = $this->post(route('newsletter.subscribe'), [
            'email' => 'bot@spam.test',
            'consent' => '1',
            'website' => 'https://spam.example',
        ]);

        $response->assertSessionHas('newsletter_status', 'success');
        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }

    public function test_duplicate_subscription_is_handled(): void
    {
        Mail::fake();

        NewsletterSubscriber::create([
            'email' => 'existing@example.com',
            'consented_at' => now(),
            'subscribed_at' => now(),
        ]);

        $response = $this->post(route('newsletter.subscribe'), [
            'email' => 'existing@example.com',
            'consent' => '1',
        ]);

        $response->assertSessionHas('newsletter_status', 'already');
        $this->assertDatabaseCount('newsletter_subscribers', 1);
        Mail::assertNothingSent();
    }

    public function test_unsubscribed_address_can_resubscribe(): void
    {
        Mail::fake();

        $subscriber = NewsletterSubscriber::create([
            'email' => 'back@example.com',
            'consented_at' => now()->subWeek(),
            'subscribed_at' => now()->subWeek(),
            'unsubscribed_at' => now()->subDay(),
        ]);

        $this->post(route('newsletter.subscribe'), [
            'email' => 'back@example.com',
            'consent' => '1',
        ])->assertSessionHas('newsletter_status', 'success');

        $this->assertNull($subscriber->fresh()->unsubscribed_at);
        Mail::assertSent(NewsletterSubscribed::class);
    }

    public function test_unsubscribe_request_sends_signed_link(): void
    {
        Mail::fake();

        $subscriber = NewsletterSubscriber::create([
            'email' => 'member@example.com',
            'consented_at' => now(),
            'subscribed_at' => now(),
        ]);

        $this->post(route('newsletter.unsubscribe.request'), [
            'email' => 'member@example.com',
        ])->assertSessionHas('unsubscribe_status', 'sent');

        Mail::assertSent(NewsletterUnsubscribeLink::class);
    }

    public function test_unsubscribe_request_does_not_reveal_unknown_addresses(): void
    {
        Mail::fake();

        $this->post(route('newsletter.unsubscribe.request'), [
            'email' => 'ghost@example.com',
        ])->assertSessionHas('unsubscribe_status', 'sent');

        Mail::assertNothingSent();
    }

    public function test_signed_unsubscribe_link_unsubscribes_the_subscriber(): void
    {
        $subscriber = NewsletterSubscriber::create([
            'email' => 'member@example.com',
            'consented_at' => now(),
            'subscribed_at' => now(),
        ]);

        $url = NewsletterController::signedUnsubscribeUrl($subscriber);

        $this->get($url)->assertOk();

        $unsubscribeUrl = URL::signedRoute('newsletter.unsubscribe', [
            'subscriber' => $subscriber->token,
        ]);

        $this->post($unsubscribeUrl)->assertOk();

        $this->assertNotNull($subscriber->fresh()->unsubscribed_at);
    }

    public function test_unsigned_unsubscribe_link_is_rejected(): void
    {
        $subscriber = NewsletterSubscriber::create([
            'email' => 'member@example.com',
            'consented_at' => now(),
            'subscribed_at' => now(),
        ]);

        $this->get('/newsletter/unsubscribe/'.$subscriber->token)->assertForbidden();
    }
}
