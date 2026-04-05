<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayanansSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'icon'    => '🔧',
                'nama'    => 'Servis Berkala',
                'desc'    => 'Perawatan rutin motor Anda agar selalu prima: cek mesin, ganti oli, filter udara, busi, dan rantai.',
                'harga'   => 'Mulai Rp 35.000',
                'status'  => true,
                'urutan'  => 1,
            ],
            [
                'icon'    => '🛢️',
                'nama'    => 'Ganti Oli',
                'desc'    => 'Menggunakan oli pilihan sesuai tipe motor — mesin lebih awet, tarikan lebih ringan.',
                'harga'   => 'Mulai Rp 40.000',
                'status'  => true,
                'urutan'  => 2,
            ],
            [
                'icon'    => '⚙️',
                'nama'    => 'Tune-Up Mesin',
                'desc'    => 'Setel karburator/injeksi, kompresi, dan timing agar performa motor kembali optimal.',
                'harga'   => 'Mulai Rp 80.000',
                'status'  => true,
                'urutan'  => 3,
            ],
            [
                'icon'    => '⚡',
                'nama'    => 'Kelistrikan',
                'desc'    => 'Perbaikan aki, lampu, starter, sistem pengisian, dan kelistrikan motor secara menyeluruh.',
                'harga'   => 'Mulai Rp 60.000',
                'status'  => true,
                'urutan'  => 4,
            ],
            [
                'icon'    => '🛞',
                'nama'    => 'Ban & Rem',
                'desc'    => 'Ganti ban dalam/luar, setel rem, kampas rem, dan piringan cakram untuk keselamatan Anda.',
                'harga'   => 'Mulai Rp 40.000',
                'status'  => true,
                'urutan'  => 5,
            ],
            [
                'icon'    => '🔩',
                'nama'    => 'Overhaul',
                'desc'    => 'Bongkar total mesin untuk penggantian piston, ring, klep, dan komponen internal lainnya.',
                'harga'   => 'Mulai Rp 300.000',
                'status'  => true,
                'urutan'  => 6,
            ],
        ];

        foreach ($data as $item) {
            DB::table('layanans')->insert(array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
