<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $row = static::find($key);

        return $row && $row->value !== null ? $row->value : $default;
    }

    public static function allMap(): array
    {
        return static::pluck('value', 'key')->all();
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value === null ? '' : (string) $value]
            );
        }
    }

    public static function isPendaftaranDibuka(): bool
    {
        try {
            return static::getValue('pendaftaran_dibuka', '1') === '1';
        } catch (\Throwable) {
            return true;
        }
    }
}
