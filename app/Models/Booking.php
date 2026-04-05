<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = [
        'nama',
        'telp',
        'motor',
        'layanan',
        'keluhan',
        'status',
        'tanggal_booking',
    ];

    protected $casts = [
        'tanggal_booking' => 'datetime',
    ];

    // Status yang tersedia
    const STATUS_BARU        = 'baru';
    const STATUS_DIKONFIRMASI = 'dikonfirmasi';
    const STATUS_SELESAI     = 'selesai';
    const STATUS_DIBATALKAN  = 'dibatalkan';

    // Scope: filter berdasarkan status
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Scope: booking terbaru
    public function scopeTerbaru($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
