@extends('layouts.app')

@section('title', $auction->title . ' | ' . config('app.name'))

@section('content')
<div style="padding:20px;">

    <div style="display:flex; gap:40px;">

        {{-- LEFT COLUMN --}}
        <div style="width:60%;">
            @php
            $user = Auth::user();
            $isOwner = $user && $auction->user && $auction->user->id === $user->id;
            $base = $isOwner ? 'auctions' : 'admin.auctions';
            $admin = Auth::guard('admin')->user();
            @endphp
            @if($isOwner || $admin)
            <div class="button-group mb-4">
                <a href="{{ route($base.'.edit', $auction->id) }}">
                    <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
                        Edit
                    </button>
                </a>
                @if($auction->bids()->count() == 0)
                <form action="{{ route($base.'.change', $auction->id) }}" method="POST"
                    onsubmit="return confirm('{{ $auction->status == 'Open' ? 'Are you sure you want to temporarily close this auction?' : 'Are you sure you want to reopen your auction?' }}');"
                    class="inline-block m-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-yellow-600! hover:bg-yellow-700! text-white font-semibold py-2 px-4 rounded transition">
                        {{ $auction->status == 'Open' ? 'Close' : 'Reopen' }}
                    </button>
                </form>
                <form action="{{ route($base.'.destroy', $auction->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this auction?');"
                    class="inline-block m-0 p-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600! hover:bg-red-700! text-white font-semibold py-2 px-4 rounded transition">
                        Delete
                    </button>
                </form>
                @endif
            </div>
            @endif

            {{-- Category --}}
            <div style="font-size:18px; font-weight:bold; color:#888;">
                {{ $auction->category->name ?? 'No category' }}
            </div>

            {{-- Follow --}}
            <div style="margin-top:15px; display:flex; gap:15px;">
                <h4>{{ $auction->followers->count() }} Follower{{ $auction->followers->count() == 1 ? '' : 's' }}</h4>

                @auth
                @if($auction->user->id != Auth::user()->id && $auction->status == 'Open')
                @if(!$auction->isFollowedBy(Auth::user()))
                <form action="{{ route('auctions.follow', $auction) }}" method="POST">
                    @csrf
                    <button type="submit" style="background:#007b66; color:white; border:none;">
                        Follow
                    </button>
                </form>
                @else
                <form action="{{ route('auctions.unfollow', $auction) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#aa3545; color:white; border:none;">
                        Unfollow
                    </button>
                </form>
                @endif
                @endif
                @endauth

            </div>

            {{-- Title --}}
            <h1>{{ $auction->title }}</h1>

            {{-- Item name --}}
            <h3 style="margin-top:10px;">
                {{ optional($auction->item)->name ?? 'No item name available' }}
            </h3>

            {{-- IMAGES --}}
            <div style="margin-top:20px;">
                @if(optional($auction->item)->images && collect($auction->item->images)->count() > 0)
                @php $images = collect($auction->item->images); @endphp
                <div id="carousel-wrapper" style="position:relative; width:100%; max-width:450px;">
                    @foreach($images as $index => $img)
                    <img src="{{ $img->url }}"
                        class="carousel-img"
                        data-index="{{ $index }}"
                        @if($index !==0) style="display:none;" @endif>
                    @endforeach

                    @if($images->count() > 1)
                    <button id="prevImg" style="position:absolute; left:0; top:50%; transform:translateY(-50%); background:#ddd;">◀</button>
                    <button id="nextImg" style="position:absolute; right:0; top:50%; transform:translateY(-50%); background:#ddd;">▶</button>
                    @endif
                </div>
                @else
                <div style="color:#999;">No images available.</div>
                @endif
            </div>

            {{-- Condition --}}
            <h3 style="margin-top:20px;">Condition</h3>
            <div style="font-size:22px;">
                {{ $auction->item->condition ? $auction->item->condition : "No condition available." }}
            </div>

            {{-- Description --}}
            <h3 style="margin-top:20px;">Description</h3>
            <div style="font-size:22px;">
                {{ $auction->description ? $auction->description : "No description available." }}
            </div>

            {{-- Details --}}
            <h3 style="margin-top:30px;">Details</h3>
            @if(optional($auction->item)->attributes && collect($auction->item->attributes)->count() > 0)
            <ul>
                @foreach(collect($auction->item->attributes) as $attr)
                <li><strong>{{ $attr->title }}</strong>: {{ $attr->description }}</li>
                @endforeach
            </ul>
            @else
            <p style="color:#999;">No attributes available.</p>
            @endif

            @php
            $hasReview = $existingReview !== null;
            @endphp

                        {{-- Report --}}
            @auth
            @if(
            $auction->user &&
            $auction->user->id !== Auth::id()
            )
            @php
            $alreadyReported = \App\Models\Report::where('id_creator', Auth::id())
            ->where('id_auction', $auction->id)
            ->exists();
            @endphp

            @if(!$alreadyReported)
            <button
                onclick="openReportModal()"
                style="margin-top:15px;background:#dc3545;color:white;border:none;border-radius:5px;">
                Report auction
            </button>
            @else
            <p style="margin-top:15px;color:#999;font-size:14px;">
                You already reported this auction.
            </p>
            @endif
            @endif
            @endauth

            {{-- Seller --}}
            <h3 style="margin-top:30px;">Seller</h3>
            @if($auction->user)
            <div style="display:flex; align-items:center; gap:15px;">
                <img src="{{ $auction->user->getProfileImage()  }}"
                    style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
                <a href="{{ route('users.show', $auction->user->id) }}">
                    {{ $auction->user->username ?? $auction->user->name }}
                </a>

                @auth
                @if($auction->user->id != Auth::user()->id)

                <button
                    onclick="document.getElementById('review-box').style.display = document.getElementById('review-box').style.display === 'none' ? 'block' : 'none'"
                    style="background:#0077cc; color:white; border:none; border-radius:5px;">
                    {{ $hasReview ? 'Edit Review' : 'Review' }}
                </button>

                @endif
                @endauth
            </div>
            @else
            <p style="color:#999;">No seller information available.</p>
            @endif

            {{-- Review --}}
            <div id="review-box" style="display:none; margin-top:20px; padding:15px; border:1px solid #ccc; border-radius:6px;">

                <form
                    action="{{ $hasReview ? route('reviews.update', $existingReview->id) : route('reviews.store', $auction->id) }}"
                    method="POST">

                    @csrf
                    @if($hasReview)
                    @method('PATCH')
                    @endif

                    {{-- Title --}}
                    <input type="text" name="title" required
                        placeholder="Title of your review"
                        value="{{ $hasReview ? $existingReview->title : '' }}"
                        style="width:100%; padding:10px; margin-bottom:10px;">

                    {{-- Rating (5 stars) --}}
                    <div style="font-size:30px; margin-bottom:10px;">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star"
                            data-value="{{ $i }}"
                            style="cursor:pointer; color:{{ $hasReview && $i <= $existingReview->rating ? '#ffcc00' : '#ccc' }};">
                            ★
                            </span>
                            @endfor
                    </div>
                    <input type="number" name="rating" id="rating-input"
                        value="{{ $hasReview ? $existingReview->rating : 0 }}"
                        min="1" max="5"
                        required
                        style="opacity:0; width:1px; height:1px; position:absolute;">

                    {{-- Comment --}}
                    <textarea name="comment" rows="3" style="width:100%; padding:10px;"
                        placeholder="Write a comment (optional)...">{{ $hasReview ? $existingReview->comment : '' }}</textarea>

                    <div style="margin-top:10px; display:flex; gap:10px;">
                        <button type="submit" style="background:#28a745; color:white; border:none; border-radius:5px;">
                            Submit
                        </button>

                        <button type="button" onclick="document.getElementById('review-box').style.display='none';"
                            style="background:#aaa; color:white; border:none; border-radius:5px;">
                            Cancel
                        </button>


                    </div>

                </form>
                @if($hasReview)
                <form action="{{ route('reviews.destroy', $existingReview->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#dc3545; color:white; border:none; border-radius:5px;">
                        Delete
                    </button>
                </form>
                @endif
            </div>

            {{--See Reviews--}}
            <h3 style="margin-top:40px;">Latest Reviews</h3>

            @if($latestReviews->count() > 0)

            {{-- Mostrar só as duas mais recentes --}}
            <div id="latest-reviews">
                @foreach($latestReviews as $review)
                <div style="border:1px solid #ddd; padding:12px; margin-bottom:10px; border-radius:6px;">
                    <h4>{{ $review->title }}</h4>

                    <a href="{{ route('users.show', $review->sender->id) }}">
                        {{ $review->sender->username ?? $review->sender->name }}
                    </a>

                    <div style="color:#ffcc00; font-size:20px;">
                        @for($i = 1; $i <= 5; $i++)
                            <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                            @endfor
                    </div>

                    <p style="margin-top:5px;">{{ $review->comment }}</p>
                </div>
                @endforeach
            </div>

            {{-- Todas as reviews (inicialmente escondidas) --}}
            <div id="all-reviews" style="display:none;">
                @foreach($allReviews as $review)
                <div style="border:1px solid #ddd; padding:12px; margin-bottom:10px; border-radius:6px;">
                    <h4>{{ $review->title }}</h4>

                    <a href="{{ route('users.show', $review->sender->id) }}">
                        {{ $review->sender->username ?? $review->sender->name }}
                    </a>

                    <div style="color:#ffcc00; font-size:20px;">
                        @for($i = 1; $i <= 5; $i++)
                            <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                            @endfor
                    </div>

                    <p style="margin-top:5px;">{{ $review->comment }}</p>
                </div>
                @endforeach
            </div>

            {{-- Botão para mostrar tudo --}}
            @if($allReviews->count() > 2)
            <button id="toggle-reviews"
                style="background:#007bff; color:white; border:none; margin-top:10px; border-radius:5px;">
                Show All Reviews
            </button>
            @endif

            @else
            <p style="color:#999;">No reviews yet.</p>
            @endif

        </div>

        {{-- RIGHT COLUMN --}}
        <div style="width:35%; border-left:1px solid #ddd; padding-left:20px;">

            @if($auction->start_date > now())
            {{-- start Date --}}
            <h3>Starts on:</h3>
            <div>{{ $auction->start_date }}</div>
            @else
            {{-- Countdown --}}
            <h3 style="margin-top:20px;">Time remaining</h3>
            <div id="countdown" data-end="{{ $auction->end_date }}" style="font-size:20px;"></div>
            @endif


            <h4 style="margin-top:20px;">Start Price</h4>
            <div>
                {{ $auction->start_price ? "€ ".$auction->start_price : "No value available." }}
            </div>

            {{-- Max Bid --}}
            <h4 style="margin-top:20px;">Buy now Price</h4>
            <div>
                {{ $maxBid ? "€ $maxBid" : "No value available." }}
            </div>


            {{-- Current Bid --}}
            <h3 style="margin-top:20px;">Current Bid</h3>
            <div style="font-size:24px;">
                {{ $auction->lastBid()?->amount ? '€ '.$auction->lastBid()?->amount : 'No bids yet' }}
            </div>
            @php
            $userIsWinning = Auth::check() && $auction->lastBid() && $auction->lastBid()->id_user === Auth::id();
            @endphp

            {{-- Bid form --}}
            <form action="{{ route('auctions.bid', $auction) }}" method="POST">
                @csrf

                {{-- Valor do user --}}
                <input type="hidden" name="auction_id" value="{{ $auction->id }}">

                {{-- Campo do value --}}
                <input type="number"
                    name="amount"
                    step="1"
                    style="width:100%;padding:10px;margin-bottom:10px;"
                    placeholder="Your bid..."
                    required>

                {{-- Submit bid button --}}
                <button type="submit"
                    style="background:#4CAF50;color:white;border:none;"
                    @if(
                    $auction->status !== 'Open' ||
                    !$user ||
                    ($auction->user && $auction->user->id === $user->id) ||
                    $userIsWinning ||
                    $auction->start_date>now()
                    )disabled @endif>
                    Bid
                </button>

                {{-- Mensage --}}
                @if($auction->status !== 'Open')
                <div style="color:red; margin-top:8px;">This auction is not open.</div>
                @elseif($auction->start_date>now())
                <div style="color:red; margin-top:8px;">This auction has not started yet.</div>
                @elseif(!$user)
                <div style="color:red; margin-top:8px;">You must log in to bid.</div>
                @elseif($auction->user && $auction->user->id === $user->id)
                <div style="color:red; margin-top:8px;">You are the owner; you cannot bid.</div>
                @elseif($userIsWinning)
                <div style="color:green; margin-top:8px;">You are winning! No need to bid.</div>
                @endif
            </form>

            {{-- Last Bidders --}}
            <h3 style="margin-top:30px;">Latest Bidders</h3>

            @if($latestBids->count() > 0)
            {{-- Lista curta (5) --}}
            <ul id="latest-bids">
                @foreach($latestBids as $bid)
                @php $isDeletedBidder = $bid->user && $bid->user->status === 'Deleted'; @endphp
                <li>
                    @if($isDeletedBidder)
                        <em class="text-gray-300">{{ $bid->user->name ?? 'Deleted user' }} — € {{ $bid->amount }}</em>
                    @else
                        {{ $bid->user->name ?? 'Unknown user' }} — € {{ $bid->amount }}
                    @endif
                </li>
                @endforeach
            </ul>

            {{-- Lista completa (escondida no início) --}}
            <ul id="all-bids" style="display:none;">
                @foreach($allBids as $bid)
                @php $isDeletedBidder = $bid->user && $bid->user->status === 'Deleted'; @endphp
                <li>
                    @if($isDeletedBidder)
                        <em class="text-gray-500">{{ $bid->user->name ?? 'Deleted user' }} — € {{ $bid->amount }}</em>
                    @else
                        {{ $bid->user->name ?? 'Unknown user' }} — € {{ $bid->amount }}
                    @endif
                </li>
                @endforeach
            </ul>

            {{-- Botão só aparece se houver mais de 5 --}}
            @if($allBids->count() > 5)
            <button id="toggle-bids"
                style="background:#007bff; color:white; border:none; margin-top:10px;">
                Show All Bids
            </button>
            @endif
            @else
            <p style="color:#999;">No bids yet.</p>
            @endif

        </div>

    </div>
