<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Forgot password - Ovia')]
class ForgotPassword extends Component
{
    public string $email = '';
    public string $message = '';
    public bool $throttled = false;

    public function send(): void
    {
        $this->validate(['email' => 'required|email'], [
            'email.required' => 'Enter your email.',
            'email.email'    => 'Enter a valid email.',
        ]);

        $status = Password::broker('customers')->sendResetLink(['email' => Str::lower(trim($this->email))]);

        $this->throttled = $status === Password::RESET_THROTTLED;

        // same answer whether or not the email exists, so nobody can probe for accounts
        $this->message = $this->throttled
            ? 'Please wait a minute before trying again.'
            : 'If an account exists for that email, we have sent a link to reset the password.';
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}