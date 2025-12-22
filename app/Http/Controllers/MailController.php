<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\MailModel;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class MailController extends Controller
{
    public function send(Request $request) {
        $request->validate(['email' => 'required|email']);

        $user = DB::table('users')->where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No user found with this email address.']);
        }

        $mailData = [
            'name' => $user->name,
            'email' => $user->email,
            'reset_link' => url('/reset-password?email=' . $user->email) 
        ];

        Mail::to($user->email)->send(new MailModel($mailData));

        return view('pages.recover.sent', ['mailData' => $mailData]);
    }
}