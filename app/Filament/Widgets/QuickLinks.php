<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\HomePageContent;
use App\Filament\Pages\MenuBuilder;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\CustomPages\CustomPageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Subscribers\SubscriberResource;
use Filament\Widgets\Widget;

class QuickLinks extends Widget
{
    protected static ?int $sort = 2;

    protected string $view = 'filament.widgets.quick-links';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $user = auth()->user();

        $groups = [
            'Connect your services' => [
                ['WHMCS connection', 'Domain search, login and register links', SiteSettings::getUrl(['tab' => 'whmcs']), 'heroicon-o-link', 'admin'],
                ['Contact form & email', 'Where contact messages are sent', SiteSettings::getUrl(['tab' => 'contact_form']), 'heroicon-o-envelope', 'admin'],
                ['Email server (SMTP)', 'Mailbox details + send a test email', SiteSettings::getUrl(['tab' => 'email']), 'heroicon-o-paper-airplane', 'admin'],
                ['Tracking & scripts', 'Facebook Pixel, Google Analytics, Tag Manager', SiteSettings::getUrl(['tab' => 'tracking']), 'heroicon-o-chart-bar', 'admin'],
            ],
            'Edit your website' => [
                ['Logo, header & footer', 'Brand, top bar, footer links, social icons', SiteSettings::getUrl(['tab' => 'brand']), 'heroicon-o-cog-6-tooth', 'content'],
                ['Home page', 'Hero, services, pricing, testimonials', HomePageContent::getUrl(), 'heroicon-o-home', 'content'],
                ['Menu builder', 'Add, remove and re-order menu items', MenuBuilder::getUrl(), 'heroicon-o-bars-3-bottom-left', 'content'],
                ['SEO & social sharing', 'Site title, description, favicon', SiteSettings::getUrl(['tab' => 'seo']), 'heroicon-o-magnifying-glass', 'content'],
            ],
            'Create & manage' => [
                ['Write a blog post', 'New post with images and content', PostResource::getUrl('create'), 'heroicon-o-pencil-square', 'blog'],
                ['Create a new page', 'Add any page, show it in the menu', CustomPageResource::getUrl('create'), 'heroicon-o-document-plus', 'content'],
                ['Contact messages', 'Read and manage the inbox', ContactMessageResource::getUrl(), 'heroicon-o-inbox', 'inbox'],
                ['Newsletter subscribers', 'Everyone who signed up', SubscriberResource::getUrl(), 'heroicon-o-user-group', 'inbox'],
            ],
        ];

        // keep only the shortcuts this person's role may use ('admin' = the admin-only Site Settings tabs)
        $groups = collect($groups)
            ->map(fn ($links) => array_values(array_filter($links, fn ($l) => $l[4] === 'admin' ? (bool) $user?->isAdmin() : $user?->canManage($l[4]))))
            ->filter()
            ->all();

        return ['groups' => $groups, 'siteUrl' => url('/')];
    }
}
