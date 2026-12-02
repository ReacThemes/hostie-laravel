<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\HomePageContent;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\CustomPages\CustomPageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\ContactMessage;
use App\Models\CustomPage;
use App\Models\Post;
use App\Models\Subscriber;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = null;

    /** Number of ready-made home page designs (Admin > Home Pages). */
    private const HOME_DESIGNS = 11;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->canManage('inbox') || $user->canManage('blog') || $user->canManage('content'));
    }

    protected function getColumns(): int|array|null
    {
        $n = count($this->getCachedStats());

        return $n <= 4 ? max($n, 1) : ($n % 4 === 0 ? 4 : 3);
    }

    protected function getStats(): array
    {
        $user = auth()->user();
        $stats = [];

        if ($user?->canManage('inbox')) {
            $unread = ContactMessage::whereNull('read_at')->count();
            $stats[] = Stat::make('New messages', $unread)
                ->description($unread ? 'Waiting for your reply' : 'All caught up')
                ->descriptionIcon($unread ? 'heroicon-m-envelope' : 'heroicon-m-check-circle')
                ->color($unread ? 'warning' : 'success')
                ->url(ContactMessageResource::getUrl());
        }
        if ($user?->canManage('blog')) {
            $stats[] = Stat::make('Published posts', Post::published()->count())
                ->description(Post::where('status', 'draft')->count().' drafts')
                ->descriptionIcon('heroicon-m-newspaper')
                ->url(PostResource::getUrl());
        }
        if ($user?->canManage('content')) {
            $stats[] = Stat::make('Custom pages', CustomPage::published()->count())
                ->description(CustomPage::where('status', '!=', 'published')->count().' drafts · add your own pages')
                ->descriptionIcon('heroicon-m-document-plus')
                ->url(CustomPageResource::getUrl());
            $stats[] = Stat::make('Home page designs', self::HOME_DESIGNS)
                ->description('Ready-made layouts, all editable')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('primary')
                ->url(HomePageContent::getUrl());
        }
        if ($user?->canManage('inbox')) {
            $stats[] = Stat::make('Newsletter subscribers', Subscriber::count())
                ->description('People on your mailing list')
                ->descriptionIcon('heroicon-m-user-group')
                ->url(SubscriberResource::getUrl());
        }
        if ($user?->canManage('users')) {
            $team = User::whereIn('role', ['admin', 'editor', 'support'])->count();
            $stats[] = Stat::make('Team members', $team)
                ->description('Administrators, editors and support')
                ->descriptionIcon('heroicon-m-users')
                ->url(UserResource::getUrl());
        }
        if ($user?->isAdmin()) {
            $host = parse_url((string) cms('global.whmcs.base_url'), PHP_URL_HOST);
            $stats[] = Stat::make('WHMCS', $host ? 'Connected' : 'Not set')
                ->description($host ?: 'Add your WHMCS address in Site Settings')
                ->descriptionIcon($host ? 'heroicon-m-check-circle' : 'heroicon-m-exclamation-triangle')
                ->color($host ? 'success' : 'warning')
                ->url(SiteSettings::getUrl(['tab' => 'whmcs']));
            $live = (bool) cms('global.whmcs.live_search');
            $stats[] = Stat::make('Live domain search', $live ? 'On' : 'Off')
                ->description($live ? 'Results and prices show on your site' : 'Optional: see whmcs-files/README.md')
                ->descriptionIcon($live ? 'heroicon-m-bolt' : 'heroicon-m-bolt-slash')
                ->color($live ? 'success' : 'gray')
                ->url(SiteSettings::getUrl(['tab' => 'whmcs']));
        }

        return $stats;
    }
}
