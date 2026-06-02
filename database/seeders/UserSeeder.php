<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('users')->insert([
                'fullname'   => fake()->name(),
                'username'   => fake()->unique()->userName(),
                'email'      => fake()->unique()->safeEmail(),
                'password'   => bcrypt('123456'),
                'phone'      => fake()->unique()->numerify('09########'),
                'address'    => fake()->address(),
                'gender'     => fake()->numberBetween(0, 2), // 1: Nam, 2: Nữ, 0: Không cung cấp
                'birthday'   => fake()->date('Y-m-d', '2000-01-01'),
                'role'       => fake()->numberBetween(1, 2), // 1: quản lý, 2: nhân viên
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
