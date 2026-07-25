<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\Factory as SocialiteFactory;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class SocialAuthController extends Controller
{
    private const ALLOWED = ['google', 'facebook'];

    public function __construct(
        private SocialiteFactory $socialite
    ) {}

    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED, true), 404);

        $clientId = config("services.{$provider}.client_id");
        $clientSecret = config("services.{$provider}.client_secret");

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => ucfirst($provider) . ' login is not configured. Add '
                        . strtoupper($provider) . '_CLIENT_ID and '
                        . strtoupper($provider) . '_CLIENT_SECRET to your .env file, then run: php artisan config:clear',
                ]);
        }

        return $this->socialite->driver($provider)->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::ALLOWED, true), 404);

        try {
            $socialUser = $this->socialite->driver($provider)->user();
        } catch (InvalidStateException $e) {
            return redirect()
                ->route('login')
                ->withErrors(['login' => 'Login session expired. Please try again.']);
        } catch (Throwable $e) {
            return redirect()
                ->route('login')
                ->withErrors(['login' => 'Unable to sign in with ' . ucfirst($provider) . '. Check app settings or try again.']);
        }

        $providerId = (string) $socialUser->getId();
        $email = $socialUser->getEmail();
        $name = $socialUser->getName()
            ?: $socialUser->getNickname()
            ?: 'Customer';
        $avatar = $socialUser->getAvatar();

        $customer = Customer::query()
            ->where('provider', $provider)
            ->where('provider_id', $providerId)
            ->first();

        if (!$customer && $email) {
            $existing = Customer::query()->where('email', $email)->first();
            if ($existing) {
                $existing->update([
                    'provider' => $provider,
                    'provider_id' => $providerId,
                    'avatar' => $avatar ?? $existing->avatar,
                    'is_verified' => true,
                    'name' => $existing->name ?: $name,
                ]);
                $customer = $existing->fresh();
            }
        }

        if (!$customer) {
            if (!$email) {
                $email = $this->makePlaceholderEmail($provider, $providerId);
            }

            $customer = Customer::create([
                'name' => $name,
                'email' => $email,
                'phone' => null,
                'password' => null,
                'provider' => $provider,
                'provider_id' => $providerId,
                'avatar' => $avatar,
                'is_verified' => true,
                'is_active' => true,
            ]);
        }

        if (!$customer->is_active) {
            return redirect()
                ->route('login')
                ->withErrors(['login' => 'Your account is disabled. Contact support.']);
        }

        auth('customer')->login($customer, true);
        request()->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    private function makePlaceholderEmail(string $provider, string $providerId): string
    {
        $base = $provider . '_' . $providerId . '@customers.local';
        $email = $base;
        $i = 0;
        while (Customer::query()->where('email', $email)->exists()) {
            $i++;
            $email = Str::beforeLast($base, '@') . '_' . $i . '@customers.local';
        }

        return $email;
    }
}
