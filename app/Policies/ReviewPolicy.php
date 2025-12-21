<?php

namespace App\Policies;

use App\Models\Auction;
use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReviewPolicy
{
    /**
     * Criar review
     */
    public function create(User $user, Auction $auction): Response
    {
        // auction tem de estar fechada
        if ($auction->status !== 'Closed') {
            return Response::deny('Auction is not closed.');
        }

        // verificar bid vencedora
        /** @var \App\Models\Bid|null $highestBid */
        $highestBid = $auction->bids()
            ->orderByDesc('amount')
            ->first();

        if (!$highestBid || $highestBid->id_user !== $user->id) {
            return Response::deny('You did not win this auction.');
        }

        return Response::allow();
    }

    /**
     * Atualizar review
     */
    public function update(User $user, Review $review): Response
    {
        return $review->id_sender === $user->id
            ? Response::allow()
            : Response::deny('You cannot edit this review.');
    }

    /**
     * Apagar review
     */
    public function delete(User $user, Review $review): Response
    {
        return $review->id_sender === $user->id
            ? Response::allow()
            : Response::deny('You cannot delete this review.');
    }
}
