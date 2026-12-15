<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama', 'telefon', 'ic', 'email', 'password', 'umur', 'alamat',
        'role', 'status', 'failed_login_attempts', 'locked_until', 'must_change_password',
    ];

    protected $hidden = ['password', 'remember_token', 'telefon_hash'];

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            $user->telefon_hash = self::phoneHash($user->telefon);
        });
    }

    /** Keyed hash for finding an encrypted phone number. Not reversible. */
    public static function phoneHash(?string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '60')) {
            $digits = '0'.substr($digits, 2);
        }

        return hash_hmac('sha256', $digits, (string) config('app.key'));
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'telefon' => 'encrypted',
            'alamat' => 'encrypted',
            'locked_until' => 'datetime',
            'must_change_password' => 'boolean',
            'umur' => 'integer',
        ];
    }

    public function isPending(): bool
    {
        return $this->status === 'menunggu';
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    public function roleRows(): HasMany
    {
        return $this->hasMany(UserRole::class, 'user_id');
    }

    /** Primary role plus any extra roles. */
    public function allRoles(): array
    {
        return collect([$this->role])
            ->merge($this->roleRows->pluck('role'))
            ->filter()->unique()->values()->all();
    }

    public function hasAnyRole(array $roles): bool
    {
        return count(array_intersect($this->allRoles(), $roles)) > 0;
    }

    /** IDs of classes taught by this user. */
    public function classIds(): array
    {
        return Kelas::where('guru_id', $this->id)->pluck('id')->all();
    }
}