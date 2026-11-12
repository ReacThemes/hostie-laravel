<?php

namespace App\Filament\Pages;

class MenuBuilder extends CmsPage
{
    protected static string $cmsPage = 'menu';

    protected static string|\UnitEnum|null $navigationGroup = 'Menus';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bars-3-bottom-left';

    protected static ?int $navigationSort = -1;

    protected static ?string $slug = 'menu-builder';
}
