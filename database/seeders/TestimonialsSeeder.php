<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'initial' => 'M',
                'nama'    => 'Mas Ahmad',
                'teks'    => 'Pelayanan ramah, cepet ditangani, OK. Bakal kurekomendasiin ke temen-temen. Mantabh!!',
                'rating'  => 5,
                'tampil'  => true,
                'urutan'  => 1,
            ],
            [
                'initial' => 'G',
                'nama'    => 'Gustiwisnu',
                'teks'    => 'Pelayanan sangat memuaskan, penjelasan kerusakan sangat detail, komunikatif, ramah, bergaransi. Alhamdulillah sudah langganan lama. Sukses buat Hendra Motor!',
                'rating'  => 5,
                'tampil'  => true,
                'urutan'  => 2,
            ],
            [
                'initial' => 'Y',
                'nama'    => 'Yossi Alvian',
                'teks'    => 'Recomended! Macet di jalan juga bisa dipanggil dan fast respon.',
                'rating'  => 5,
                'tampil'  => true,
                'urutan'  => 3,
            ],
        ];

        foreach ($data as $item) {
            DB::table('testimonials')->insert(array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
