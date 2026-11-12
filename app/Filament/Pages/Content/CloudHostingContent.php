<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class CloudHostingContent extends CmsPage
{
    protected static string $cmsPage = 'cloudHosting';

    protected static string|\UnitEnum|null $navigationGroup = 'Hosting Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $slug = 'content/hosting/cloudHosting';
}
