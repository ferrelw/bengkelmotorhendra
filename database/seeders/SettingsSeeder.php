<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Data asli dari views/sections/kontak.blade.php & layouts/app.blade.php
        $settings = [
            ['key' => 'nama_bengkel',     'value' => 'Bengkel Hendra Motor',                                          'label' => 'Nama Bengkel'],
            ['key' => 'tagline',          'value' => 'Servis Cepat, Hasil Beres, Berani Garansi',                     'label' => 'Tagline / Slogan'],
            ['key' => 'tahun_berdiri',    'value' => '2013',                                                          'label' => 'Tahun Berdiri'],
            ['key' => 'alamat',           'value' => 'Jl. Hasanudin No.17, Kec. Laweyan, Kota Surakarta, Jawa Tengah','label' => 'Alamat Lengkap'],
            ['key' => 'no_telepon',       'value' => '085642000034',                                                  'label' => 'Nomor Telepon / WhatsApp'],
            ['key' => 'no_wa_booking',    'value' => '6285642000034',                                                 'label' => 'Nomor WA untuk Booking (format internasional)'],
            ['key' => 'jam_buka_senin',   'value' => '09:00',                                                         'label' => 'Jam Buka Senin–Sabtu'],
            ['key' => 'jam_tutup_senin',  'value' => '18:00',                                                         'label' => 'Jam Tutup Senin–Sabtu'],
            ['key' => 'jam_buka_minggu',  'value' => '10:00',                                                         'label' => 'Jam Buka Minggu'],
            ['key' => 'jam_tutup_minggu', 'value' => '15:00',                                                         'label' => 'Jam Tutup Minggu'],
            ['key' => 'instagram',        'value' => '@hendra_eka19',                                                 'label' => 'Akun Instagram'],
            ['key' => 'rating_google',    'value' => '4.9',                                                           'label' => 'Rating Google Maps'],
            ['key' => 'maps_embed_url',   'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.127227944367!2d110.79769817476353!3d-7.561104492452814!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a15d7f40bbb7f%3A0x475a43af6360c070!2sHendra%20Motor!5e0!3m2!1sid!2sid!4v1773548989675!5m2!1sid!2sid', 'label' => 'URL Embed Google Maps'],
            ['key' => 'meta_description', 'value' => 'Bengkel Motor Hendra – servis, ganti oli, tune-up, dan perbaikan motor terpercaya sejak 2013. Teknisi berpengalaman, harga bersaing.', 'label' => 'Meta Description SEO'],
            ['key' => 'logo',             'value' => 'images/logo.png',                                               'label' => 'Path Logo Bengkel'],
            ['key' => 'foto_mekanik',     'value' => 'images/mekanik-hendra.png',                                     'label' => 'Foto Mekanik / Hero Image'],
        ];

        foreach ($settings as $s) {
            DB::table('settings')->insert(array_merge($s, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
