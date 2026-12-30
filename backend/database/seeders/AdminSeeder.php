<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
        'name'=>'super_admin',
        'email'=>'admin111@gmail.com',
        'password'=>Hash::make('11111111'),
        'phone_number'=>'0999955555',
        'type'=>'Admin'
        ]);
    }
}
