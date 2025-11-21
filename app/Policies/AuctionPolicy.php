<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Auction;

class AuctionPolicy
{
    /**
     * Create a new policy instance.
     */
    public function viewAny(User $user)
    {
        return $user !== null;
    }
    // maybe later we can make some users not able to see certain auctions.
}
