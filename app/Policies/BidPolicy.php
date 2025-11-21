<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;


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
    public function create(User $user, Bid $bid)
    {
        $auction = $bid->auction;   
        // O dono do leilão não pode dar bid
        if ($auction->id_user === $user->id) {
            return Response::deny('As the owner of the auction you cannot bid on it.');
        }

        // Admins não podem dar bid
        if ($user->admins()->exists()) {
            return Response::deny('As the admin you cannot bid on the auction.');
        }

        if($auction->lastBid() && $auction->lastBid()->id_user === $user->id){
            return Response::deny('You just placed a bid. For now you are winning.');
        }

        // Só pode dar bid se o leilão estiver aberto
        return $auction->status === 'Open';
    }
}
