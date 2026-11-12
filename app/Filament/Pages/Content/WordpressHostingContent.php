<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class WordpressHostingContent extends CmsPage
{
    protected static string $cmsPage = 'wordpressHosting';

    protected static string|\UnitEnum|null $navigationGroup = 'Hosting Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-rocket-launch';

    protected static ?string $slug = 'content/hosting/wordpressHosting';
}
