<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HeaderFiveContent extends CmsPage
{
    protected static string $cmsPage = 'header_five';

    protected static string|\UnitEnum|null $navigationGroup = 'Other Layouts';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bars-3';

    protected static ?string $slug = 'content/layout/header_five';
}
