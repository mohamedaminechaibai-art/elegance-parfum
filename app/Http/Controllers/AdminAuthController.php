<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    private const MAX_TRIES = 3;

    private const LOCK_MINUTES = 5;

    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', [
            'captcha' => $this->captcha($request),
            'lockedMinutes' => $this->lockedMinutes($request),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        if ($this->lockedMinutes($request) > 0) {
            return redirect()->route('admin.login')->with('error', 'The login is locked. Wait 5 minutes.');
        }

        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'answer' => ['required', 'integer'],
        ]);

        $question = $request->session()->pull('admin_captcha');

        $human = is_array($question) && (int) $data['answer'] === $question['a'] + $question['b'];

        $signedIn = Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        if ($human && $signedIn && Auth::user()->is_admin) {
            $this->clearTries($request);
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('success', 'Welcome back.');
        }

        Auth::logout();
        $request->session()->forget('admin_captcha');

        $tries = $this->recordFailedTry($request);
        $remaining = self::MAX_TRIES - $tries;

        if ($remaining <= 0) {
            $this->lock($request);
            $this->clearTries($request);

            return redirect()->route('admin.login')
                ->withInput($request->only('email'))
                ->with('error', 'Too many wrong tries. Wait 5 minutes before trying again.');
        }

        return redirect()->route('admin.login')
            ->withInput($request->only('email'))
            ->with('error', "Wrong details. {$remaining} ".($remaining === 1 ? 'try' : 'tries').' left.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Build (or keep) the small sum that a human must answer.
     *
     * @return array{a: int, b: int}
     */
    private function captcha(Request $request): array
    {
        $question = $request->session()->get('admin_captcha');

        if (! is_array($question)) {
            $question = ['a' => random_int(2, 9), 'b' => random_int(2, 9)];
            $request->session()->put('admin_captcha', $question);
        }

        return $question;
    }

    private function triesKey(Request $request): string
    {
        return 'admin-login-tries:'.$request->ip();
    }

    private function recordFailedTry(Request $request): int
    {
        $key = $this->triesKey($request);
        $tries = (int) Cache::get($key, 0) + 1;

        // Resets the counter automatically if 5 minutes pass without reaching 3 fails
        Cache::put($key, $tries, self::LOCK_MINUTES * 60);

        return $tries;
    }

    private function clearTries(Request $request): void
    {
        Cache::forget($this->triesKey($request));
    }

    private function lockKey(Request $request): string
    {
        return 'admin-login-lock:'.$request->ip();
    }

    private function lock(Request $request): void
    {
        Cache::put($this->lockKey($request), now()->addMinutes(self::LOCK_MINUTES)->timestamp, self::LOCK_MINUTES * 60);
    }

    private function lockedMinutes(Request $request): int
    {
        $until = Cache::get($this->lockKey($request));

        if (! $until) {
            return 0;
        }

        $seconds = (int) $until - time();

        return $seconds > 0 ? (int) ceil($seconds / 60) : 0;
    }
}