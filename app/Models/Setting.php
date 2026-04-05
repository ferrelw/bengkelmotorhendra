<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'key',
        'value',
        'label',
    ];

    /**
     * Ambil nilai setting berdasarkan key.
     * Contoh: Setting::get('nama_bengkel')
     */
    public static function get(string $key, $default = null): mixed
    {
        $row = static::where('key', $key)->first();
        return $row ? $row->value : $default;
    }

    /**
     * Set atau update nilai setting.
     * Contoh: Setting::set('nama_bengkel', 'Hendra Motor Baru')
     */
    public static function set(string $key, string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
