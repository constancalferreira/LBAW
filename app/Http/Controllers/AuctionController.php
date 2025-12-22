<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Attribute;
use App\Models\Bid;
use App\Models\Item;
use App\Models\User;
use App\Models\Category;
use App\Models\Image;
use App\Models\Follow;
use App\Models\Review;
use App\Models\AutoBid;
use App\Http\Controllers\FileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Schema;



class AuctionController extends Controller
{
    /**
     * Display a listing of all auctions.
     */
    public function index(Request $request): View
    {
        $query = Auction::with(['user', 'item.images', 'bids']);

        // Exclude closed and canceled auctions from homepage and auctions that have already ended
        $query->where('status', 'Open')
              ->where('end_date', '>', now());

        // Exclude current user's auctions
        if ($user = auth()->user()) {
            $query->where('id_user', '!=', $user->id);
        }

        $categories = Category::all();
        $auctions = $query->get();

        return view('pages.auctions.index', ['auctions' => $auctions, 'categories' => $categories]);
    }

    /**
     * Search page with filters
     */
    public function search(Request $request): View|string
    {
        $query = Auction::with(['user', 'item', 'bids']);

        $searchInput = $request->input('search');
        $search = is_string($searchInput) ? trim($searchInput) : '';
        $advanced = $request->boolean('advanced');

        // Advanced filters
        $minStart = $request->input('min_start_price');
        $maxStart = $request->input('max_start_price');
        $minMax   = $request->input('min_max_price');
        $maxMax   = $request->input('max_max_price');
        $minBid   = $request->input('min_current_bid');
        $maxBid   = $request->input('max_current_bid');

        $minStartF = is_scalar($minStart) ? floatval($minStart) : null;
        $maxStartF = is_scalar($maxStart) ? floatval($maxStart) : null;
        $minMaxF   = is_scalar($minMax)   ? floatval($minMax)   : null;
        $maxMaxF   = is_scalar($maxMax)   ? floatval($maxMax)   : null;
        $minBidF   = is_scalar($minBid)   ? floatval($minBid)   : null;
        $maxBidF   = is_scalar($maxBid)   ? floatval($maxBid)   : null;

        $advancedHasFilters =
            ($minStart !== null && $minStart !== '') ||
            ($maxStart !== null && $maxStart !== '') ||
            ($minMax !== null && $minMax !== '') ||
            ($maxMax !== null && $maxMax !== '') ||
            ($minBid !== null && $minBid !== '') ||
            ($maxBid !== null && $maxBid !== '');

        // -------------------------------
        // Full-text search com pesos
        // -------------------------------
        if ($search !== '' && $search !== '0') {
            $words = array_filter(
                explode(' ', strtolower($search)),
                fn(string $w): bool => strlen($w) >= 3
            );

            if ($words !== []) {
                $tsquery = implode(' & ', array_map(fn(string $w): string => $w . ':*', $words));

                $query->whereRaw(
                    "(setweight(to_tsvector('english', coalesce(title,'')), 'A') || " .
                        "setweight(to_tsvector('english', coalesce(description,'')), 'B')) @@ to_tsquery('english', ?)",
                    [$tsquery]
                )
                    ->orderByRaw(
                        "ts_rank(" .
                            "setweight(to_tsvector('english', coalesce(title,'')), 'A') || " .
                            "setweight(to_tsvector('english', coalesce(description,'')), 'B'), " .
                            "to_tsquery('english', ?)) DESC",
                        [$tsquery]
                    )
                    ->orderBy('end_date', 'asc');
            }
        }

        // -------------------------------
        // Advanced filters
        // -------------------------------
        if ($advanced && $advancedHasFilters) {
            if ($minStartF !== null && $minStart !== '') {
                $query->where('start_price', '>=', $minStartF);
            }
            if ($maxStartF !== null && $maxStart !== '') {
                $query->where('start_price', '<=', $maxStartF);
            }

            if ($minMaxF !== null && $minMax !== '') {
                $query->where(function ($q) use ($minMaxF): void {
                    $q->where('max_price', '>=', $minMaxF)->orWhereNull('max_price');
                });
            }
            if ($maxMaxF !== null && $maxMax !== '') {
                $query->where(function ($q) use ($maxMaxF): void {
                    $q->where('max_price', '<=', $maxMaxF)->orWhereNull('max_price');
                });
            }

            if ($minBidF || $maxBidF) {
                $query->where(function ($q) use ($minBidF, $maxBidF): void {
                    if ($minBidF !== null) {
                        $q->whereRaw("(SELECT COALESCE(MAX(amount),0) FROM bid WHERE bid.id_auction = auction.id) >= ?", [$minBidF]);
                    }
                    if ($maxBidF !== null) {
                        $q->whereRaw("(SELECT COALESCE(MAX(amount),0) FROM bid WHERE bid.id_auction = auction.id) <= ?", [$maxBidF]);
                    }
                });
            }
        }

        // -------------------------------
        // Outros filtros
        // -------------------------------
        $minPriceInput = $request->input('min_price');
        $maxPriceInput = $request->input('max_price');

        if ($category = $request->input('category')) {
            $query->where('id_category', $category);
        }
        if (is_scalar($minPriceInput) && $minPriceInput !== '') {
            $query->where('start_price', '>=', floatval($minPriceInput));
        }
        if (is_scalar($maxPriceInput) && $maxPriceInput !== '') {
            $query->where('start_price', '<=', floatval($maxPriceInput));
        }

        if ($statuses = $request->input('status')) {
            $query->whereIn('status', $statuses);
        } else {
            $query->where('status', 'Open');
        }

        if ($conditions = $request->input('condition')) {
            $query->whereHas('item', fn($q) => $q->whereIn('condition', $conditions));
        }

        // -------------------------------
        // Sorting
        // -------------------------------
        $sort = $request->input('sort', 'ending_soon');
        switch ($sort) {
            case 'ending_soon':
                $query->where('status', 'Open')
                      ->where('end_date', '>', now())
                      ->orderBy('end_date', 'asc');
                break;
            case 'newest':
                $query->orderByRaw("CASE WHEN status = 'Open' THEN 0 ELSE 1 END")
                      ->orderBy('start_date', 'desc');
                break;
            case 'popular':
                $query->withCount('bids')
                      ->orderByRaw("CASE WHEN status = 'Open' THEN 0 ELSE 1 END")
                      ->orderBy('bids_count', 'desc');
                break;
            case 'price_low':
                $query->orderByRaw("CASE WHEN status = 'Open' THEN 0 ELSE 1 END")
                      ->orderBy('start_price', 'asc');
                break;
            case 'price_high':
                $query->orderByRaw("CASE WHEN status = 'Open' THEN 0 ELSE 1 END")
                      ->orderBy('start_price', 'desc');
                break;
        }

        $auctions = $query->get();
        $categories = Category::all();

        // -------------------------------
        // Retorno AJAX ou normal
        // -------------------------------
        if ($request->ajax()) {
            // Retorna apenas o HTML do grid, usando o partial
            return view('partials.auctions-grid', ['auctions' => $auctions])->render();
        }

        return view('pages.auctions.search', ['auctions' => $auctions, 'categories' => $categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::all();

        return view('pages.auctions.create', ['categories' => $categories]);
    }

    /**
     *  Guarda auction.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'item_name' => 'required|string|max:255',
            'condition' => 'required|string',
            'start_price' => 'required|numeric|min:0.01',
            'max_price' => 'nullable|numeric|min:' . ($request->input('start_price') + 0.01),
            'start_date' => ['required', 'date', 'after_or_equal:now'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'id_category' => 'required|exists:category,id',
            'files' => 'required|array|max:10',
            'files.*' => 'file|mimes:' . implode(',', FileController::$systemTypes['auction']) . '|max:5120',
            'new_attributes.*.title' => 'nullable|string|max:255',
            'new_attributes.*.description' => 'nullable|string|max:255',
        ]);

        $item = new Item();
        $item->name = $validated['item_name'];
        $item->condition = $validated['condition'];
        $item->save();

        $item_id = $item->id;
        $uploadedFiles = $request->file('files');

        foreach ($uploadedFiles as $file) {
            $fileName = FileController::store($file, 'auction');

            $image = new Image();
            $image->image_ref = $fileName;
            $image->id_item = $item_id;
            $image->date = now();
            $image->save();
        }

        if ($request->filled('new_attributes')) {
            foreach ($request->new_attributes as $attr) {
                $item->attributes()->create([
                    'title'       => $attr['title'] ?? '',
                    'description' => $attr['description'] ?? '',
                ]);
            }
        }

        $auction = new Auction();
        $auction->title = $validated['title'];
        $auction->description = $validated['description'];

        $auction->start_date = $validated['start_date'];
        $auction->end_date = $validated['end_date'];

        $auction->start_price = $validated['start_price'];
        $auction->max_price = $validated['max_price'];
        $auction->id_user = Auth::id();
        $auction->id_item = $item->id;
        $auction->id_category = $validated['id_category'];
        $auction->save();

        return redirect()->route('users.show', Auth::id())
            ->with('success', 'Auction "' . $auction->title . '" successfully created');
    }

    /**
     * Display the specified auction.
     */
    public function show(Auction $auction): View
    {
        // Eager load relações principais
        $auction->load([
            'category',
            'user',
            'item.images',
            'item.attributes',
            'bids.user',
            'followers',
        ]);

        // Últimos bids
        $allBids = collect($auction->bids)->sortByDesc('amount');
        $latestBids = $allBids->take(5);
        $currentBid = $allBids->max('amount') ?? $auction->start_price;
        $maxBid = $auction->max_price;

        //reviews
        $existingReview = null;
        $user = auth()->user();
        if ($user && $auction->user->id !== auth()->id()) {
            $existingReview = Review::where('id_sender', auth()->id())
                ->where('id_receiver', $auction->user->id)
                ->where('id_auction', $auction->id)
                ->first();
        }
        $allReviews = Review::where('id_receiver', $auction->user->id)
            ->with('sender')
            ->get();
        $latestReviews = $allReviews->take(2);

        return view('pages.auctions.show', ['auction' => $auction, 'latestBids' => $latestBids, 'allBids' => $allBids, 'currentBid' => $currentBid, 'maxBid' => $maxBid, 'existingReview' => $existingReview, 'allReviews' => $allReviews, 'latestReviews' => $latestReviews]);
    }

    public function follow(Request $request, Auction $auction): \Illuminate\Http\RedirectResponse
    {
        $user = $request->user();

        if (!$auction->isFollowedBy($user)) {
            $auction->followers()->attach($user->id);
            $ownerId = $auction->id_user;

            if ($ownerId && $ownerId != $user->id) {
                try {
                    $notificationId = DB::table('notification')->insertGetId([
                        'date' => now(),
                        'is_read' => false
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to create base notification', ['error' => $e->getMessage()]);
                    $notificationId = null;
                }

                $hasEnumValue = function (string $enumName, string $value): bool {
                    try {
                        $res = DB::select("SELECT 1 FROM pg_enum WHERE enumlabel = ? AND enumtypid = (SELECT oid FROM pg_type WHERE typname = ?)", [$value, $enumName]);
                        return !empty($res);
                    } catch (\Exception $ex) {
                        return false;
                    }
                };

                if ($notificationId && Schema::hasTable('auction_notification') && $hasEnumValue('auction_notification_types', 'AuctionFollow')) {
                    try {
                        DB::table('auction_notification')->insert([
                            'id_notification' => $notificationId,
                            'id_auction'      => $auction->id,
                            'id_receiver'     => $ownerId,
                            'type'            => 'AuctionFollow'
                        ]);
                    } catch (\Exception $e) {
                        \Log::warning('Could not insert auction_notification', ['error' => $e->getMessage()]);
                    }
                } else {
                    \Log::info('Skipping auction_notification insert: table or enum missing');
                }

                try {
                    $followerName = $user->name ?? 'Someone';
                    event(new \App\Events\AuctionFollowed($auction, $user->id, $followerName, $ownerId));
                } catch (\Exception $e) {
                    \Log::error('Broadcasting failed: ' . $e->getMessage());
                }
            }
        }

        return back();
    }
    public function unfollow(Request $request, Auction $auction): RedirectResponse
    {
        $user = $request->user();

        if ($auction->isFollowedBy($user)) {
            $auction->followers()->detach($user->id);
        }

        return back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Auction $auction): View
    {
        // Only owner and admin
        Gate::authorize('update', $auction);

        return view('pages.auctions.edit', ['auction' => $auction]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Auction $auction): RedirectResponse
    {
        $user = Auth::guard('admin')->user() ?? Auth::user();
        Gate::forUser($user)->authorize('update', $auction);

        $data = $request->validate([
            // Auction
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_price' => 'required|numeric|min:1',
            'max_price' => 'nullable|numeric|min:1',
            'start_date' => ['required', 'date'],
            'end_date' => 'required|date|after:start_date',
            'id_category' => 'required|exists:category,id',

            // Item
            'item_name' => 'required|string|max:255',
            'condition' => 'required|string|max:255',

            // Imagens
            'new_images.*' => 'nullable|image|max:4096',
            'images.*' => 'nullable|image|max:4096',
            'remove_images' => 'nullable|array',

            // Atributos
            'remove_attributes' => 'nullable|array',
            'attributes.*.title' => 'nullable|string|max:255',
            'attributes.*.description' => 'nullable|string|max:255',
            'new_attributes.*.title' => 'nullable|string|max:255',
            'new_attributes.*.description' => 'nullable|string|max:255',
        ]);

        /* ----------------------------------------------------
        * 1. Atualizar Auction
        * ---------------------------------------------------- */
        $auction->update([
            'title'       => $data['title'],
            'description' => $data['description'],
            'start_price' => $data['start_price'],
            'max_price'   => $data['max_price'],
            'start_date' => $data['start_date'],
            'end_date'    => $data['end_date'],
            'id_category' => $data['id_category'],
        ]);

        /* ----------------------------------------------------
        * 2. Atualizar Item
        * ---------------------------------------------------- */
        $item = $auction->item;
        $item->update([
            'name' => $data['item_name'],
            'condition' => $data['condition'],
        ]);

        /* ----------------------------------------------------
        * 3. Imagens
        * ---------------------------------------------------- */
        // Remover imagens
        if ($request->filled('remove_images')) {
            $item->images()->whereIn('id', $request->remove_images)->delete();
        }

        // Atualizar imagens existentes
        if ($request->hasFile('images')) {
            foreach ($request->images as $id => $file) {
                $img = $item->images()->find($id);
                if ($img) {
                    $img->image_ref = FileController::store($file, 'auction');
                    $img->save();
                }
            }
        }

        // Adicionar novas imagens (até máximo 10)
        $existingImages = $item->images()->count();
        if ($request->hasFile('new_images')) {
            foreach ($request->new_images as $file) {
                if ($existingImages >= 10) {
                    break;
                }
                $item->images()->create([
                    'image_ref' => FileController::store($file, 'auction'),
                    'date' => now(),
                ]);
                $existingImages++;
            }
        }

        /* ----------------------------------------------------
        * 4. Atributos
        * ---------------------------------------------------- */
        // --- REMOVER ATRIBUTOS PRIMEIRO ---
        $removeIds = $request->input('remove_attributes', []);
        if (!empty($removeIds)) {
            $item->attributes()->whereIn('id', $removeIds)->delete();
        }

        // --- ATUALIZAR ATRIBUTOS EXISTENTES ---
        $existingAttributes = $request->input('attributes', []);
        foreach ($existingAttributes as $attrId => $attrData) {
            // Garantir que o atributo não foi removido
            if (in_array($attrId, $removeIds)) {
                continue;
            }

            $attribute = $item->attributes()->where('id', $attrId)->first();
            if ($attribute) {
                $attribute->update([
                    'title' => $attrData['title'] ?? $attribute->title,
                    'description' => $attrData['description'] ?? $attribute->description,
                ]);
            }
        }

        // --- ADICIONAR NOVOS ATRIBUTOS ---
        $existingCount = $item->attributes()->count();
        $newAttributes = $request->input('new_attributes', []);
        foreach ($newAttributes as $attrData) {
            if ($existingCount >= 10) {
                break;
            }

            // Evitar criar atributos vazios
            if (empty($attrData['title']) && empty($attrData['description'])) {
                continue;
            }

            $item->attributes()->create([
                'title' => $attrData['title'] ?? null,
                'description' => $attrData['description'] ?? null,
            ]);
            $existingCount++;
        }

        return redirect()
            ->route('auctions.show', $auction->id)
            ->with('success', 'Auction updated successfully.');
    }

    /**
     *  Change state
     */
    public function change(Auction $auction): RedirectResponse
    {
        Gate::authorize('changeState', $auction);
        $startDate = \Carbon\Carbon::parse($auction['start_date']);
        if ($startDate->isPast()) {
            $startDate = \Carbon\Carbon::now();
        }
        $auction['start_date'] = $startDate;

        if ($auction->status === 'Open') {
            $auction->status = 'Canceled';
            $auction->save();

            $followerIds = $auction->followers()->pluck('id')->toArray();

            foreach ($followerIds as $recipientId) {
                $notificationId = DB::table('notification')->insertGetId([
                    'date' => now(),
                    'is_read' => false
                ]);

                DB::table('auction_notification')->insert([
                    'id_notification' => $notificationId,
                    'id_auction' => $auction->id,
                    'id_receiver' => $recipientId,
                    'type' => 'AuctionCanceled'
                ]);

                event(new \App\Events\AuctionCanceled($auction, $recipientId));
            }

            return back()->with('success', 'Auction canceled and followers notified.');
        }
        

        // If we're re-opening the auction
        if ($auction->status === 'Canceled') {
            $auction->status = 'Open';
            $auction->save();

            return back()->with('success', 'Auction status updated successfully.');
        }

        $auction->save();

        return back()->with('success', 'Auction status updated successfully.');
    }

    public function destroy(Auction $auction): RedirectResponse
    {

        Gate::authorize('delete', $auction);


        $ownerId = $auction->id_user;
        $followerIds = $auction->followers()->pluck('id')->toArray();

        \Log::info('Deleting auction - notifying owner and followers', ['auction' => $auction->id, 'owner' => $ownerId, 'followers' => $followerIds]);

        $recipients = collect(array_merge([$ownerId], $followerIds))->unique()->values();

        foreach ($recipients as $recipientId) {
            \Log::info('Sending AuctionCanceled (delete) to recipient', ['auction' => $auction->id, 'recipient' => $recipientId]);

            $notificationId = DB::table('notification')->insertGetId([
                'date' => now(),
                'is_read' => false
            ]);

            DB::table('auction_notification')->insert([
                'id_notification' => $notificationId,
                'id_auction' => $auction->id,
                'id_receiver' => $recipientId,
                'type' => 'AuctionCanceled'
            ]);

            event(new \App\Events\AuctionCanceled($auction, $recipientId));
        }

        if ($auction->item && $auction->item->images) {
            foreach ($auction->item->images as $img) {
                if ($img->image_ref && $img->image_ref !== 'default.jpg') {
                    \Storage::disk('Disk2542')->delete('auction/' . $img->image_ref);
                }
            }
        }

        $auction->delete();

        return redirect()->route('users.show', Auth::id())
            ->with('success', 'Auction and all related data deleted successfully.');
    }

    public function placeBid(Request $request, Auction $auction): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'amount' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($auction): void {
                    $min = ($auction->lastBid()?->amount ?? $auction->start_price);
                    $max = $auction->max_price ?? PHP_INT_MAX;
                    if ($value < $min) {
                        $fail('Bid too low. Minimum allowed: ' . number_format($min, 2));
                    }
                    if ($value > $max) {
                        $fail('Bid too high. Maximum allowed: ' . number_format($max, 2));
                    }
                }
            ]
        ]);

        $bid = new Bid([
            'amount' => $request->amount,
            'id_user' => $user->id,
            'id_auction' => $auction->id,
            'date' => now(),
        ]);

        $bid->setRelation('auction', $auction);

        // Use Gate::inspect to capture the denial message and show it inline
        $authResponse = Gate::inspect('create', $bid);
        if (! $authResponse->allowed()) {
            return redirect()->route('auctions.show', $auction->id)
                ->with('bid_error', $authResponse->message());
        }

        $bid->save();
        $bid->load('auction');

        $ownerId = $auction->id_user;

        $followerIds = $auction->followers()->pluck('id')->toArray();

        $previousBidderIds = \App\Models\Bid::where('id_auction', $auction->id)
            ->where('id', '<>', $bid->id)
            ->where('id_user', '<>', $user->id)
            ->where('amount', '<', $bid->amount)
            ->pluck('id_user')
            ->unique()
            ->toArray();

        $recipients = collect(array_merge([$ownerId], $followerIds, $previousBidderIds))
            ->unique()
            ->filter(fn($id): bool => $id !== null && $id != $user->id)
            ->values();

        foreach ($recipients as $recipientId) {
            if ($recipientId == $ownerId) {
                event(new \App\Events\BidPlaced($bid, $ownerId));
                continue;
            }

            $notificationId = DB::table('notification')->insertGetId([
                'date' => now(),
                'is_read' => false
            ]);

            DB::table('auction_notification')->insert([
                'id_notification' => $notificationId,
                'id_auction' => $auction->id,
                'id_receiver' => $recipientId,
                'type' => 'BidSurpassed'
            ]);

            event(new \App\Events\BidPlaced($bid, $recipientId));
        }

        if ($auction->max_price && $bid->amount >= $auction->max_price) {
            $auction->status = 'Closed';
            $auction->save();

            $auction->finalize();
        }

        return redirect()->route('auctions.show', $auction->id);
}

    public function closeAuction(Auction $auction): void {
        $auction->update(['status' => 'Closed']);

        $winningBid = Bid::where('id_auction', $auction->id)
            ->orderBy('amount', 'desc')
            ->first();

        if ($winningBid) {
            $notificationId = DB::table('notification')->insertGetId([
                'date' => now(),
                'is_read' => false
            ]);

            $type = 'AuctionWon';

            event(new \App\Events\AuctionWinned($winningBid));
        } else {
            $notificationId = DB::table('notification')->insertGetId([
                'date' => now(),
                'is_read' => false
            ]);

            $type = 'AuctionEnded';

            event(new \App\Events\AuctionEnded($auction, null));
            }
        
        DB::table('auction_notification')->insert([
            'id_notification' => $notificationId,
            'id_auction' => $auction->id,
            'id_receiver' => $auction->id_user,
            'type' => 'AuctionEnded'
        ]);
        }

    public function autoBid(Request $request, Auction $auction): RedirectResponse
    {
        $user = auth()->user();

        // Debug: ver o request
        logger('AutoBid Request', $request->all());

        $validated = $request->validate([
            'auto_bid_max' => ['required', 'numeric', 'min:0.01'],
            'auto_bid_step' => ['required', 'numeric', 'min:0.01'],
        ]);

        logger('Validated AutoBid', $validated);

        // Cria o AutoBid
        $autoBid = new AutoBid([
            'max_amount' => $validated['auto_bid_max'],
            'step'       => $validated['auto_bid_step'],
            'id_user'    => $user->id,
            'id_auction' => $auction->id,
            'date'       => now(),
        ]);

        $autoBid->setRelation('auction', $auction);
        Gate::authorize('create', $autoBid);
        $autoBid->save();

        logger('AutoBid saved', ['id' => $autoBid->id]);

        // Dispara o job para processar o auto-bid
        \App\Jobs\PlaceAutoBid::dispatch($auction->id);

        return redirect()->route('auctions.show', $auction->id);
    }

    public function adminIndex(Request $request): View
    {
        $query = Auction::with([
            'user',
            'item.images',
            'category',
            'bids'
        ]);
        $search = trim($request->input('q'));

        // Simple admin search
        if ($search !== '' && $search !== '0') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'ILIKE', "%{$search}%")
                    ->orWhereHas(
                        'user',
                        fn($u) =>
                        $u->where('username', 'ILIKE', "%{$search}%")
                            ->orWhere('email', 'ILIKE', "%{$search}%")
                    );
            });
        }

        // Status filter (admin-only power)
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $auctions = $query
            ->orderBy('start_date', 'desc')
            ->paginate(12);

        return view('pages.admin.auctions.index', ['auctions' => $auctions]);
    }
}
