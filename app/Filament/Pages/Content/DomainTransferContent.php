<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class DomainTransferContent extends CmsPage
{
    protected static string $cmsPage = 'domainTransfer';

    protected static string|\UnitEnum|null $navigationGroup = 'Domain Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $slug = 'content/domain/domainTransfer';
}
