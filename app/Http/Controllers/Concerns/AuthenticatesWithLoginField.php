<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

trait AuthenticatesWithLoginField
{
    /**
     * Authenticate an account by email or name using plain-text comparison.
     *
     * @param  class-string<Model>  $modelClass
     */
    protected function attemptLoginWithField(
        Request $request,
        string $guard,
        string $modelClass,
        string $throttlePrefix,
        string $redirectRoute,
        string $tooManyMessage,
        string $invalidMessage,
    ): RedirectResponse {
        $request->merge([
            'login' => trim((string) ($request->input('login') ?? $request->input('email', ''))),
        ]);

        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = $throttlePrefix.':'.Str::lower($credentials['login']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'login' => str_replace(':seconds', (string) $seconds, $tooManyMessage),
            ])->onlyInput('login', 'email');
        }

        $account = $modelClass::where('email', $credentials['login'])
            ->orWhere('name', $credentials['login'])
            ->first();

        if ($account && hash_equals((string) $account->password, (string) $credentials['password'])) {
            Auth::guard($guard)->login($account, $request->boolean('remember'));
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $intended = $request->session()->pull('url.intended');
            if ($intended) {
                $path = parse_url($intended, PHP_URL_PATH) ?? '';
                $isAdminPath = $path === '/admin' || str_starts_with($path, '/admin/');

                if (($guard === 'admin' && $isAdminPath) || ($guard !== 'admin' && ! $isAdminPath)) {
                    return redirect()->to($intended);
                }
            }

            return redirect()->route($redirectRoute);
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'login' => $invalidMessage,
        ])->onlyInput('login', 'email');
    }
}
