<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class FooterFourContent extends CmsPage
{
    protected static string $cmsPage = 'footer_four';

    protected static string|\UnitEnum|null $navigationGroup = 'Other Layouts';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-window';

    protected static ?string $slug = 'content/layout/footer_four';
}
