<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Image;
use App\Http\Controllers\FileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;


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
     * Show the form for creating a new resource.
     */
    public function create(){
        $categories = Category::all();

        return view('pages.auctions.create',['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'item_name' => 'required|string|max:255',
            'condition' => 'required|string',
            'start_price' => 'required|numeric|min:0.01',
            'max_price' => 'nullable|numeric|min:' . ($request->input('start_price') + 0.01),            
            'start_date' => 'nullable|date|after_or_equal:now',
            'end_date' => 'required|date|after:start_date',
            'id_category' => 'required|exists:category,id',
            'files' => 'required|array|max:10', 
            'files.*' => 'file|mimes:' . implode(',', FileController::$systemTypes['auction']) . '|max:5120',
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

        $auction = new Auction();
        $auction->title = $validated['title'];
        $auction->description = $validated['description'];

        $auction->start_date = $validated['start_date'] ?? now();
        $auction->end_date = $validated['end_date'];
        
        if ($validated['start_date'] > now()) {
            $auction->status = 'Scheduled';
        } else {
            $auction->status = 'Open';
        }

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
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $auction->update($data);

        return redirect()->back()->with('sucess', 'Leilão atualizado');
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
