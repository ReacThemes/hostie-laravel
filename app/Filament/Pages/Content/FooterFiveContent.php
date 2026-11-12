<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class FooterFiveContent extends CmsPage
{
    protected static string $cmsPage = 'footer_five';

    protected static string|\UnitEnum|null $navigationGroup = 'Other Layouts';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-group';

    protected static ?string $slug = 'content/layout/footer_five';
}
