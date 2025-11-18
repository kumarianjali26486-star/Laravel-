<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\str;

class migrate extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        for ($i=0; $i < 10; $i++){
        DB::table('migrate')->insert([
        'name'=> str::random(10),
        'email'=> str::random(10).'@gmail.com',
        'address'=> str::random(10),
        ]);
    }
    }
}
