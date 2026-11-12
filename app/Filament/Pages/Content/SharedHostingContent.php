<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class SharedHostingContent extends CmsPage
{
    protected static string $cmsPage = 'sharedHosting';

    protected static string|\UnitEnum|null $navigationGroup = 'Hosting Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $slug = 'content/hosting/sharedHosting';
}
