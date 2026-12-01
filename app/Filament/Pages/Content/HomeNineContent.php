<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HomeNineContent extends CmsPage
{
    protected static string $cmsPage = 'homeNine';

    protected static string|\UnitEnum|null $navigationGroup = 'Home Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 9;

    protected static ?string $slug = 'content/home/home-nine';
}
