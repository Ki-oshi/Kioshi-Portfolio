<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        $username = Auth::user()?->username ?? 'unknown';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info('Admin logout', ['user' => $username, 'ip' => $request->ip()]);

        return redirect()->route('login')->with('status', 'You have been logged out successfully.');
    }
}
