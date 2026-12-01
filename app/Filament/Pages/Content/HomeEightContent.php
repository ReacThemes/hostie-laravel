<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HomeEightContent extends CmsPage
{
    protected static string $cmsPage = 'homeEight';

    protected static string|\UnitEnum|null $navigationGroup = 'Home Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 8;

    protected static ?string $slug = 'content/home/home-eight';
}
