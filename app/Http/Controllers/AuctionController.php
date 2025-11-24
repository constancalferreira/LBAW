<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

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
                $query->where(function ($q) use ($search) {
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
    public function create() {}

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

        // Últimos bids
        $allBids = collect($auction->bids)->sortByDesc('date');
        $latestBids = $allBids->take(5);
        $currentBid = $allBids->max('amount') ?? $auction->start_price;
        $maxBid = $auction->max_price;

        return view('pages.auctions.show', compact(
            'auction',
            'latestBids',
            'currentBid',
            'maxBid',
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Auction $auction)
    {
        // Only owner and admin
        Gate::authorize('update', $auction);

        return view('pages.auctions.edit', compact('auction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Auction $auction)
    {
        Gate::authorize('update', $auction);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_price' => 'required|numeric|min:1',
            'max_price' => 'nullable|numeric|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'category_id' => 'required|exists:category,id',
            'item_name' => 'required|string|max:255',
            'item_condition' => 'required|string|max:255',
            'new_images.*' => 'nullable|image|max:4096',
            'images.*' => 'nullable|image|max:4096',
            'remove_images' => 'nullable|array',
            'remove_attributes' => 'nullable|array',
            'attributes.*.title' => 'nullable|string|max:255',
            'attributes.*.description' => 'nullable|string|max:255',
            'new_attributes.*.title' => 'nullable|string|max:255',
            'new_attributes.*.description' => 'nullable|string|max:255',
        ]);

        // Ajustar start_date se estiver no passado
        $startDate = \Carbon\Carbon::parse($data['start_date']);
        if ($startDate->isPast()) {
            $startDate = \Carbon\Carbon::now();
        }
        $data['start_date'] = $startDate;

        // Atualizar Auction
        $auction->update($data + ['id_category' => $request->category_id]);

        // Atualizar ou criar Item
        $item = $auction->item ?? $auction->item()->create([
            'name' => $request->item_name,
            'condition' => $request->item_condition,
        ]);

        $item->update([
            'name' => $request->item_name,
            'condition' => $request->item_condition,
        ]);

        // Remover imagens
        if ($request->filled('remove_images')) {
            \App\Models\Image::whereIn('id', $request->remove_images)->delete();
        }

        // Atualizar imagens existentes
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $id => $file) {
                if ($file->isValid() && $img = \App\Models\Image::find($id)) {
                    $imageData = file_get_contents($file->getRealPath());
                    if ($imageData) { // garante que não envia nulo
                        $img->image = 'data:image/jpeg;base64,' . base64_encode($imageData);
                        $img->save();
                    }
                }
            }
        }

        // Adicionar novas imagens (limite 10)
        $existingImages = $item->images()->count();
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $file) {
                if ($existingImages >= 10) break;
                if ($file->isValid()) {
                    $imageData = file_get_contents($file->getRealPath());
                    if ($imageData) {
                        $item->images()->create([
                            'image_ref' => 'data:image/jpeg;base64,' . base64_encode($imageData),
                            'date' => now(),
                        ]);
                        $existingImages++;
                    }
                }
            }
        }

        // Remover atributos
        if ($request->filled('remove_attributes')) {
            \App\Models\Attribute::whereIn('id', $request->remove_attributes)->delete();
        }

        // Atualizar atributos existentes
        if ($request->filled('attributes')) {
            foreach ($request->attributes as $id => $attrData) {
                if ($attr = \App\Models\Attribute::find($id)) {
                    $attr->update($attrData);
                }
            }
        }

        // Adicionar novos atributos (limite 10)
        $existingAttrs = $item->attributes()->count();
        if ($request->filled('new_attributes')) {
            foreach ($request->new_attributes as $attrData) {
                if ($existingAttrs >= 10) break;
                $item->attributes()->create($attrData);
                $existingAttrs++;
            }
        }

        return redirect()->route('auctions.show', $auction->id)
            ->with('success', 'Auction updated successfully.');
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
