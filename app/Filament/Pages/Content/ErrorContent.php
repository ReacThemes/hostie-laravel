<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class ErrorContent extends CmsPage
{
    protected static string $cmsPage = 'error';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $slug = 'content/pages/error';
}
