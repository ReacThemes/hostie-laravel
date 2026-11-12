<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Team member')->schema([
                TextInput::make('name')->required()->maxLength(100),
                TextInput::make('email')->label('Email (used to log in)')->email()->required()->maxLength(255)
                    ->unique(User::class, 'email', ignoreRecord: true),
                Select::make('role')->required()->native(false)->options(User::ROLES)->default('editor')->live()
                    ->helperText('Choose what this person is allowed to do.'),
                Placeholder::make('role_help')->hiddenLabel()->content(fn ($get) => new HtmlString(
                    '<div style="font-size:13px;opacity:.75">' . e(User::ROLE_HELP[$get('role')] ?? '') . '</div>'
                )),
            ])->columns(2),

            Section::make('Password')->schema([
                TextInput::make('password')->label('Password')->password()->revealable()->autocomplete('new-password')
                    ->required(fn (string $operation) => $operation === 'create')
                    ->rule(Password::min(10)->letters()->numbers())
                    ->dehydrated(fn ($state) => filled($state))
                    ->helperText(fn (string $operation) => $operation === 'edit'
                        ? 'Leave empty to keep the current password. Minimum 10 characters with letters and numbers.'
                        : 'Minimum 10 characters with letters and numbers. Share it with the person safely; they can change it from their profile.'),
                TextInput::make('password_confirmation')->label('Confirm password')->password()->revealable()
                    ->requiredWith('password')->same('password')->dehydrated(false),
            ])->columns(2),
        ]);
    }
}
