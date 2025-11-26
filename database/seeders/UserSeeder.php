<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function PHPSTORM_META\map;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'Username' => 'Jedi',
            'UserEmail' => 'Jedi@gmail.com',
            'UserPassword' => bcrypt('Jedi12#'),
            'UserPhoneNumber' => '85281819658',
            'UserHomeAddress' => 'Jln krendang Raya',
            'Created_at' => Carbon::now(),
            'Updated_at' => Carbon::now()
        ]);

        DB::table('users')->insert([
            'Username' => 'Brody',
            'UserEmail' => 'Brody@gmail.com',
            'UserPassword' => bcrypt('Brody12#'),
            'UserPhoneNumber' => '87779912345',
            'UserHomeAddress' => 'Jln Rawa Belong',
            'Created_at' => Carbon::now(),
            'Updated_at' => Carbon::now()
        ]);
    }
}
