<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use \Illuminate\Http\RedirectResponse;
use App\Models\User;

class AuthController extends Controller
{
    public function index(): RedirectResponse|View
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.index');
    }

    public function redirect(): RedirectResponse
    {
        return Socialite::driver('microsoft')->redirect();
    }

    public function callback(): RedirectResponse
    {
        $microsoftUser = Socialite::driver('microsoft')->user();
        $localUser = User::where('email', $microsoftUser->getEmail())->first();

        if (!$localUser) {

            $avatarPath = $this->saveUserAvatar($microsoftUser->getAvatar(), $microsoftUser->getId());

            $localUser = User::create([
                'name' => $microsoftUser->getName(),
                'email' => $microsoftUser->getEmail(),
                'password' => bcrypt(Str::random(24)),
                'role' => $this->assignRole(),
                'avatar' => $avatarPath,
            ]);
        }

        $localUser->update([
            'last_login_at' => now(),
        ]);

        if ($localUser->is_enabled === false) {
            return redirect()->route('login')->with('error', 'Uw account is uitgeschakeld. Neem contact op met de beheerder.');
        }

        Auth::login($localUser, true);

        return redirect()->route('dashboard');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'U bent uitgelogd.');
    }

    private function assignRole(): string
    {
        $userCount = User::count();

        return $userCount === 0 ? 'super_admin' : 'user';
    }

    private function saveUserAvatar($base64Image, $userId): ?string
    {

        if ($base64Image) {
            $image = str_replace('data:image/jpeg;base64,', '', $base64Image);
            $image = str_replace(' ', '+', $image);

            $imageData = base64_decode($image);

            $avatarPath = 'avatars/' . $userId . '_' . Str::random(10) . '.jpg';

            Storage::disk('public')->put($avatarPath, $imageData);

            return $avatarPath;
        }

        return null;
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = User::where('email', $credentials['email'])->first();
            $user->update([
                'last_login_at' => now(),
            ]);

            return redirect()->intended('app/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

}
