<?php

namespace App\Jobs;

use App\Models\AutoBid;
use App\Models\Bid;
use App\Models\Auction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Events\BidPlaced;

class PlaceAutoBid implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @var int auction id */
    protected int $auctionId;

    public function __construct(int $auctionId)
    {
        $this->auctionId = $auctionId;
    }

    public function handle(): void
    {
        /** @var Auction|null $auction */
        $auction = Auction::find($this->auctionId);
        if (!$auction || $auction->status !== 'Open') {
            return;
        }

        $anyBidPlaced = true;

        // Loop controlado: enquanto algum AutoBid puder dar lance
        while ($anyBidPlaced) {
            $anyBidPlaced = false;

            $lastBid = $auction->lastBid();
            $lastBidUserId = $lastBid ? $lastBid->id_user : null;
            $currentAmount = $lastBid ? $lastBid->amount : $auction->start_price;

            // Pega todos os AutoBids ativos, exceto o último usuário que deu lance
            $autoBids = $auction->autoBids()
                ->where('id_user', '!=', $lastBidUserId)
                ->orderBy('date', 'asc')
                ->get();
                
            /** @var AutoBid $autoBid */
            foreach ($autoBids as $autoBid) {
                $user = $autoBid->user;
                if (!$user) {
                    continue;
                }
                $nextAmount = $currentAmount + $autoBid->step;

                if ($nextAmount > $autoBid->max_amount ||
                    $nextAmount > $auction->max_price ||
                    $nextAmount > $user->credit) {
                    continue; // este AutoBid não pode dar lance
                }

                $bid = Bid::create([
                    'amount' => $nextAmount,
                    'id_user' => $user->id,
                    'id_auction' => $auction->id,
                    'date' => now(),
                ]);

                event(new BidPlaced($bid));

                $anyBidPlaced = true; // marca que um lance foi dado
                break; // processa apenas um lance por vez e volta ao início do while
            }
        }
    }
}
