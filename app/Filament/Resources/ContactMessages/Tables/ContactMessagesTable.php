<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->weight(fn (ContactMessage $r) => $r->read_at ? 'normal' : 'bold'),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('phone')->toggleable(),
                TextColumn::make('message')->limit(70)->tooltip(fn (ContactMessage $r) => $r->message),
                IconColumn::make('mail_sent')->label('Emailed')->boolean()->tooltip('Whether the notification email was delivered to your inbox'),
                TextColumn::make('created_at')->label('Received')->dateTime('d M Y, H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('unread')->label('Unread only')->queries(
                    true: fn (Builder $q) => $q->whereNull('read_at'),
                    false: fn (Builder $q) => $q->whereNotNull('read_at'),
                    blank: fn (Builder $q) => $q,
                ),
            ])
            ->recordActions([
                ViewAction::make()->after(fn (ContactMessage $r) => $r->read_at ?: $r->forceFill(['read_at' => now()])->save()),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markRead')->label('Mark as read')->icon('heroicon-o-check')
                        ->action(fn (Collection $records) => $records->each->update(['read_at' => now()])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
