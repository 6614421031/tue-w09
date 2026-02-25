<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MangaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mangas')->insert([
            [
                'mng_name_th' => 'Solo Leveling',
                'mng_volume'  => 12,
                'mng_price'   => 280,
                'mng_year'    => 2024,
                'mng_pbl_id'  => 1,
            ],
            [
                'mng_name_th' => 'ตำรับปริศนาหมอยาแห่งวังหลัง',
                'mng_volume'  => 11,
                'mng_price'   => 120,
                'mng_year'    => 2023,
                'mng_pbl_id'  => 2,
            ],
            [
                'mng_name_th' => 'ก็อบลิน สเลเยอร์',
                'mng_volume'  => 9,
                'mng_price'   => 180,
                'mng_year'    => 2020,
                'mng_pbl_id'  => 2,
            ],
        ]);
    }
}
