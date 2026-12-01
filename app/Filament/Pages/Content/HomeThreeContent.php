<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HomeThreeContent extends CmsPage
{
    protected static string $cmsPage = 'homeThree';

    protected static string|\UnitEnum|null $navigationGroup = 'Home Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'content/home/home-three';
}
