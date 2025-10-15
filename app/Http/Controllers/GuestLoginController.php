<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GuestLoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $ts = Carbon::now()->format('Ymd-His');
        $name = "Guest {$ts}";

        $email = 'guest_'.$ts.'_'.Str::lower(Str::random(6)).'@example.com';

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => bcrypt(Str::random(32)),
        ]);
        Auth::login($user);
        return redirect()->route('trips.index');
    }
}
