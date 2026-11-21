<?php

namespace App\Livewire\Account;

use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('My account - Ovia')]
class Profile extends Component
{
    public string $name = '';
    public string $phone = '';
    public string $email = '';

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public bool $detailsSaved = false;
    public bool $passwordSaved = false;

    public function mount(): void
    {
        $c = auth('customer')->user();

        $this->name  = $c->name;
        $this->email = (string) $c->email;
        // show 2547XXXXXXXX as 07XXXXXXXX
        $this->phone = str_starts_with($c->phone, '254') ? '0' . substr($c->phone, 3) : $c->phone;
    }

    public function updateDetails(): void
    {
        $this->detailsSaved = false;
        $c = auth('customer')->user();

        $this->validate([
            'name'  => 'required|string|max:100',
            'phone' => ['required', function ($attribute, $value, $fail) use ($c) {
                $n = Customer::normalizePhone($value);
                if (! Customer::isValidPhone($n)) {
                    $fail('Enter a valid Kenyan phone number, e.g. 0712 345 678.');
                } elseif (Customer::where('phone', $n)->where('id', '!=', $c->id)->exists()) {
                    $fail('This phone number is already registered.');
                }
            }],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('customers', 'email')->ignore($c->id)],
        ]);

        $c->update([
            'name'  => trim($this->name),
            'phone' => Customer::normalizePhone($this->phone),
            'email' => $this->email !== '' ? Str::lower(trim($this->email)) : null,
        ]);

        $this->detailsSaved = true;
    }

    public function updatePassword(): void
    {
        $this->passwordSaved = false;
        $c = auth('customer')->user();

        $this->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Enter your current password.',
            'password.confirmed'        => 'The passwords do not match.',
        ]);

        if (! Hash::check($this->current_password, $c->password)) {
            $this->addError('current_password', 'Your current password is incorrect.');
            return;
        }

        $c->update(['password' => $this->password]);

        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->passwordSaved = true;
    }

    public function render()
    {
        return view('livewire.account.profile');
    }
}