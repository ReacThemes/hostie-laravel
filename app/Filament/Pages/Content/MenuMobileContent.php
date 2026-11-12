<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class MenuMobileContent extends CmsPage
{
    protected static string $cmsPage = 'menu_mobile';

    protected static string|\UnitEnum|null $navigationGroup = 'Menus';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bars-3';

    protected static ?string $slug = 'content/layout/menu_mobile';
}
