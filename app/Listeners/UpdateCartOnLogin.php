<?php

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Login;

class UpdateCartOnLogin
{
    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        /** @var User $user */
        $user = $event->user;
        $request = request();

        $quote = $request->session()->get('quote');
        $cartOnLogin = env('CART_ON_LOGIN', 'replace');

        if ($cartOnLogin === 'replace') {
            if ($quote) {
                $quote->delete();
            }

            $request->session()->forget('quote');
        }

        $userQuote = $user->getActiveQuote();

        if ($cartOnLogin === 'merge') {
            if ($quote && !$userQuote) {
                $userQuote = $quote;
                $userQuote->user_id = $user->id;
                $userQuote->save();
            } else if ($quote && $userQuote) {
                $userQuote = $userQuote->merge($quote);
            }
        }

        $request->session()->put('quote', $userQuote);
    }
}
