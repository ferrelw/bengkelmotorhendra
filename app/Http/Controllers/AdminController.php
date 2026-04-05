<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalBooking'   => Booking::count(),
            'totalLayanan'   => Layanan::count(),
            'totalTestimoni' => Testimonial::count(),
            'bookingTerbaru' => Booking::latest()->take(10)->get(),
        ]);
    }
}
