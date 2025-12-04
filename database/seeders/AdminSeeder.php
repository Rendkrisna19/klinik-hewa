<?php


use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@monsabel.com'],
            [
                'name' => 'Admin Monsabel',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}
