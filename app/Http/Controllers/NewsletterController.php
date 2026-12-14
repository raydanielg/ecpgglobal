<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterSubscribed;
use App\Mail\NewsletterUnsubscribeLink;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: silently accept bot submissions without storing them.
        if ($request->filled('website')) {
            return back()->with('newsletter_status', 'success');
        }

        $validated = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email:rfc', 'max:190'],
            'consent' => ['accepted'],
        ], [], [
            'email' => 'email address',
        ]);

        $email = mb_strtolower($validated['email']);

        $subscriber = NewsletterSubscriber::where('email', $email)->first();

        if ($subscriber && $subscriber->isSubscribed()) {
            return back()->with('newsletter_status', 'already');
        }

        if ($subscriber) {
            $subscriber->forceFill([
                'consented_at' => now(),
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 1000),
            ])->save();
        } else {
            $subscriber = NewsletterSubscriber::create([
                'email' => $email,
                'consented_at' => now(),
                'subscribed_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 1000),
            ]);
        }

        Mail::to($subscriber->email)->send(new NewsletterSubscribed($subscriber));

        Log::info('Newsletter subscription recorded.', ['subscriber_id' => $subscriber->id]);

        return back()->with('newsletter_status', 'success');
    }

    public function unsubscribeRequest(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('unsubscribe', [
            'email' => ['required', 'email:rfc', 'max:190'],
        ]);

        $subscriber = NewsletterSubscriber::subscribed()
            ->where('email', mb_strtolower($validated['email']))
            ->first();

        if ($subscriber) {
            Mail::to($subscriber->email)->send(new NewsletterUnsubscribeLink($subscriber));
        }

        // Identical response whether or not the address exists.
        return back()->with('unsubscribe_status', 'sent');
    }

    public function confirmUnsubscribe(NewsletterSubscriber $subscriber): View
    {
        return view('newsletter.unsubscribe-confirm', ['subscriber' => $subscriber]);
    }

    public function unsubscribe(NewsletterSubscriber $subscriber): View
    {
        if ($subscriber->isSubscribed()) {
            $subscriber->unsubscribe();

            Log::info('Newsletter unsubscription recorded.', ['subscriber_id' => $subscriber->id]);
        }

        return view('newsletter.unsubscribed', ['subscriber' => $subscriber]);
    }

    /**
     * Signed unsubscribe URL included in every newsletter email.
     */
    public static function signedUnsubscribeUrl(NewsletterSubscriber $subscriber): string
    {
        return URL::signedRoute('newsletter.unsubscribe.confirm', ['subscriber' => $subscriber->token]);
    }
}
