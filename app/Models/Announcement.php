<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $table = 'announcements';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function audiencesFor(User $user): array
    {
        $roles = $user->allRoles();
        $aud = ['all'];
        if (in_array('student', $roles, true)) {
            $aud[] = 'students';
        }
        if (in_array('teacher', $roles, true)) {
            $aud[] = 'teachers';
        }
        if (array_intersect($roles, ['admin', 'pic', 'ib', 'teacher'])) {
            $aud[] = 'staff';
        }

        return $aud;
    }

    /** Published announcements this user should see (admins see everything, including drafts). */
    public function scopeVisibleTo($query, User $user)
    {
        if ($user->hasAnyRole(['admin'])) {
            return $query;
        }

        return $query->where('status', 'diterbitkan')->whereIn('audience', self::audiencesFor($user));
    }
}