<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class HomeElevenContent extends CmsPage
{
    protected static string $cmsPage = 'homeEleven';

    protected static string|\UnitEnum|null $navigationGroup = 'Home Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 11;

    protected static ?string $slug = 'content/home/home-eleven';
}
