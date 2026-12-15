<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResitApplication extends Model
{
    protected $table = 'resit_applications';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['fee_amount' => 'decimal:2', 'applied_at' => 'datetime', 'decided_at' => 'datetime'];
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(Result::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}