</div>

<script>
    window.auctionId = {{ $auction->id }};
</script>


{{-- Report modal --}}
<div id="report-modal"
     style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
            background:rgba(0,0,0,0.5);z-index:999;">

    <div style="background:white;width:400px;max-width:90%;
                margin:10% auto;padding:20px;border-radius:8px;">

        <h3>Report auction</h3>

        <form action="{{ route('reports.store', $auction->id) }}" method="POST">
            @csrf

            <textarea
                name="reason"
                required
                rows="4"
                placeholder="Describe the reason for your report..."
                style="width:100%;padding:10px;margin-top:10px;"></textarea>

            <div style="margin-top:15px;display:flex;gap:10px;justify-content:flex-end;">
                <button type="button"
                        onclick="closeReportModal()"
                        style="background:#aaa;color:white;border:none;border-radius:4px;">
                    Cancel
                </button>

                <button type="submit"
                        style="background:#dc3545;color:white;border:none;border-radius:4px;">
                    Submit report
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Report --}}
<script>
    function openReportModal() {
        document.getElementById('report-modal').style.display = 'block';
    }

    function closeReportModal() {
        document.getElementById('report-modal').style.display = 'none';
    }
</script>

{{-- Carousel JS --}}
<script>
    const imgs = document.querySelectorAll('.carousel-img');
    let current = 0;

    function showImg(i) {
        imgs.forEach(img => img.style.display = 'none');
        imgs[i].style.display = 'block';
    }
    const prev = document.getElementById('prevImg');
    const next = document.getElementById('nextImg');
    if (prev && next) {
        prev.onclick = () => {
            current = (current - 1 + imgs.length) % imgs.length;
            showImg(current);
        }
        next.onclick = () => {
            current = (current + 1) % imgs.length;
            showImg(current);
        }
    }
