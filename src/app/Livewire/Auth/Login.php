<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts::guest')]
#[Title('Masuk Portal — TUNTAS')]
class Login extends Component
{
    #[Validate('required|string', as: 'Email atau NIM')]
    public string $identifier = '';

    #[Validate('required|string', as: 'Kata sandi')]
    public string $password = '';

    public bool $remember = false;

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute(Auth::user()->dashboardRoute());
        }
    }

    public function fillDemo(string $identifier): void
    {
        $this->identifier = $identifier;
        $this->password = 'password';
        $this->resetValidation();
    }

    public function authenticate(): void
    {
        $this->validate();

        $identifier = trim($this->identifier);
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'nim';

        $user = User::where($field, $identifier)->first();

        if (! $user || ! Hash::check($this->password, $user->password)) {
            $this->addError('identifier', 'Email/NIM atau kata sandi tidak sesuai.');

            return;
        }

        Auth::login($user, $this->remember);
        session()->regenerate();

        $this->redirect(route($user->dashboardRoute()), navigate: false);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
