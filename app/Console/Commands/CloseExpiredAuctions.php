<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Auction;

class CloseExpiredAuctions extends Command
{
    protected $signature = 'auctions:close';
    protected $description = 'Close auctions that have reached their end date';

    public function handle(): void
    {
        // Find auctions that need processing:
        // 1) Auctions whose end_date has passed
        // 2) Auctions already marked Closed (for example by a DB trigger) but missing end notifications
        $expiredAuctions = Auction::where(function($q): void {
            $q->where('end_date', '<=', now())
              ->orWhere(function($q2): void {
                  $q2->where('status', 'Closed')
                     ->whereNotExists(function($q3): void {
                         $q3->select(\DB::raw(1))
                            ->from('auction_notification as an')
                            ->whereRaw('an.id_auction = auction.id')
                            ->whereIn('an.type', ['AuctionEnded', 'AuctionWon']);
                     });
              });
        })->get();

        \Log::info('Running CloseExpiredAuctions command', ['count' => $expiredAuctions->count()]);

        foreach ($expiredAuctions as $auction) {
            if ($auction->status === 'Open') {
                $auction->finalize();
                \Log::info('Closed auction via command', ['auction_id' => $auction->id, 'title' => $auction->title]);
                $this->info("Closed: {$auction->title}");
                continue;
            }

            // If DB trigger or other process already closed the auction,
            // ensure application-level notifications/events are present.
            if ($auction->status === 'Closed') {
                $auction->ensureEndedNotifications();
                \Log::info('Ensured end notifications for already-closed auction', ['auction_id' => $auction->id, 'title' => $auction->title]);
                $this->info("Processed closed auction: {$auction->title}");
            }
        }

        \Log::info('CloseExpiredAuctions command finished');
    }
}
