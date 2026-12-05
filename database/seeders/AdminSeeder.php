<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'pm@workflow.tn'],
            [
                'name'     => 'Admin PM',
                'password' => bcrypt('password123'),
                'role'     => 'pm',
                'phone'    => null,
            ]
        );
    }
}
