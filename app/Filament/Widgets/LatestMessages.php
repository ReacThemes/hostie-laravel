<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestMessages extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest contact messages';

    public static function canView(): bool
    {
        return auth()->user()?->canManage('inbox') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ContactMessage::query()->latest())
            ->paginated(false)
            ->defaultPaginationPageOption(5)
            ->recordUrl(fn (ContactMessage $r) => ContactMessageResource::getUrl('view', ['record' => $r]))
            ->columns([
                TextColumn::make('name')->weight(fn (ContactMessage $r) => $r->read_at ? 'normal' : 'bold'),
                TextColumn::make('email'),
                TextColumn::make('message')->limit(60),
                TextColumn::make('created_at')->label('Received')->since(),
            ])
            ->modifyQueryUsing(fn ($query) => $query->limit(5))
            ->emptyStateHeading('No messages yet')
            ->emptyStateDescription('Messages sent from your contact form will appear here.');
    }
}
