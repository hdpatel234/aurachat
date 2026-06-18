<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Mark user online
        \App\Models\UserStatus::updateOrCreate(
            ['user_id' => Auth::id()],
            ['is_online' => true, 'last_seen' => now()]
        );

        broadcast(new \App\Events\UserPresenceChanged(Auth::id(), true, now()))->toOthers();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            $userId = Auth::id();
            // Mark user offline
            \App\Models\UserStatus::updateOrCreate(
                ['user_id' => $userId],
                ['is_online' => false, 'last_seen' => now()]
            );

            broadcast(new \App\Events\UserPresenceChanged($userId, false, now()))->toOthers();
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
