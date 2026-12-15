<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'teachers';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['kepakaran' => 'array'];
    }
}