<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GuestLoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = User::firstOrCreate(
            ['email' => 'guest@example.com'],
            ['name' => 'Guest User', 'password' => bcrypt(Str::random(32))]
        );

        Auth::login($user);
        return redirect()->route('trips.index');
    }
}
