<?php

namespace App\Support;

use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;

/**
 * Read-only "Demo" admin role: it can open every admin screen it is allowed to see, but nothing it does is saved.
 */
class DemoMode
{
    public static function active(): bool
    {
        return auth()->user()?->isDemo() ?? false;
    }

    public static function notify(): void
    {
        Notification::make()
            ->warning()
            ->title('Demo mode')
            ->body('This is a read-only demo account, so changes are not saved.')
            ->send();
    }

    /** Stop the current admin action (Filament catches Halt and leaves the form as it is). */
    public static function stop(): never
    {
        self::notify();

        throw new Halt;
    }
}
