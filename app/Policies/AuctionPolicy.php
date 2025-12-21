<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Administrator;
use App\Models\Auction;
use Illuminate\Auth\Access\Response;


class AuctionPolicy
{
    /**
     * Create a new policy instance.
     */
    public function update(User|Administrator $user, Auction $auction): Response
    {
        // for owner and administrators
        if($auction->id_user === $user->id || $user instanceof Administrator){
            return Response::allow();
        }

        return Response::deny("You cannot update this auction.");

    }

    // maybe later we can make some users not able to see certain auctions.
    public function changeState(User|Administrator $user, Auction $auction): Response
    {

        if($auction->bids()->count() > 0){
            return Response::deny('This auction has bids and its state cannot be changed.');
        }

        if(($auction->status == 'Open' || $auction->status == 'Canceled') && ($user instanceof Administrator || $auction->id_user === $user->id))
        {
            return Response::allow();
        }

        return Response::deny('You cannot change the state.');
    }

    public function delete(User|Administrator $user, Auction $auction): Response
    {
        // apenas o dono e se não houver bids
        if ($user instanceof Administrator || ($auction->id_user === $user->id && $auction->bids()->count() == 0)) {
            return Response::allow();
        }

        return Response::deny('You cannot delete this auction because it has bids or you are not the owner.');
    }
}
