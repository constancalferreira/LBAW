<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(User $user)
    {
        $user->load('auctions');
        return view('pages.users.show', compact('user'));
    }


    public function edit(User $user)
    {
        // Show a form to edit the user
        return view('pages.users.edit', compact('user'));
    }


    public function update(Request $request, User $user)
    {
        // Validate the input
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'address' => 'nullable|string|max:500',
        ]);

        // Update the user
        $user->update($data);

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully.');
    }



}
