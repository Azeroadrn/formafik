<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        // 'hd' hanya petunjuk tampilan; penjagaan utama ada di callback()
        return Socialite::driver('google')
            ->with(['hd' => 'mahasiswa.upnvj.ac.id', 'prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        $google = Socialite::driver('google')->user();
        $email = strtolower((string) $google->getEmail());
        $verified = (bool) ($google->user['email_verified'] ?? false);
        $role = $verified ? $this->roleFor($email) : null;

        if (! $role) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Gunakan akun email kampus UPNVJ untuk masuk.']);
        }

        $localPart = Str::before($email, '@');
        $parsedNim = preg_match('/^\d+$/', $localPart) ? $localPart : null;

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $user->name ?: ($google->getName() ?: $localPart);
        $user->google_id = $google->getId();

        // Isi nilai awal kolom NOT NULL pada tabel users untuk user baru
        $user->nim ??= $parsedNim ?? ('GOOGLE-' . Str::upper(Str::random(8)));
        $user->prodi ??= 'Belum Diisi';
        $user->angkatan ??= $this->guessAngkatan($parsedNim) ?? (int) date('Y');

        // Jika tabel users di repo kamu punya kolom 'role', aktifkan baris di bawah ini:
        // $user->role = $role;

        $user->password ??= Hash::make(Str::random(40));
        $user->email_verified_at ??= now();
        $user->save();

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        return redirect()->intended(url('/'));
    }

    private function guessAngkatan(?string $nim): ?int
    {
        if (! $nim || strlen($nim) < 2) {
            return null;
        }

        $yy = (int) substr($nim, 0, 2);

        return $yy >= 15 && $yy <= 99 ? 2000 + $yy : null;
    }

    private function roleFor(string $email): ?string
    {
        if (in_array($email, config('campus.admin_emails'), true)) {
            return 'admin';
        }

        $domain = Str::after($email, '@');

        if (in_array($domain, config('campus.student_domains'), true)) {
            return 'mahasiswa';
        }

        if (in_array($domain, config('campus.staff_domains'), true)) {
            return 'dosen';
        }

        return null;
    }
}
