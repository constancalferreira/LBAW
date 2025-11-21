<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Bid;

class BidPolicy
{
    /**
     * Determine whether the given user can bid on an auction.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Bid $auction
     * @return bool
     */
    public function create(User $user, Bid $bid): bool
    {
        $auction = $bid->auction;   
        // O dono do leilão não pode dar bid
        if ($auction->id_user === $user->id) {
            return false;
        }

        // Admins não podem dar bid
        if ($user->admins()->exists()) {
            return false;
        }

        // Só pode dar bid se o leilão estiver aberto
        return $auction->status === 'Open';
    }
}
