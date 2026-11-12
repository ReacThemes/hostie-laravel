<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class TechnologyContent extends CmsPage
{
    protected static string $cmsPage = 'technology';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $slug = 'content/pages/technology';
}
