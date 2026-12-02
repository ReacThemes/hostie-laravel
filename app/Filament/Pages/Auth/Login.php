<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

/** Admin login that fills in the public demo account when DEMO_EMAIL / DEMO_PASSWORD are set in .env. */
class Login extends BaseLogin
{
    public function mount(): void
    {
        parent::mount();

        if ($email = config('app.demo.email')) {
            $this->form->fill([
                'email' => $email,
                'password' => config('app.demo.password'),
                'remember' => false,
            ]);
        }
    }

    public function getSubheading(): string|Htmlable|null
    {
        return config('app.demo.email')
            ? 'Demo account filled in: click Sign in to look around. Changes are not saved.'
            : parent::getSubheading();
    }
}
