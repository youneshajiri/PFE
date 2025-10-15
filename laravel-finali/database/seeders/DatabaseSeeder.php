<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RoomSeeder::class,
        ]);
        $this->call(AdminUserSeeder::class);
    }
}