<?php

namespace Database\Seeders;

use App\Models\coupons_type;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Role::create([
            'name' => 'admin',
        ]);
        Role::create([
            'name' => 'user',
        ]);
        Role::create([
            'name' => 'guest',
        ]);

        coupons_type::create([
            'type' => 'percentage',
        ]);
        coupons_type::create([
            'type' => 'flat',
        ]);


    }
}
