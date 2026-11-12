<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class PricingContent extends CmsPage
{
    protected static string $cmsPage = 'pricing';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $slug = 'content/pages/pricing';
}
