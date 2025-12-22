<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FileController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        // Validate registration input.
        /** @var array{name: string, username: string, email: string, address: string, picture: ?\Illuminate\Http\UploadedFile, password: string, password_confirmation: string} $data */
        $data = $request->validate([
            'name'      => 'required|string|max:250',
            'username'  => 'required|string|max:250|unique:users',
            'email'     => 'required|email|max:250|unique:users',
            'address'   => 'required|string|max:250',
            'picture'   => 'nullable|mimes:png,jpg,jpeg,gif|max:4096',
            'password'  => 'required|min:8|confirmed',
        ]);

        $fileName = 'default.jpg';

        // Same logic as UserController:
        if ($request->hasFile('picture')) {
            $fileName = FileController::store($request->file('picture'), 'profile');
        }

        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'address'  => $request->address,
            'picture'  => $fileName,
            'password' => Hash::make($data['password']),
        ]);

        // Attempt login:
        $loginInput = $request->input('username');
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $loginInput,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('auctions.index'))
                ->withSuccess('You have successfully registered & logged in!');
        }

        return redirect()->route('login')
            ->withErrors('Registration successful, but automatic login failed. Please login manually.');
    }
}
