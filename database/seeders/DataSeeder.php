<?php

namespace Database\Seeders;

use App\Models\Curreny;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Curreny::create([
            'name' => "Dollar",
            'amount' => 1,
            'main' => 1,
            'status' => true,
        ]);
        User::create([
            "name" => "admin",
            "email" => "admin@gmail.com",
            "password" => "123",
            'role' => "admin"
        ]);
        User::create([
            "name" => "user",
            "email" => "user@gmail.com",
            "password" => "123",
            'role' => "user"
        ]);
    }
}
