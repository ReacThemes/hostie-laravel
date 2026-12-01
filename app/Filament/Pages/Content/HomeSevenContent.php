<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HomeSevenContent extends CmsPage
{
    protected static string $cmsPage = 'homeSeven';

    protected static string|\UnitEnum|null $navigationGroup = 'Home Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 7;

    protected static ?string $slug = 'content/home/home-seven';
}
