<?php

namespace App\Filament\Resources\CustomPages\Tables;

use App\Models\CustomPage;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->weight('bold'),
                TextColumn::make('slug')->formatStateUsing(fn ($state) => '/' . $state),
                TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
                IconColumn::make('show_in_menu')->label('In menu')->boolean(),
                TextColumn::make('updated_at')->since()->sortable(),
            ])
            ->defaultSort('title')
            ->recordActions([
                Action::make('view')->label('View')->icon('heroicon-o-eye')->url(fn (CustomPage $r) => $r->url(), shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
