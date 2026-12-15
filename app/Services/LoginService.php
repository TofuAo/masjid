<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginService
{
    public const MAX_ATTEMPTS = 5;
    public const LOCK_MINUTES = 30;
    public const BAD_LOGIN = 'Nombor telefon atau kata laluan salah.';

    /** @return array{0: ?User, 1: ?string} [user, error message] */
    public static function attempt(string $telefon, string $password): array
    {
        $hash = User::phoneHash($telefon);
        if (! $hash) {
            return [null, self::BAD_LOGIN];
        }

        $candidates = User::where('telefon_hash', $hash)->get();
        if ($candidates->isEmpty()) {
            return [null, self::BAD_LOGIN];
        }

        if ($candidates->first(fn (User $u) => $u->locked_until && $u->locked_until->isFuture())) {
            return [null, 'Akaun dikunci sementara. Cuba lagi selepas '.self::LOCK_MINUTES.' minit.'];
        }

        $user = $candidates->first(fn (User $u) => $u->password && Hash::check($password, $u->password));

        if (! $user) {
            foreach ($candidates as $candidate) {
                $attempts = $candidate->failed_login_attempts + 1;
                if ($attempts >= self::MAX_ATTEMPTS) {
                    $candidate->update(['failed_login_attempts' => 0, 'locked_until' => now()->addMinutes(self::LOCK_MINUTES)]);
                } else {
                    $candidate->update(['failed_login_attempts' => $attempts]);
                }
            }

            return [null, self::BAD_LOGIN];
        }

        if ($user->status === 'ditolak') {
            return [null, 'Akaun ditolak. Sila hubungi admin.'];
        }

        $user->update(['failed_login_attempts' => 0, 'locked_until' => null]);

        return [$user, null];
    }
}