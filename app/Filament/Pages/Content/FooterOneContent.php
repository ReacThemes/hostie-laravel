<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class FooterOneContent extends CmsPage
{
    protected static string $cmsPage = 'footer_one';

    protected static string|\UnitEnum|null $navigationGroup = 'Other Layouts';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-window';

    protected static ?string $slug = 'content/layout/footer_one';
}
