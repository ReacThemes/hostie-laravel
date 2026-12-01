<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HeaderThreeContent extends CmsPage
{
    protected static string $cmsPage = 'header_three';

    protected static string|\UnitEnum|null $navigationGroup = 'Other Layouts';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-window';

    protected static ?string $slug = 'content/layout/header_three';
}
