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

        Auth::login($user);

        return redirect()->back()->with('message', 'Logged in as ' . $user->name);
    }
}
