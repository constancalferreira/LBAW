<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Auction;
use Illuminate\Auth\Access\Response;


class AuctionPolicy
{
    /**
     * Create a new policy instance.
     */
    public function update(User $user, Auction $auction)
    {
        // para ja só o dono pode editar
        if($auction->id_user === $user->id){
            return Response::allow();
        }

        return Response::deny("You are not the owner of this auction");

    }
    // maybe later we can make some users not able to see certain auctions.
    public function changeState(User $user, Auction $auction)
    {
        if($auction->bids()->count() > 0){
            return Response::deny('This auction has bids and its state cannot be changed.');
        }

        if($auction->status == 'Open' || $auction->status == 'Canceled' )
        {
            return Response::allow();
        }

        return Response::deny('nao da');
    }

    public function delete(User $user, Auction $auction)
    {
        // apenas o dono e se não houver bids
        if ($auction->id_user === $user->id && $auction->bids()->count() == 0) {
            return Response::allow();
        }

        return Response::deny('You cannot delete this auction because it has bids or you are not the owner.');
    }
}
