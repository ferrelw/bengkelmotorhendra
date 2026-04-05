<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;
use App\Models\Testimonial;
use App\Models\TickerItem;
use App\Models\Setting;
use App\Models\Booking;

class BookingController extends Controller
{
    /**
     * Tampilkan halaman utama Bengkel Hendra Motor.
     * Data diambil dari database (bukan array statis).
     */
    public function index()
    {
        // Ambil data dari database menggunakan Model + scope
        $layanan      = Layanan::aktif()->get();
        $testimoni    = Testimonial::tampil()->get();
        $tickerItems  = TickerItem::aktif()->get();
        $settings     = Setting::all()->pluck('value', 'key');

        // Pilihan dropdown layanan di form booking
        $pilihanLayanan = Layanan::aktif()->pluck('nama')->push('Lainnya')->toArray();

        // Keunggulan (masih statis karena belum ada tabel keunggulan)
        $keunggulan = [
            ['icon' => '🏆', 'judul' => 'Teknisi Profesional',              'teks' => 'Semua mekanik kami berpengalaman lebih dari 5 tahun di bidangnya.'],
            ['icon' => '⏱️', 'judul' => 'Servis Cepat & Tepat',             'teks' => 'Servis berkala selesai dalam 1 jam. Tidak perlu menunggu seharian.'],
            ['icon' => '💰', 'judul' => 'Harga Transparan',                 'teks' => 'Estimasi biaya diberikan sebelum pengerjaan dimulai. Tidak ada biaya tersembunyi.'],
            ['icon' => '📦', 'judul' => 'Spare Part Original & Aftermarket', 'teks' => 'Kami hanya menggunakan spare part original atau KW super berkualitas bergaransi.'],
        ];

        return view('home', compact(
            'layanan',
            'keunggulan',
            'testimoni',
            'tickerItems',
            'pilihanLayanan',
            'settings'
        ));
    }

    /**
     * Proses form booking — simpan ke DB lalu redirect ke WhatsApp.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'    => 'required|string|max:100',
            'telp'    => 'required|string|max:20',
            'motor'   => 'required|string|max:100',
            'layanan' => 'required|string',
            'keluhan' => 'nullable|string|max:500',
        ]);

        // Simpan booking ke database
        Booking::create([
            'nama'    => $data['nama'],
            'telp'    => $data['telp'],
            'motor'   => $data['motor'],
            'layanan' => $data['layanan'],
            'keluhan' => $data['keluhan'] ?? null,
            'status'  => Booking::STATUS_BARU,
        ]);

        // Ambil nomor WA dari settings, fallback ke nomor asli
        $nomor = Setting::get('no_wa_booking', '6285642000034');

        $pesan = urlencode(
            "Halo Bengkel Hendra Motor\n\n" .
            "Booking Servis:\n" .
            "Nama: {$data['nama']}\n" .
            "Nomor WA: {$data['telp']}\n" .
            "Tipe Motor: {$data['motor']}\n" .
            "Layanan: {$data['layanan']}\n" .
            "Keluhan: " . ($data['keluhan'] ?? '-')
        );

        return redirect("https://wa.me/{$nomor}?text={$pesan}");
    }
}
