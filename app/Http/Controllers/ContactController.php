<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Store a contact message and notify the site owner.
     */
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: silently accept bot submissions without storing them.
        if ($request->filled('website')) {
            return $this->sent();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $contactMessage = ContactMessage::create($validated + [
            'is_read' => false,
            'submitted_ip_hash' => hash('sha256', (string) $request->ip().'|'.config('app.key')),
        ]);

        try {
            Mail::to(config('mail.contact_address'))->send(new ContactMessageReceived($contactMessage));
        } catch (\Throwable $e) {
            // Never fail the visitor's submission because SMTP is not configured.
            report($e);
        }

        return $this->sent();
    }

    /**
     * Redirect back to the contact section with a success flash.
     */
    private function sent(): RedirectResponse
    {
        return redirect()->to(route('home').'#contact')->with('contact_sent', true);
    }
}
