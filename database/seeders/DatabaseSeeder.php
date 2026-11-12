<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin is only created when ADMIN_EMAIL + ADMIN_PASSWORD are set in .env.
        // Otherwise run:  php artisan admin:create
        $email = env('ADMIN_EMAIL');
        $pass = env('ADMIN_PASSWORD');
        if ($email && $pass && ! User::where('email', $email)->exists()) {
            $user = new User(['name' => 'Admin', 'email' => $email, 'password' => Hash::make($pass)]);
            $user->role = User::ROLE_ADMIN;
            $user->email_verified_at = now();
            $user->save();
        }

        $this->call(CmsSeeder::class);
        $this->call(ContentSeeder::class);
    }
}
