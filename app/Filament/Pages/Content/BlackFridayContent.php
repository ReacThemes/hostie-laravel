<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class BlackFridayContent extends CmsPage
{
    protected static string $cmsPage = 'blackFriday';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?string $slug = 'content/pages/blackFriday';
}
