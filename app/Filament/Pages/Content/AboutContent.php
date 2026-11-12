<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class AboutContent extends CmsPage
{
    protected static string $cmsPage = 'about';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-information-circle';

    protected static ?string $slug = 'content/pages/about';
}
