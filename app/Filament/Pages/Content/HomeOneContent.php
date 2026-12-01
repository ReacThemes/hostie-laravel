<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HomeOneContent extends CmsPage
{
    protected static string $cmsPage = 'homeOne';

    protected static string|\UnitEnum|null $navigationGroup = 'Home Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'content/home/home-one';
}
