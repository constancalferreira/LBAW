<?php
namespace App\Http\Controllers;

use App\Mail\MailModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    /**
     * Show the contact form.
     */
    public function index(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        return view('pages.contacts');
    }

    /**
     * Handle the contact form submission.
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        try {
            $mailData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject'],
                'message' => $validated['message'],
            ];

            Mail::to('help.bidnbuy@gmail.com')
                ->send(new MailModel(
                    $mailData,
                    'New Contact: ' . $validated['subject'],
                    'pages.emails.contacts',
                    $validated['email'],
                    [
                        'email' => $validated['email'],
                        'name' => $validated['name']
                    ]
                ));

            return back()->with('success', 'Thank you for your message! We\'ll get back to you as soon as possible.');
        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}