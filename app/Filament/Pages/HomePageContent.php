<?php

namespace App\Filament\Pages;

class HomePageContent extends CmsPage
{
    protected static string $cmsPage = 'home';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'content/home';
}
