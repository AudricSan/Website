<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Affiche le formulaire de contact.
     */
    public function show(): View
    {
        return view('contact', [
            'title' => 'Contact — Audric Rosier',
            'description' => 'Contactez Audric Rosier, développeur web et designer graphique, pour vos projets web.',
        ]);
    }

    /**
     * Traite le formulaire de contact.
     *
     * @param array<string, mixed> $data
     */
    public function submit(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $contact = new ContactMail;
        $contact->name = $validated['name'];
        $contact->email = $validated['email'];
        $contact->subject = $validated['subject'];
        $contact->message = $validated['message'];

        Mail::to('audricrosier@gmail.com')->send($contact);

        return redirect()
            ->route('contact')
            ->with('status', 'Merci pour votre message, je vous répondrai très vite.');
    }
}
