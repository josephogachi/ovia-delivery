<?php

namespace App\Livewire\Auth;

use App\Livewire\Concerns\RedirectsAfterAuth;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Create account - Ovia')]
class Register extends Component
{
    use RedirectsAfterAuth;

    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected function rules(): array
    {
        return [
            'name'  => 'required|string|max:100',
            'phone' => ['required', function ($attribute, $value, $fail) {
                $n = Customer::normalizePhone($value);
                if (! Customer::isValidPhone($n)) {
                    $fail('Enter a valid Kenyan phone number, e.g. 0712 345 678.');
                } elseif (Customer::where('phone', $n)->exists()) {
                    $fail('This phone number is already registered.');
                }
            }],
            'email'    => 'nullable|email|max:150|unique:customers,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required'      => 'Enter your name.',
            'phone.required'     => 'Enter your phone number.',
            'email.unique'       => 'This email is already registered.',
            'password.required'  => 'Choose a password.',
            'password.confirmed' => 'The passwords do not match.',
        ];
    }

    public function register()
    {
        $this->validate();

        $customer = Customer::create([
            'name'     => trim($this->name),
            'phone'    => Customer::normalizePhone($this->phone),
            'email'    => $this->email !== '' ? Str::lower(trim($this->email)) : null,
            'password' => $this->password,
        ]);

        Auth::guard('customer')->login($customer, true);
        session()->regenerate();

        return $this->afterAuth();
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}