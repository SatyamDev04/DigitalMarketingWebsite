<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email:rfc,dns|max:255',
            'privacy_consent' => 'required|accepted',
            // Honeypot spam protection (ignored if filled)
            'website' => 'nullable|string|max:255',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'privacy_consent.required' => 'You must agree to receive marketing emails.',
            'privacy_consent.accepted' => 'You must agree to receive marketing emails.',
        ]);

        // Honeypot check
        if ($request->filled('website')) {
            return redirect()
                ->route('home')
                ->with('newsletter_success', 'Thank you for subscribing!');
        }

        NewsletterSubscriber::updateOrCreate(
            ['email' => $validated['email']],
            [
                'consented_at' => now(),
                'ip_address' => $request->ip(),
            ]
        );

        return redirect()
            ->route('home')
            ->with('newsletter_success', 'Thanks for subscribing to NexusGrow updates!');
    }
}

