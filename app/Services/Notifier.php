<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNotification;

class Notifier
{
    public static function send(User|int|null $user, string $title, ?string $body = null, ?string $link = null): void
    {
        if (! $user) {
            return;
        }

        UserNotification::create([
            'user_id' => $user instanceof User ? $user->id : $user,
            'title' => $title,
            'body' => $body,
            'link' => $link,
        ]);
    }

    /** @param iterable<int> $userIds */
    public static function many(iterable $userIds, string $title, ?string $body = null, ?string $link = null): void
    {
        foreach ($userIds as $id) {
            self::send((int) $id, $title, $body, $link);
        }
    }
}