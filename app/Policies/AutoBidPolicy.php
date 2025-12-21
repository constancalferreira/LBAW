<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\User;
use App\Models\AutoBid;

class AutoBidPolicy
{
    /**
     * Determine whether the given user can create an auto-bid on an auction.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AutoBid $autoBid
     * @return \Illuminate\Auth\Access\Response
     */
    public function create(User $user, AutoBid $autoBid)
    {
        $auction = $autoBid->auction;

        if (!$auction) {
            return Response::deny('Auction not found.');
        }

        // Valor e usuário do último lance
        $lastBid = $auction->lastBid();
        $lastBidAmount = $lastBid ? $lastBid->amount : $auction->start_price;
        $lastBidUserId = $lastBid ? $lastBid->id_user : null;

        if ($auction->id_user === $user->id) {
            return Response::deny('As the owner of the auction you cannot auto-bid on it.');
        }

        if ($lastBid && $lastBidUserId === $user->id) {
            return Response::deny('You are already winning this auction.');
        }

        if ($auction->status !== 'Open') {
            return Response::deny('The auction is not open.');
        }

        if (($lastBidAmount + $autoBid->step) > $user->credit) {
            return Response::deny('Insufficient funds for this step.');
        }

        if (($lastBidAmount + $autoBid->step) > $auction->max_price) {
            return Response::deny('Step is too big.');
        }

        if ($autoBid->max_amount > $auction->max_price) {
            return Response::deny('Max amount is too big.');
        }

        return Response::allow();
    }
}
