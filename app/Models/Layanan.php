<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'icon',
        'nama',
        'desc',
        'harga',
        'status',
        'urutan',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    // Scope: hanya layanan aktif, urut sesuai kolom urutan
    public function scopeAktif($query)
    {
        return $query->where('status', true)->orderBy('urutan');
    }
}
