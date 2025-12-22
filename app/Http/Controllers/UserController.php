<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

use App\Models\AuctionNotification;


class UserController extends Controller
{
    public function show(Request $request, User $user): View
    {
        // Load user's auctions and bids
        $user->load([
            'auctions',
            'bids.auction',
            'reviewsReceived'
        ]);

        // Get filter parameters
        $bidStatusFilter = $request->get('bid_status', 'all');
        $auctionStateFilter = $request->get('auction_state', 'all');

        // Get only the latest bid per auction, excluding those where the user won (those go to purchases)
        $latestBids = $user->bids
            ->sortByDesc('date')
            ->unique('id_auction')
            ->filter(function ($bid) use ($bidStatusFilter, $auctionStateFilter): bool {
                /** @var \App\Models\Auction|null $auction */
                $auction = $bid->auction;
                if (!$auction) {
                    return false;
                }

                $highestBidAmount = $auction->bids->max('amount');
                $isWinning = $bid->amount == $highestBidAmount;

                // Exclude if auction is closed and this bid is the highest (i.e., user won)
                if ($auction->status === 'Closed' && $isWinning) {
                    return false;
                }

                // Applying auction state filter first
                if ($auctionStateFilter !== 'all') {
                    $status = strtolower($auction->status);
                    if ($status !== $auctionStateFilter) {
                        return false;
                    }
                }

                // Applying bid status filter ONLY for open auctions (or all when status is open)
                if ($auction->status === 'Open') {
                    if ($bidStatusFilter === 'winning' && !$isWinning) {
                        return false;
                    }
                    if ($bidStatusFilter === 'losing' && $isWinning) {
                        return false;
                    }
                } elseif ($bidStatusFilter !== 'all') {
                    // For closed/canceled auctions, exclude them when filtering by winning/losing
                    return false;
                }

                return true;
            })
            ->sortByDesc(function ($bid): int {
                // Priority: Open > Closed > Canceled
                $status = $bid->auction->status;
                if ($status === 'Open') {
                    return 3;
                }
                if ($status === 'Closed') {
                    return 2;
                }
                return 1; // Canceled
            })
            ->take(4)
            ->values();

        $purchases = $user->bids->filter(function ($bid): bool {
            $auction = $bid->auction;
            $highestBidAmount = $auction->bids->max('amount');
            return $auction->status === 'Closed' && $bid->amount == $highestBidAmount;
        })->sortByDesc('auction.end_date')->values();

        $followedAuctions = $user->follows()->with('item', 'category')->get();

        return view('pages.users.show', ['user' => $user, 'latestBids' => $latestBids, 'purchases' => $purchases, 'followedAuctions' => $followedAuctions, 'bidStatusFilter' => $bidStatusFilter, 'auctionStateFilter' => $auctionStateFilter]);
    }


    public function edit(User $user): View
    {
        // Use UserPolicy for authorization
        \Gate::authorize('update', $user);

        // Check if accessed from admin panel
        if (request()->is('admin/*')) {
            return view('pages.admin.users.edituser', ['user' => $user]);
        }

        // Show a form to edit the user
        return view('pages.users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // Use UserPolicy for authorization
        \Gate::authorize('update', $user);

        // Validate the input
        /** @var array<string, mixed> $data */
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
                Storage::disk('Disk2542')->delete('profile/' . $user->picture);
            }

            $fileName = FileController::store($request->file('profile_image'), 'profile');
            $user->picture = $fileName;
        }

