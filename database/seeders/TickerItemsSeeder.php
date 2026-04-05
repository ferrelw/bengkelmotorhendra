<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TickerItemsSeeder extends Seeder
{
    public function run(): void
    {
        // Data asli dari views/sections/ticker.blade.php
        $items = [
            'SERVIS BERKALA',
            'GANTI OLI MESIN',
            'TUNE-UP',
            'BORE UP MESIN',
            'GANTI KAMPAS REM',
            'PERBAIKAN KELISTRIKAN',
            'SPAREPART ORIGINAL',
            'SERVICE CVT',
        ];

        foreach ($items as $i => $teks) {
            DB::table('ticker_items')->insert([
                'teks'       => $teks,
                'urutan'     => $i + 1,
                'aktif'      => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
