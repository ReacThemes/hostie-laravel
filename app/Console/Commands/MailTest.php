<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MailTest extends Command
{
    protected $signature = 'mail:test {to : Address to send the test email to}';

    protected $description = 'Send a test email using the current MAIL_* settings';

    public function handle(): int
    {
        $this->line('Mailer: ' . config('mail.default') . '  |  From: ' . config('mail.from.address'));

        if (config('mail.default') === 'log') {
            $this->warn('MAIL_MAILER is "log": nothing is really sent, the email is only written to storage/logs/laravel.log.');
        }

        try {
            Mail::raw('This is a test email from your website. Email sending works.', function ($m) {
                $m->to($this->argument('to'))->subject('Website mail test');
            });
        } catch (Throwable $e) {
            $this->error('Sending failed: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->info('Test email handed to the mail server for ' . $this->argument('to'));

        return self::SUCCESS;
    }
}
