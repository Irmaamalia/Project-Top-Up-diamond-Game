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
        $dataUsers = [
            [
                'name' => 'amalia',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
                'password' => bcrypt('12345'),
            ],
            [
                'name' => 'liyatil',
                'email' => 'operator@gmail.com',
                'role' => 'operator',
                'password' => bcrypt('55555'),
            ]

        ];
        
        foreach ($dataUsers as $key => $val) {
            User::create($val);
    }
    }
}
