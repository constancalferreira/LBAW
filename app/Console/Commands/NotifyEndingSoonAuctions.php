<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Auction;
use Illuminate\Support\Facades\DB;

class NotifyEndingSoonAuctions extends Command
{
    protected $signature = 'auctions:notify-ending-soon';
    protected $description = 'Notify users when auctions are ending in 5 minutes';

    public function handle(): void
    {
        $endingSoonAuctions = Auction::where('status', 'Open')
            ->whereBetween('end_date', [
                now()->addMinutes(5),
                now()->addMinutes(6)
            ])
            ->get();

        \Log::info('Running NotifyEndingSoonAuctions command', ['count' => $endingSoonAuctions->count()]);

        foreach ($endingSoonAuctions as $auction) {
            $this->notifyEndingSoon($auction);
            $this->info("Notified ending soon: {$auction->title}");
        }

        \Log::info('NotifyEndingSoonAuctions command finished');
    }

    private function notifyEndingSoon(Auction $auction): void
    {
        $ownerId = $auction->id_user;

        $followerIds = $auction->followers()->pluck('id')->toArray();

        $bidderIds = \App\Models\Bid::where('id_auction', $auction->id)
            ->pluck('id_user')
            ->unique()
            ->toArray();

        $recipients = collect(array_merge([$ownerId], $followerIds, $bidderIds))
            ->unique()
            ->filter(fn($id): bool => $id !== null)
            ->values();

        \Log::info('Notifying ending soon', [
            'auction_id' => $auction->id,
            'recipients_count' => $recipients->count()
        ]);

        foreach ($recipients as $recipientId) {
            $already = DB::table('auction_notification')
                ->where('id_auction', $auction->id)
                ->where('id_receiver', $recipientId)
                ->where('type', 'AuctionEndingSoon')
                ->exists();

            if ($already) {
                \Log::info('Skipping already-notified recipient for AuctionEndingSoon', ['auction_id' => $auction->id, 'recipient_id' => $recipientId]);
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
                'type' => 'AuctionEndingSoon'
            ]);

            event(new \App\Events\AuctionEndingSoon($auction, $recipientId));
        }
    }
}