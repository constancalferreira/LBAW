<?php

namespace App\Http\Controllers\Auth;

use Intervention\Image\Facades\Image;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\User;

class RegisterController extends Controller
{
    /**
     * Show the user registration form.
     */
    public function showRegistrationForm(): View
    {
        // Render the registration view.
        return view('auth.register');
    }

    /**
     * Handle a new user registration request.
     *
     * This method:
     * - Validates the registration input data.
     * - Creates a new user with a hashed password.
     * - Logs the user in automatically after registration.
     * - Regenerates the session to prevent fixation attacks.
     * - Redirects the user to the cards page with a success message.
     */
    public function register(Request $request)
    {
        // Validate registration input.
        $request->validate([
            'name'      => 'required|string|max:250',
            'username'  => 'required|string|max:250|unique:users',
            'email'     => 'required|email|max:250|unique:users',
            'address'   => 'required|string|max:250',
            'picture'   => 'nullable|image|max:4096', // 4MB max
            'password'  => 'required|min:8|confirmed',
        ]);

        $pictureBase64 = null;

        if ($request->hasFile('picture') && $request->file('picture')->isValid()) {
            $file = $request->file('picture');
            $imageData = file_get_contents($file->getRealPath());
            $pictureBase64 = 'data:image/jpeg;base64,' . base64_encode($imageData);
        }

        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'address'  => $request->address,
            'picture'  => $pictureBase64,
            'password' => Hash::make($request->password),
        ]);

        // Attempt login for the newly registered user.
        $loginInput = $request->input('username');
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $loginInput,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('auctions.index'))
                ->withSuccess('You have successfully registered & logged in!');
        }

        return redirect()->route('login')
            ->withErrors('Registration successful, but automatic login failed. Please login manually.');
    }
}
