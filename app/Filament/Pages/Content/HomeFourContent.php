<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HomeFourContent extends CmsPage
{
    protected static string $cmsPage = 'homeFour';

    protected static string|\UnitEnum|null $navigationGroup = 'Home Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'content/home/home-four';
}
