<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class BusinessMailContent extends CmsPage
{
    protected static string $cmsPage = 'businessMail';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $slug = 'content/pages/businessMail';
}
