<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [

            [
                'name' => 'Kasir 1',
                'username' => 'kasir1',
                'email' => 'kasir1@mail.com',
                'password' => '@kasir1',
                'role' => 'kasir',
            ],
            [
                'name' => 'Marketing 1',
                'username' => 'marketing1',
                'email' => 'marketing1@mail.com',
                'password' => '@marketing1',
                'role' => 'marketing',
            ],
        ];


        foreach ($data as $key => $value) {
            User::updateOrInsert(
                ['username' => $value['username'],],
                [
                    'name' => $value['name'],
                    'username' => $value['username'],
                    'email' => $value['email'],
                    'password' => Hash::make($value['password']),
                    'role' => $value['role'],
                ]
            );
        }
    }
}
