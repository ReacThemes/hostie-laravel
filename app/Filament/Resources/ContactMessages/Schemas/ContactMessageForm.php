<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Message')->schema([
                TextInput::make('name')->disabled(),
                TextInput::make('email')->disabled()->suffixAction(
                    Action::make('reply')->icon('heroicon-o-envelope')->url(fn ($record) => 'mailto:'.$record?->email)
                ),
                TextInput::make('phone')->disabled(),
                TextInput::make('country')->disabled(),
                Textarea::make('message')->disabled()->rows(8)->columnSpanFull(),
                TextInput::make('ip')->label('IP address')->disabled(),
                TextInput::make('created_at')->label('Received')->disabled(),
            ])->columns(2),
        ]);
    }
}
