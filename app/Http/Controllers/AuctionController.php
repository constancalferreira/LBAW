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
        $query = Auction::with('user');

        $search = trim($request->input('search'));
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $advanced = $request->boolean('advanced'); // 1 = advanced search, 0 = default

        if ($search) {
            if ($advanced) {
                // exact match
                $query->whereRaw('LOWER(title) = ?', [strtolower($search)]);
            } else {
                // partial match
                $query->where(function($q) use ($search) {
                    $q->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(description) LIKE ?', ['%' . strtolower($search) . '%']);
                });
            }
        }

        if ($minPrice !== null && $maxPrice !== '') {
            $query->where('start_price', '>=', $minPrice);
        }
        if ($maxPrice !== null && $minPrice !== '') {
            $query->where('max_price', '<=', $maxPrice);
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
         // Autoriza apenas o dono ou admin a editar
        Gate::authorize('update', $auction);

        return view('pages.auctions.edit', compact('auction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Auction $auction)
    {
        // Autoriza novamente
        Gate::authorize('update', $auction);

        // Validação
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_price' => 'required|numeric|min:1',
            'max_price' => 'required|numeric|gt:start_price',
            'end_date' => ['required', 'date', function ($attribute, $value, $fail) use ($auction) {
                if (strtotime($value) <= strtotime($auction->start_date)) {
                    $fail('End date must be after the auction start date.');
                }
            }],
        ]);

        

        $auction->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_price' => $data['start_price'],
            'max_price' => $data['max_price'],
            'end_date' => $data['end_date'],
        ]);


        return redirect()->back()->with('Success on updating auction');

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
