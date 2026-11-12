<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class BlogDetailsContent extends CmsPage
{
    protected static string $cmsPage = 'blogDetails';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $slug = 'content/pages/blogDetails';
}
