<?php

namespace AndreasElia\FilamentLaravelAnalytics\Tests\Fixtures;

use AndreasElia\FilamentLaravelAnalytics\FilamentLaravelAnalyticsPlugin;
use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->plugin(FilamentLaravelAnalyticsPlugin::make());
    }
}
