<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Helpers\CaesarCipher;
use App\Helpers\VigenereCipher;
use App\Helpers\PlayfairCipher;

class LoginForm extends Form
{
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    #[Validate('boolean')]
    public bool $remember = false;

    /**
     * Login manual tanpa Bcrypt
     */
    public function login(): void
    {
        $this->validate();

        $user = User::where('email', $this->email)->first();

        if (!$user) {
            $this->addError('email', 'Email atau password salah.');
            return;
        }

        // --- 1) derive key dari email input (sama seperti saat register) --- //
        $localPart = explode('@', $this->email)[0] ?? '';
        $keyFromEmail = strtoupper(str_replace('J', 'I', preg_replace('/[^a-zA-Z]/', '', $localPart)));
        if (empty($keyFromEmail)) {
            $fallback = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $user->name ?? ''), 0, 4));
            if (empty($fallback)) {
                $fallback = substr(strtoupper(md5($this->email)), 0, 6);
            }
            $keyFromEmail = $fallback;
        }
        $keyFromEmail = substr($keyFromEmail, 0, 8);

        // --- 2) Dekripsi urutan kebalikan registrasi: Playfair -> Vigenere -> Caesar --- //
        $decrypted = PlayfairCipher::decrypt($user->password, $keyFromEmail);
        $decrypted = VigenereCipher::decrypt($decrypted, 'SECRETKEY');
        $decrypted = CaesarCipher::decrypt($decrypted, 3);

        // bersihkan input password agar sejalan dengan proses penyimpanan (kamu menyimpan hanya huruf)
        $cleanInput = preg_replace('/[^a-zA-Z]/', '', $this->password);

        if ($decrypted === $cleanInput) {
            Auth::login($user, $this->remember);
            session()->regenerate();

            redirect()->intended('/dashboard');
        } else {
            $this->addError('email', 'Email atau password salah.');
        }
    }
}
