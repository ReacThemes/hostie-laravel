<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->whereIn('role', array_keys(User::ROLES)))
            ->columns([
                TextColumn::make('name')->searchable()->weight('bold'),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('role')->badge()
                    ->formatStateUsing(fn (string $state) => User::ROLES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'admin' => 'danger', 'editor' => 'info', default => 'gray'
                    }),
                TextColumn::make('created_at')->label('Added')->date('d M Y')->sortable(),
            ])
            ->defaultSort('created_at')
            ->filters([SelectFilter::make('role')->options(User::ROLES)])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
