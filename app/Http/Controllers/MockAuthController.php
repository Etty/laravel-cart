<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class MockAuthController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        /**
         * @var User $user
         */
        $user = User::first();

        if (!$user) {
            return redirect()->back()->with('message', 'No users found in database to mock login.');
        }

        $quote = $request->session()->get('quote');
        $cartOnLogin = env('CART_ON_LOGIN');
        if ($cartOnLogin === 'replace') {
            if ($quote) {
                $quote->delete();
            }
            $request->session()->flush();
        }

        Auth::login($user);
        $userQuote = $user->getActiveQuote();

        if ($userQuote?->id) {
            if ($cartOnLogin === 'merge' && $quote) {
                $userQuote = $userQuote->merge($quote);
            }
            $request->session()->put('quote', $userQuote);
        }

        return redirect()->back()->with('message', 'Logged in as ' . $user->name);
    }
}
