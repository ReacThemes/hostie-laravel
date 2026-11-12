<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {email? : Admin email} {--name=Admin : Display name} {--password= : Password (prompted when omitted)}';

    protected $description = 'Create an admin user, or reset the password / promote an existing user';

    public function handle(): int
    {
        $email = $this->argument('email') ?: text('Admin email', required: true);
        $pass = $this->option('password') ?: password('Password (min 10 characters)', required: true);

        $v = Validator::make(
            ['email' => $email, 'password' => $pass],
            ['email' => ['required', 'email'], 'password' => ['required', Password::min(10)]]
        );
        if ($v->fails()) {
            foreach ($v->errors()->all() as $e) {
                $this->error($e);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $user->exists ? $user->name : $this->option('name');
        $user->password = Hash::make($pass);
        $user->role = User::ROLE_ADMIN;
        $user->email_verified_at ??= now();
        $user->save();

        $this->info("Admin ready: {$email}");

        return self::SUCCESS;
    }
}