</script>

{{-- All Bids --}}
<script>
    const btn = document.getElementById('toggle-bids');
    if (btn) {
        btn.addEventListener('click', () => {
            const all = document.getElementById('all-bids');
            const latest = document.getElementById('latest-bids');

            const isHidden = all.style.display === 'none';

            all.style.display = isHidden ? 'block' : 'none';
            latest.style.display = isHidden ? 'none' : 'block';

            btn.textContent = isHidden ? 'Show Less' : 'Show All Bids';
        });
    }
</script>

{{-- All Reviews --}}
<script>
    const btnRev = document.getElementById('toggle-reviews');
    if (btnRev) {
        btnRev.addEventListener('click', () => {
            const all = document.getElementById('all-reviews');
            const latest = document.getElementById('latest-reviews');

            const isHidden = all.style.display === 'none';

            all.style.display = isHidden ? 'block' : 'none';
            latest.style.display = isHidden ? 'none' : 'block';

            btnRev.textContent = isHidden ? 'Show Less' : 'Show All Reviews';
        });
    }
</script>

{{-- Countdown JS --}}
<script>
    const countdown = document.getElementById('countdown');
    const end = new Date(countdown.dataset.end);

    function updateCountdown() {
        const now = new Date();
        let diff = end - now;
        if (diff <= 0) {
            countdown.textContent = "Finished";
            return;
        }
        const d = Math.floor(diff / 86400000);
        const h = Math.floor((diff % 86400000) / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        countdown.textContent = `${d}d ${h}h ${m}m ${s}s`;
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>

{{-- Stars --}}
<script>
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('rating-input');

    stars.forEach(star => {
        star.addEventListener('click', () => {
            const value = star.dataset.value;
            ratingInput.value = value;

            stars.forEach(s => {
                s.style.color = s.dataset.value <= value ? '#ffcc00' : '#ccc';
            });
        });
    });
</script>

@endsection