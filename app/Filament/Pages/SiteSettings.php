<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SiteSettings extends CmsPage
{
    protected static string $cmsPage = 'global';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 0;

    protected static ?string $slug = 'content/site-settings';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testEmail')
                ->label('Send test email')
                ->icon('heroicon-o-paper-airplane')
                ->color('gray')
                ->visible(fn () => auth()->user()?->isAdmin())
                ->modalHeading('Send a test email')
                ->modalDescription('Uses the email settings that are saved right now. Save your changes first.')
                ->schema([
                    TextInput::make('to')->label('Send to')->email()->required()->default(fn () => auth()->user()?->email),
                ])
                ->action(function (array $data): void {
                    try {
                        Mail::raw('This is a test email from your website. Email sending works.', function ($m) use ($data) {
                            $m->to($data['to'])->subject('Website email test');
                        });
                    } catch (Throwable $e) {
                        Notification::make()->danger()->title('Email could not be sent')->body($e->getMessage())->persistent()->send();

                        return;
                    }

                    $log = config('mail.default') === 'log';
                    Notification::make()
                        ->title($log ? 'Written to the log only' : 'Test email sent')
                        ->body($log
                            ? 'The site is still in "log" mode, so nothing was really emailed. Turn on "Use these email settings" in the Email Server tab.'
                            : 'Sent to ' . $data['to'] . '. Check the inbox (and spam folder).')
                        ->{$log ? 'warning' : 'success'}()
                        ->send();
                }),
        ];
    }
}
