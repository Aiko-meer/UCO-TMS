<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    /** "Please check your email" page shown to unverified users. */
    public function notice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('admin.home');
        }

        return view('auth.verify-email');
    }

    /** The link inside the email lands here (signed URL, checked by EmailVerificationRequest). */
    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill(); // marks the email verified and fires the Verified event

        return redirect()->route('admin.home')->with('success', 'Your email is verified.');
    }

    /** "Resend" button. */
    public function send(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('admin.home');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
