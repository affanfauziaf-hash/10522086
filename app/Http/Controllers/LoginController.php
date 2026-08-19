<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function redirectToGoogle()
    {
        return $this->googleDriver()
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function googleCallback(Request $request)
    {
        if (! $request->filled('code')) {
            return redirect('/login')->with('error', 'Login Google dibatalkan. Silakan coba lagi.');
        }

        try {
            $user = $this->googleDriver()->user();
        } catch (InvalidStateException $e) {
            return redirect('/login')->with('error', 'Sesi login Google kedaluwarsa. Silakan coba lagi.');
        } catch (\Throwable $e) {
            return redirect('/login')->with('error', 'Login Google gagal. Buka ulang halaman login, lalu klik Sign in with Google.');
        }

        $email = strtolower(trim((string) ($user->getEmail() ?: $user->email)));

        $existingUser = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->where('role', 'Admin')
            ->first();

        if (!empty($existingUser)) {
            $existingUser->update([
                'google_id' => $user->getId() ?: $user->id,
                'name' => $user->getName() ?: $user->name,
                'avatar' => substr((string) ($user->getAvatar() ?: $user->avatar), 0, 255),
            ]);
            Auth::login($existingUser);
            return redirect('/dashboard');
        }

        return abort(403, 'Email Google '.$email.' tidak terdaftar sebagai Admin.');
    }

    private function googleDriver()
    {
        return Socialite::driver('google')
            ->redirectUrl(url('/callback/google'));
    }
}
