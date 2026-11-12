<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class DomainRegistrationContent extends CmsPage
{
    protected static string $cmsPage = 'domainRegistration';

    protected static string|\UnitEnum|null $navigationGroup = 'Domain Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $slug = 'content/domain/domainRegistration';
}
