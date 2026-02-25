<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('publishers')->insert([
            ['pbl_name' => 'Phoenix'],
            ['pbl_name' => 'Animag Comics'],
        ]);
    }
}
