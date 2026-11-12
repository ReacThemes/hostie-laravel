<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class BlogGridContent extends CmsPage
{
    protected static string $cmsPage = 'blogGrid';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $slug = 'content/pages/blogGrid';
}
