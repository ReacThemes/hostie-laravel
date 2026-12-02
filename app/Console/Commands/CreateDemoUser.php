<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateDemoUser extends Command
{
    protected $signature = 'demo:user {email=demo@example.com : Demo login email} {--password=demo-hostie : Demo password (at least 8 characters)}';

    protected $description = 'Create or reset the read-only demo admin account (can look at everything, saves nothing)';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $pass = (string) $this->option('password');

        $v = Validator::make(['email' => $email, 'password' => $pass], ['email' => ['required', 'email'], 'password' => ['required', 'min:8']]);
        if ($v->fails()) {
            foreach ($v->errors()->all() as $e) {
                $this->error($e);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        if ($user->exists && $user->role !== User::ROLE_DEMO) {
            $this->error("$email is an existing {$user->role} account; pick another email for the demo.");

            return self::FAILURE;
        }
        $user->name = 'Demo';
        $user->password = Hash::make($pass);
        $user->role = User::ROLE_DEMO;
        $user->email_verified_at ??= now();
        $user->save();

        $this->info("Demo account ready: $email / $pass");
        $this->line('To fill it in on the login page, add to .env:  DEMO_EMAIL='.$email.'  DEMO_PASSWORD='.$pass);

        return self::SUCCESS;
    }
}
