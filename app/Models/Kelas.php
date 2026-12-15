<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'classes';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['sessions' => 'array', 'yuran' => 'decimal:2'];
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'kelas_id');
    }
}