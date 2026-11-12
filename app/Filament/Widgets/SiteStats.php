<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = null;

    public static function canView(): bool
    {
        return auth()->user()?->canManage('inbox') || auth()->user()?->canManage('blog');
    }

    protected function getStats(): array
    {
        $unread = ContactMessage::whereNull('read_at')->count();

        $user = auth()->user();
        $stats = [];

        if ($user?->canManage('inbox')) {
            $stats[] = Stat::make('New messages', $unread)
                ->description($unread ? 'Waiting for your reply' : 'All caught up')
                ->descriptionIcon($unread ? 'heroicon-m-envelope' : 'heroicon-m-check-circle')
                ->color($unread ? 'warning' : 'success')
                ->url(ContactMessageResource::getUrl());
        }
        if ($user?->canManage('blog')) {
            $stats[] = Stat::make('Published posts', Post::published()->count())
                ->description(Post::where('status', 'draft')->count() . ' drafts')
                ->descriptionIcon('heroicon-m-newspaper')
                ->url(PostResource::getUrl());
        }
        if ($user?->canManage('inbox')) {
            $stats[] = Stat::make('Newsletter subscribers', Subscriber::count())
                ->descriptionIcon('heroicon-m-user-group')
                ->url(SubscriberResource::getUrl());
        }

        return $stats;
    }
}
