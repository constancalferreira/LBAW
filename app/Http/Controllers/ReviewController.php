<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Models\Auction;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Events\ReviewAuction;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Auction $auction): RedirectResponse 
    {
        Gate::authorize('create', [Review::class, $auction]);

        $request->validate([
            'title'   => 'required|string|max:30',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        // Se review já existe, redirecionar
        $existing = Review::where('id_sender', Auth::id())
            ->where('id_receiver', $auction->user->id)
            ->where('id_auction', $auction->id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already reviewed this seller.');
        }

        $review = Review::create([
            'id_sender'   => Auth::id(),
            'id_receiver' => $auction->user->id,
            'id_auction'  => $auction->id,
            'title'       => $request->title,
            'rating'      => $request->rating,
            'comment'     => $request->comment,
        ]);

        $notifId = DB::table('notification')->insertGetId([
            'date' => now(),
            'is_read' => false
        ]);

        DB::table('review_notification')->insert([
            'id_notification' => $notifId,
            'id_review' => $review->id,
            'id_receiver' => $auction->user->id,
            'type' => 'ReviewAuction'
        ]);

        event(new ReviewAuction($review));

        return redirect()->back()->with('success', 'Review submitted!');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        if ($review->id_sender !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title'   => 'required|string|max:30',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $review->update([
            'title'   => $request->title,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Review updated!');
    }

    public function destroy(Review $review): RedirectResponse
    {
        if ($review->id_sender !== Auth::id()) {
            abort(403);
        }

        $review->delete();
        return redirect()->back()->with('success', 'Review deleted!');
    }
}
