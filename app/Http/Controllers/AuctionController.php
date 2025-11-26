<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\Item;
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
        $query = \App\Models\Auction::with('user');

        $search = trim($request->input('search'));
        $advanced = $request->boolean('advanced');

        // Advanced ranges
        $minStart = $request->input('min_start_price');
        $maxStart = $request->input('max_start_price');
        $minMax   = $request->input('min_max_price');
        $maxMax   = $request->input('max_max_price');
        $minBid   = $request->input('min_current_bid');
        $maxBid   = $request->input('max_current_bid');

        /* -----------------------------------
        * FULL-TEXT SEARCH (GIN index)
        * ----------------------------------- */
        if ($search) {
            // Usa o tsvector já indexado (auction_search)
            $tsquery = implode(' & ', array_map(function ($w) {
                return $w . ':*';
            }, explode(' ', strtolower($search))));

            $query
                ->whereRaw("tsvectors @@ to_tsquery('english', ?)", [$tsquery])
                ->orderByRaw("ts_rank(tsvectors, to_tsquery('english', ?)) DESC", [$tsquery])
                ->orderBy('end_date', 'asc'); // fallback natural
        }

        /* -----------------------------------
        * ADVANCED SEARCH
        * ----------------------------------- */
        if ($advanced) {

            if ($minStart !== null && $minStart !== '') {
                $query->where('start_price', '>=', floatval($minStart));
            }

            if ($maxStart !== null && $maxStart !== '') {
                $query->where('start_price', '<=', floatval($maxStart));
            }

            if ($minMax !== null && $minMax !== '') {
                $query->where(function ($q) use ($minMax) {
                    $q->where('max_price', '>=', floatval($minMax))
                        ->orWhereNull('max_price');
                });
            }

            if ($maxMax !== null && $maxMax !== '') {
                $query->where(function ($q) use ($maxMax) {
                    $q->where('max_price', '<=', floatval($maxMax))
                        ->orWhereNull('max_price');
                });
            }

            // Subquery da highest bid para filtrar current bid
            if ($minBid || $maxBid) {
                $query->where(function ($q) use ($minBid, $maxBid) {

                    if ($minBid !== null && $minBid !== '') {
                        $q->whereRaw(
                            "(SELECT MAX(b.amount) FROM bid b WHERE b.id_auction = auction.id) >= ?",
                            [floatval($minBid)]
                        );
                    }

                    if ($maxBid !== null && $maxBid !== '') {
                        $q->whereRaw(
                            "(SELECT MAX(b.amount) FROM bid b WHERE b.id_auction = auction.id) <= ?",
                            [floatval($maxBid)]
                        );
                    }
                });
            }
        }

        /* -----------------------------------
        * ORDER BY DEFAULT (no search)
        * end_date (uses BRIN index)
        * ----------------------------------- */
        if (!$search) {
            $query->orderBy('end_date', 'asc');
        }

        $auctions = $query->get();
        return view('pages.auctions.index', compact('auctions'));
    }

    /**
     *  Cria auction
     */
    public function create()
    {
        $auction = new Auction();
        $auction->item = null; // impede erros no blade
        $auction->start_date = now();
        $auction->end_date = now()->addDay();

        return view('pages.auctions.edit', compact('auction'));
    }

    /**
     *  Guarda auction.
     */
    public function store(Request $request)
    {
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
            'new_attributes.*.title' => 'nullable|string|max:255',
            'new_attributes.*.description' => 'nullable|string|max:255',
        ]);

        // Ajustar start_date se estiver no passado
        $startDate = \Carbon\Carbon::parse($data['start_date']);
        if ($startDate->isPast()) {
            $startDate = \Carbon\Carbon::now();
        }
        $data['start_date'] = $startDate;

        // Criar Item primeiro
        $item = Item::create([
            'name' => $data['item_name'],
            'condition' => $data['item_condition'],
        ]);

        // Agora criar Auction com id_item
        $auction = Auction::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_price' => $data['start_price'],
            'max_price' => $data['max_price'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'id_category' => $data['category_id'],
            'id_user' => auth()->id(),
            'id_item' => $item->id,
        ]);

        // Imagens
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $file) {
                $imageData = file_get_contents($file->getRealPath());
                if ($imageData) {
                    $item->images()->create([
                        'image_ref' => 'data:image/jpeg;base64,' . base64_encode($imageData),
                        'date' => now(),
                    ]);
                }
            }
        }

        // Atributos
        if ($request->filled('new_attributes')) {
            foreach ($request->new_attributes as $attr) {
                $item->attributes()->create([
                    'title'       => $attr['title'] ?? '',
                    'description' => $attr['description'] ?? '',
                ]);
            }
        }

        return redirect()->route('auctions.show', $auction->id)
            ->with('success', 'Auction created successfully.');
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
        Gate::authorize('delete', $auction);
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
