<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class AuctionController extends Controller
{
    /**
     * Display a listing of all auctions.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Auction::class);

        $query = Auction::with('user');

        $search = $request->input('search');
        $exact  = $request->boolean('exact');       
        $minPrice = $request->input('min_price'); 
        $maxPrice = $request->input('max_price'); 
        if ($search) {
            if ($exact) {
                // Exact Match Search
                $query->where('title', $search);
            } else {
                // Full Text Search (partial match)
                $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(description) LIKE ?', ['%' . strtolower($search) . '%']);
                });
            }
        }

        if ($minPrice) {
            $query->where('start_price', '>=', $minPrice);
        }
        if ($maxPrice) {
            $query->where('start_price', '<=', $maxPrice);
        }

        $auctions = $query->orderBy('start_date', 'desc')->get();

        return view('pages.auctions.index', compact('auctions'));
    }

    /**
     * Determina se o utilizador pode realizar a bid
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified auction.
     */
    public function show(Auction $auction)
    {
        $auction->load('user'); // eager load seller and bids
        return view('pages.auctions.show', compact('auction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Auction $auction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Auction $auction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Auction $auction)
    {
        //
    }


    public function placeBid(Request $request, Auction $auction)
    {
        $user = auth()->user();

        $request->validate([
            'amount' => 'required|numeric|min:' . (($auction->lastBid()?->amount ?? $auction->start_price) + 1),
        ]);

        $bid = new Bid([
            'amount' => $request->amount,
            'id_user' => $user->id,
            'id_auction' => $auction->id,
            'date' => now(),
        ]);

        // Make sure auction is loaded in the bid so the policy can access it
        $bid->setRelation('auction', $auction);

        // Gate check
        Gate::authorize('create', $bid);

        $bid->save();

        return redirect()->route('auctions.show', $auction->id);
    }

}   
