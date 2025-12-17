<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;  

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function show(User $user)
    {
        // Load user's auctions and bids
        $user->load([
            'auctions',
            'bids.auction',
            'reviewsReceived'
        ]);

        // Get only the latest bid per auction
        $latestBids = $user->bids
            ->sortByDesc('date')          
            ->unique('id_auction')        
            ->values();                  
        
        $purchases = $user->bids->filter(function ($bid) {
            $auction = $bid->auction;
            if (!$auction) return false;
                
            $highestBidAmount = $auction->bids->max('amount');
            return $auction->status === 'Closed' && $bid->amount == $highestBidAmount;
        })->sortByDesc('auction.end_date')->values();


        return view('pages.users.show', compact('user', 'latestBids', 'purchases'));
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
            'profile_image' => 'nullable|mimes:png,jpg,jpeg,gif|max:2048',
        ]);

        // Handle the file upload using FileController
        if ($request->hasFile('profile_image')) {
            // Delete old profile image if not default
            if ($user->picture && $user->picture !== 'default.jpg') {
                Storage::disk('Tutorial02')->delete('profile/' . $user->picture);
            }

            $fileName = FileController::store($request->file('profile_image'), 'profile');
            $user->picture = $fileName;
        }

        // Update the user
        $user->fill($data);
        $user->save();


        //WHAT ABOUT THE DB???

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully.');
    }

public function editPassword(User $user) {
    if (auth()->id() !== $user->id) abort(403);

    return view('pages.users.change-password', compact('user'));
}

public function updatePassword(Request $request, User $user) {
    if (auth()->id() !== $user->id) abort(403);

    $request->validate([
        'current_password' => 'required',
        'password' => 'required|min:8|confirmed',
    ]);

    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'The provided password does not match our records.']);
    }

    $user->update([
        'password' => Hash::make($request->password)
    ]);

    return redirect()->route('users.show', $user->id)->with('status', 'Password updated successfully!');
}
}
