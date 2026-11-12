<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class BlogListContent extends CmsPage
{
    protected static string $cmsPage = 'blogList';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $slug = 'content/pages/blogList';
}
