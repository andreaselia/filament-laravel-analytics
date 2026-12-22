<?php

namespace AndreasElia\FilamentLaravelAnalytics;

use AndreasElia\FilamentLaravelAnalytics\Widgets\DevicesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\PagesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\SourcesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\UsersWidget;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Widgets\Widget;

class FilamentLaravelAnalyticsPlugin implements Plugin
{
    /** @var array<class-string<Widget>> */
    protected array $widgets = [
        PagesWidget::class,
        SourcesWidget::class,
        UsersWidget::class,
        DevicesWidget::class,
    ];

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-laravel-analytics';
    }

    /**
     * Register only some of the widgets, in the given order.
     *
     * @param  array<class-string<Widget>>  $widgets
     */
    public function widgets(array $widgets): static
    {
        $this->widgets = $widgets;

        return $this;
    }

    public function register(Panel $panel): void
    {
        $panel->widgets($this->widgets);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
