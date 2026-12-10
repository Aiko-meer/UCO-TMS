<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

/**
 * Public self-registration. A new account is saved as inactive (Viewer) and
 * cannot sign in until an administrator activates it from the user dashboard.
 */
class RegisterController extends Controller
{
    public function show()
    {
        return view('login.index', ['mode' => 'register']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'emp_id' => ['required', 'string', 'max:50', 'unique:users,employee_id'],
            'name' => ['required', 'string', 'max:255', 'unique:users,fullname'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email', 'ends_with:@uz.edu.ph'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ], [
            'emp_id.unique' => 'This Employee ID already has an account.',
            'name.unique'   => 'This full name already has an account.',
            'email.unique'  => 'This email already has an account.',
            'email.ends_with' => 'Please use your @uz.edu.ph university email.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        User::create([
            'employee_id' => $validated['emp_id'],
            'fullname'    => $validated['name'],
            'email'       => $validated['email'],
            'password'    => $validated['password'],
            'user_type'   => 'user',
            'verified'    => 0,
        ]);

        return redirect()->route('login')->with(
            'status',
            'Your account was created. An administrator will review and activate it — you can sign in once it has been approved.'
        );
    }
}
