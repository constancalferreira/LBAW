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
     * @param  \App\Models\Bid $bid
     * @return \Illuminate\Auth\Access\Response
     */
    public function create(User $user, Bid $bid)
    {
        /** @var \App\Models\Auction $auction */
        $auction = $bid->auction;
        /** @var float $amount */
        $amount = (float) $bid->amount;

        // Prevent blocked users from bidding
        if ($user->status === 'Blocked') {
            return Response::deny('Your account is blocked.');
        }

        //Se o user tem dinheiro suficiente
        if($bid->amount > $user->credit){
            return Response::deny('Insufficient Funds');
        }

        // Verifica se o usuário é o dono do leilão
        if ($auction->id_user === $user->id) {
            return Response::deny('As the owner of the auction you cannot bid on it.');
        }

        // Verifica se o leilão está aberto
        if ($auction->status !== 'Open') {
            return Response::deny('The auction is not open.');
        }

        // Verifica se o valor do lance é válido
        $lastBid = $auction->lastBid();
        $currentBid = $lastBid ? (float)$lastBid->amount : (float)$auction->start_price;
        $maxBid = $auction->max_price ?? PHP_INT_MAX; // opcional, se houver limite máximo

        // Se for maximum bid
        if ((float)$amount === (float)$maxBid) {
            return Response::allow();
        }

        // Allow bid equal to start price if no previous bids
        if ($amount < $currentBid || ($auction->lastBid() && $amount <= $currentBid)) {
            return Response::deny('Bid too low. Minimum allowed: ' . ($currentBid + 0.01));
        }

        if ($amount > $maxBid) {
            return Response::deny('Bid too high. Maximum allowed: ' . $maxBid);
        }

        // Verifica se o usuário já a ganhar
        if ($lastBid && $lastBid->id_user === $user->id) {
            return Response::deny('You just placed a bid. For now you are winning.');
        }

        return Response::allow();
    }
}
