<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('shops')->insert([
            'ShopName' => 'Jedi Shop',
            'ShopImageUrl' => 'images/Jedi Shop_logo.png',
            'UserIDSeller' => 1
        ]);

        DB::table('shops')->insert([
            'ShopName' => 'Bazzard',
            'ShopImageUrl' => null,
            'UserIDSeller' => 2
        ]);
    }
}
