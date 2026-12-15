<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';
    protected $guarded = [];

    public static function getValue(string $name, mixed $default = null): mixed
    {
        $row = static::where('name', $name)->first();

        return $row ? json_decode((string) $row->value, true) : $default;
    }

    public static function putValue(string $name, mixed $value): void
    {
        static::updateOrCreate(['name' => $name], ['value' => json_encode($value)]);
    }
}