<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $table = 'testimonials';

    protected $fillable = [
        'initial',
        'nama',
        'teks',
        'rating',
        'tampil',
        'urutan',
    ];

    protected $casts = [
        'tampil' => 'boolean',
        'rating' => 'integer',
    ];

    // Scope: hanya testimoni yang ditampilkan
    public function scopeTampil($query)
    {
        return $query->where('tampil', true)->orderBy('urutan');
    }
}
