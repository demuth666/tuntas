<?php

namespace App\Livewire\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::guest')]
#[Title('Daftar Akun Mahasiswa — TUNTAS')]
class Register extends Component
{
    public string $name = '';

    public string $nim = '';

    public string $prodi = '';

    public string $phone = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute(Auth::user()->dashboardRoute());
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'nim' => ['required', 'string', 'min:5', 'max:30', 'regex:/^[A-Za-z0-9._-]+$/', 'unique:users,nim'],
            'prodi' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'nim' => 'NIM',
            'prodi' => 'program studi',
            'phone' => 'nomor kontak WA/HP',
            'email' => 'email',
            'password' => 'kata sandi',
            'password_confirmation' => 'konfirmasi kata sandi',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal :min karakter.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.min' => 'NIM minimal :min karakter.',
            'nim.regex' => 'NIM hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung tanpa spasi.',
            'nim.unique' => 'NIM ini sudah terdaftar pada akun lain.',
            'prodi.required' => 'Program studi wajib diisi.',
            'phone.required' => 'Nomor kontak WA/HP aktif wajib diisi.',
            'phone.min' => 'Nomor kontak WA/HP minimal :min karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk menggunakan akun Anda.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }

    public function register(): void
    {
        $this->name = trim($this->name);
        $this->nim = trim($this->nim);
        $this->prodi = trim($this->prodi);
        $this->phone = trim($this->phone);
        $this->email = Str::lower(trim($this->email));

        $validated = $this->validate();

        $user = User::create([
            'name' => $validated['name'],
            'nim' => $validated['nim'],
            'prodi' => $validated['prodi'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::MAHASISWA,
            'agency_id' => null,
        ]);

        event(new Registered($user));

        Auth::login($user);
        session()->regenerate();
        session()->flash('success', 'Akun mahasiswa berhasil dibuat. Selamat datang di TUNTAS.');

        $this->redirect(route($user->dashboardRoute()), navigate: false);
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
