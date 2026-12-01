<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HomeFiveContent extends CmsPage
{
    protected static string $cmsPage = 'homeFive';

    protected static string|\UnitEnum|null $navigationGroup = 'Home Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'content/home/home-five';
}
