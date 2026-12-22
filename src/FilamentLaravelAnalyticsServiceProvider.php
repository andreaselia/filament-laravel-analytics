<?php

namespace AndreasElia\FilamentLaravelAnalytics;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentLaravelAnalyticsServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-laravel-analytics';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews('filament-laravel-analytics');
    }

    public function packageBooted(): void
    {
        FilamentAsset::register([
            Css::make('filament-laravel-analytics', __DIR__.'/../resources/css/filament-laravel-analytics.css'),
        ], 'andreaselia/filament-laravel-analytics');
    }
}
