<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // 1 Admin:
            [
                'role' => 'admin',
                'full_name' => "Admin",
                'address' => "Gawaran, RT 03, RW 01",
                'username' => "Admin",
                'email' => "admin@example.com",
                'password' => bcrypt('admin1234'),
                'phone' => "0854672932",
            ],
            // Pelanggan member NewJeans (@newjeans.com) berdasarkan tempat lahir:
            [
                'role' => 'pelanggan',
                'full_name' => "Minji",
                'address' => "Chuncheon, Gangwon, South Korea",
                'username' => "minji",
                'email' => "minji@newjeans.com",
                'password' => bcrypt('minji1234'),
                'phone' => "085111222333",
            ],
            [
                'role' => 'pelanggan',
                'full_name' => "Hanni",
                'address' => "Melbourne, Victoria, Australia",
                'username' => "hanni",
                'email' => "hanni@newjeans.com",
                'password' => bcrypt('hanni1234'),
                'phone' => "085222333444",
            ],
            [
                'role' => 'pelanggan',
                'full_name' => "Danielle",
                'address' => "Newcastle, New South Wales, Australia",
                'username' => "danielle",
                'email' => "danielle@newjeans.com",
                'password' => bcrypt('danielle1234'),
                'phone' => "085333444555",
            ],
            [
                'role' => 'pelanggan',
                'full_name' => "Haerin",
                'address' => "Dongjak-gu, Seoul, South Korea",
                'username' => "haerin",
                'email' => "haerin@newjeans.com",
                'password' => bcrypt('haerin1234'),
                'phone' => "085444555666",
            ],
            [
                'role' => 'pelanggan',
                'full_name' => "Hyein",
                'address' => "Incheon, South Korea",
                'username' => "hyein",
                'email' => "hyein@newjeans.com",
                'password' => bcrypt('hyein1234'),
                'phone' => "085555666777",
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
