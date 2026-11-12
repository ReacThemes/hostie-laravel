<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class DomainCheckerContent extends CmsPage
{
    protected static string $cmsPage = 'domainChecker';

    protected static string|\UnitEnum|null $navigationGroup = 'Domain Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-magnifying-glass';

    protected static ?string $slug = 'content/domain/domainChecker';
}
