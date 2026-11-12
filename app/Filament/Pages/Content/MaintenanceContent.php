<?php

namespace App\Filament\Pages\Content;

use App\Filament\Pages\CmsPage;

class MaintenanceContent extends CmsPage
{
    protected static string $cmsPage = 'maintenance';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $slug = 'content/pages/maintenance';
}
