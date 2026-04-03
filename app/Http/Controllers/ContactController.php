<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function show()
    {
        $seo = [
            'title'       => 'Contact Us | NexusGrow Digital Marketing Agency',
            'description' => 'Get in touch with NexusGrow Digital. Request a free strategy consultation, get a quote, or ask us anything about digital marketing.',
        ];
        return view('pages.contact', compact('seo'));
    }

    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name'            => 'required|string|min:2|max:100',
            'email'           => 'required|email|max:255',
            'phone'           => 'nullable|string|max:20|regex:/^[\+\d\s\-\(\)]{7,20}$/',
            'service'         => 'nullable|string|max:100',
            'budget'          => 'nullable|string|max:50',
            'message'         => 'required|string|min:10|max:2000',
            'privacy_consent' => 'required|accepted',
        ], [
            'name.required'            => 'Please enter your full name.',
            'email.required'           => 'Please enter a valid email address.',
            'email.email'              => 'The email address format is not valid.',
            'message.required'         => 'Please describe how we can help you.',
            'message.min'              => 'Your message should be at least 10 characters.',
            'privacy_consent.required' => 'You must agree to our Privacy Policy to submit this form.',
            'privacy_consent.accepted' => 'You must agree to our Privacy Policy to submit this form.',
        ]);

        // Honeypot check (spam protection)
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('success', 'Thank you! We will be in touch shortly.');
        }

        // Store lead
        $lead = Lead::create([
            'name'            => strip_tags($validated['name']),
            'email'           => $validated['email'],
            'phone'           => isset($validated['phone']) ? strip_tags($validated['phone']) : null,
            'service'         => isset($validated['service']) ? strip_tags($validated['service']) : null,
            'budget'          => isset($validated['budget']) ? strip_tags($validated['budget']) : null,
            'message'         => strip_tags($validated['message']),
            'privacy_consent' => true,
            'ip_address'      => $request->ip(),
        ]);

        // Send notification email
        try {
            Mail::send('emails.lead-notification', ['lead' => $lead], function ($mail) use ($lead) {
                $mail->to(config('app.admin_email', 'admin@nexusgrow.com'))
                     ->subject('New Lead: ' . $lead->name . ' — NexusGrow Digital');
            });

            // Auto-reply to client
            Mail::send('emails.lead-confirmation', ['lead' => $lead], function ($mail) use ($lead) {
                $mail->to($lead->email)
                     ->subject('Thank you for contacting NexusGrow Digital');
            });
        } catch (\Exception $e) {
            Log::error('Lead email failed: ' . $e->getMessage());
        }

        return redirect()->route('contact')->with('success', 'Thank you for reaching out! A member of our team will contact you within 1 business day.');
    }
}
