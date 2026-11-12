<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class WhoisContent extends CmsPage
{
    protected static string $cmsPage = 'whois';

    protected static string|\UnitEnum|null $navigationGroup = 'Domain Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static ?string $slug = 'content/domain/whois';
}
