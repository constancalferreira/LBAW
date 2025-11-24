<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AuctionController extends Controller
{
    /**
     * Display a listing of all auctions.
     */
    public function index()
    {
        // Load all auctions in db (we need to change of course)
        $auctions = Auction::with('user')->get();

        return view('pages.auctions.index', compact('auctions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
        // Eager load relações principais
        $auction->load([
            'category',
            'user',
            'item.images',
            'item.attributes',
            'bids.user'
        ]);

        // Inicializa warnings
        $warnings = [];

        // Verifica se há dados
        if (!$auction->category) {
            $warnings[] = "This auction has no category associated.";
        }

        if (!$auction->item) {
            $warnings[] = "This auction has no item associated.";
        }

        if ($auction->item && collect($auction->item->images)->isEmpty()) {
            $warnings[] = "This item has no images.";
        }

        if ($auction->item && collect($auction->item->attributes)->isEmpty()) {
            $warnings[] = "This item has no attributes.";
        }

        if (!$auction->user) {
            $warnings[] = "This auction has no seller associated.";
        }

        // Últimos bids
        $allBids = collect($auction->bids)->sortByDesc('date');
        $latestBids = $allBids->take(5);
        $currentBid = $allBids->max('amount') ?? $auction->start_price;
        $maxBid = $auction->max_price;

        if ($allBids->isEmpty()) {
            $warnings[] = "This auction has no bids yet.";
        }

        return view('pages.auctions.show', compact(
            'auction',
            'latestBids',
            'currentBid',
            'maxBid',
            'warnings'
        ));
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
}
