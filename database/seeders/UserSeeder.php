<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');

        if (empty($email)) {
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'google_id' => 'pending-' . md5($email),
                'name' => env('ADMIN_NAME', 'Admin'),
                'avatar' => null,
                'role' => 'Admin',
            ]
        );
    }
}
