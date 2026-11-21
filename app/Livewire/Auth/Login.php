<?php

namespace App\Livewire\Auth;

use App\Livewire\Concerns\RedirectsAfterAuth;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Login - Ovia')]
class Login extends Component
{
    use RedirectsAfterAuth;

    public string $identifier = '';   // phone or email
    public string $password = '';
    public bool $remember = true;

    public function login()
    {
        $this->validate([
            'identifier' => 'required|string|max:150',
            'password'   => 'required|string',
        ], [
            'identifier.required' => 'Enter your phone number or email.',
            'password.required'   => 'Enter your password.',
        ]);

        $key = Str::lower($this->identifier) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'identifier' => "Too many attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $isEmail = filter_var($this->identifier, FILTER_VALIDATE_EMAIL);
        $credentials = $isEmail
            ? ['email' => Str::lower(trim($this->identifier))]
            : ['phone' => Customer::normalizePhone($this->identifier)];
        $credentials['password'] = $this->password;

        if (! Auth::guard('customer')->attempt($credentials, $this->remember)) {
            RateLimiter::hit($key);
            throw ValidationException::withMessages([
                'identifier' => 'These details do not match our records.',
            ]);
        }

        RateLimiter::clear($key);
        session()->regenerate();

        return $this->afterAuth();
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}