        // Update the user
        $user->fill($data);
        $user->save();

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully.');
    }

    public function notifications(User $user): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
{
    $auctionNotifs = \App\Models\AuctionNotification::with(['notification', 'auction'])
        ->where('id_receiver', $user->id)
        ->whereHas('notification', function ($query): void {
            $query->where('is_read', false);
        })
        ->get();

    $reviewNotifs = \App\Models\ReviewNotification::with(['notification', 'review', 'review.auction'])
        ->where('id_receiver', $user->id)
        ->whereHas('notification', function ($query): void {
            $query->where('is_read', false);
        })
        ->get();

    $userNotifs = collect();
    if (Schema::hasTable('user_notification')) {
        $userNotifs = \App\Models\UserNotification::with(['notification', 'actor'])
            ->where('id_user', $user->id)
            ->whereHas('notification', function ($query): void {
                $query->where('is_read', false);
            })
            ->get()
            ->map(function ($notif): \App\Models\UserNotification {
                $notif->auction = $notif->auction();
                return $notif;
            });
    }

    $newNotifications = $auctionNotifs->concat($reviewNotifs)->concat($userNotifs)->sortByDesc('id_notification')->values();

    $seenNotifications = session()->get('seen_notifications', []);
    $newNotificationIds = $newNotifications->pluck('id_notification')->diff($seenNotifications)->toArray();
    
    session()->put('seen_notifications', $newNotifications->pluck('id_notification')->toArray());

    return view('pages.notifications.index', ['newNotifications' => $newNotifications, 'newNotificationIds' => $newNotificationIds]);
}

    public function pastNotifications(Request $request): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
{
    $auctionRead = \App\Models\AuctionNotification::with(['notification', 'auction'])
        ->where('id_receiver', $request->user()->id)
        ->whereHas('notification', function ($query): void {
            $query->where('is_read', true);
        })
        ->get();

    $reviewRead = \App\Models\ReviewNotification::with(['notification', 'review', 'review.auction'])
        ->where('id_receiver', $request->user()->id)
        ->whereHas('notification', function ($query): void {
            $query->where('is_read', true);
        })
        ->get();

    $userRead = collect();
    if (Schema::hasTable('user_notification')) {
        $userRead = \App\Models\UserNotification::with(['notification', 'actor'])
            ->where('id_user', $request->user()->id)
            ->whereHas('notification', function ($query): void {
                $query->where('is_read', true);
            })
            ->get()
            ->map(function ($notif): \App\Models\UserNotification {
                $notif->auction = $notif->auction();
                return $notif;
            });
    }

    $readNotifications = $auctionRead->concat($reviewRead)->concat($userRead)->sortByDesc('id_notification')->values();

    return view('pages.notifications.past', ['readNotifications' => $readNotifications]);
}

    public function markNotificationRead($notificationId)
    {
        /** @var Notification $notification */
        $notification = Notification::findOrFail($notificationId);
        $notification->is_read = true;
        $notification->save();

        return back()->with('success', 'Notification marked as read.');
    }

    public function markNotificationUnread(int $notificationId): RedirectResponse
    {
        Notification::whereKey($notificationId)->update([
            'is_read' => false,
        ]);

        return redirect()->route('users.notifications', ['user' => auth()->id()])->with('success', 'Notification marked as unread.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        // for now, only allow the user themselves to delete their account
        if (!auth()->check() || auth()->id() !== $user->id) {
            abort(403);
        }

        // Delete profile image if not default
        if ($user->picture && $user->picture !== 'default.jpg') {
            \Storage::disk('Disk2542')->delete('profile/' . $user->picture);
        }

        // Perform DELETE; the DB trigger `trg_anonymize_user_data` 
        // will convert the delete into an anonymization and prevent the actual row removal.
        $user->delete();

        // Log out and invalidate session
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Your account was deleted (anonymized).');
    }

    public function editPassword(User $user): View
    {
        if (auth()->id() !== $user->id) {
            abort(403);
        }

        return view('pages.users.change-password', ['user' => $user]);
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        if (auth()->id() !== $user->id) {
            abort(403);
        }
        
        /** @var array{current_password: string, password: string} $data */
        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'The provided password does not match our records.',
            ]);
        }

        $user->update([
            'password' => Hash::make($data['password'])
        ]);

        return redirect()->route('users.show', $user->id)->with('status', 'Password updated successfully!');
    }

    public function showBiddingHistory(Request $request, User $user): View
    {
        // Adding the same filtering logic as in show() method
        $bidStatusFilter = $request->get('bid_status', 'all');
        $auctionStateFilter = $request->get('auction_state', 'all');

        // Get all bids with filtering logic
        $allBids = $user->bids
            ->sortByDesc('date')
            ->filter(function ($bid) use ($bidStatusFilter, $auctionStateFilter): bool {
                $auction = $bid->auction;

                $highestBidAmount = $auction->bids->max('amount');
                $isWinning = $bid->amount == $highestBidAmount;

                // Exclude if auction is closed and this bid is the highest (i.e., user won)
                if ($auction->status === 'Closed' && $isWinning) {
                    return false;
                }

                // Applying auction state filter first
                if ($auctionStateFilter !== 'all') {
                    $status = strtolower($auction->status);
                    if ($status !== $auctionStateFilter) {
                        return false;
                    }
                }

                // Applying bid status filter ONLY for open auctions
                if ($auction->status === 'Open') {
                    if ($bidStatusFilter === 'winning' && !$isWinning) {
                        return false;
                    }
                    if ($bidStatusFilter === 'losing' && $isWinning) {
                        return false;
                    }
                } elseif ($bidStatusFilter !== 'all') {
                    // For closed/canceled auctions, exclude them when filtering by winning/losing
                    return false;
                }

                return true;
            })
            ->sortByDesc(function ($bid): int {
                // Priority: Open > Closed > Canceled
                $status = $bid->auction->status;
                if ($status === 'Open') {
                    return 3;
                }
                if ($status === 'Closed') {
                    return 2;
                }
                return 1; // Canceled
            })
            ->values();

        // For card view, only show the latest bid per auction
        $uniqueBids = $allBids->unique('id_auction')->values();

        return view('pages.bids.history', [
            'user' => $user,
            'bids' => $allBids,
            'uniqueBids' => $uniqueBids,
            'bidStatusFilter' => $bidStatusFilter,
            'auctionStateFilter' => $auctionStateFilter
        ]);
    }


    public function showCreditPage(User $user): View
    {
        return view('pages.users.credit', ['user' => $user]);
    }

    public function addCredit(Request $request): RedirectResponse
    {
        /** @var array{amount: numeric-string, payment_method: string} $data */
        $data = $request->validate([
            'amount' => 'required|numeric|min:1|max:1000',
            'payment_method' => 'required|in:credit_card,debit_card,paypal,bank_transfer',
        ]);

        $user = auth()->user();
        if (!$user instanceof User) {
            abort(403);
        }
        $amount = (float) $data['amount'];

        $user->credit = (float) $user->credit + $amount;
        $user->save();

        return redirect()->route('users.show', ['user' => $user->id])
            ->with('success', "Successfully added " . number_format($amount, 2) . "€ to your account!");
    }
}
