<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('staff.email');
        $password = config('staff.password');

        if (empty($email) || empty($password)) {
            throw new \RuntimeException(
                'Staff user email and password must be configured.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('staff.name', 'Mehfil Staff'),
                'password' => Hash::make($password),
            ]
        );
    }
}
