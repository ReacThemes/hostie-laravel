<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class FaqContent extends CmsPage
{
    protected static string $cmsPage = 'faq';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $slug = 'content/pages/faq';
}
