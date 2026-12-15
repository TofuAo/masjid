<?php

namespace App\Observers;

use App\Services\Audit;
use Illuminate\Database\Eloquent\Model;

/** Records who created, changed or deleted important records. Never stores passwords, phone numbers or addresses. */
class AuditObserver
{
    private const SKIP = [
        'password', 'remember_token', 'telefon', 'telefon_hash', 'alamat', 'created_at', 'updated_at',
        'failed_login_attempts', 'locked_until',
    ];

    private function label(Model $m): string
    {
        $name = $m->getAttribute('nama') ?? $m->getAttribute('nama_kelas') ?? $m->getAttribute('subject') ?? $m->getAttribute('title') ?? $m->getAttribute('name');

        return trim(class_basename($m).' #'.$m->getKey().' '.$name);
    }

    public function created(Model $m): void
    {
        Audit::log('created', $m, $this->label($m));
    }

    public function updated(Model $m): void
    {
        if ($m->wasChanged('password')) {
            Audit::log('password_changed', $m, $this->label($m));
        }

        $changes = [];
        foreach ($m->getChanges() as $field => $new) {
            if (! in_array($field, self::SKIP, true)) {
                $changes[$field] = [$m->getOriginal($field), $new];
            }
        }
        if ($changes) {
            Audit::log('updated', $m, $this->label($m), ['changes' => $changes]);
        }
    }

    public function deleted(Model $m): void
    {
        Audit::log('deleted', $m, $this->label($m));
    }
}