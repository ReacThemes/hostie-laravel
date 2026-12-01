<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\RouteServiceProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    RouteServiceProvider::class,
];
