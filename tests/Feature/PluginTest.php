<?php

namespace AndreasElia\FilamentLaravelAnalytics\Tests\Feature;

use AndreasElia\FilamentLaravelAnalytics\FilamentLaravelAnalyticsPlugin;
use AndreasElia\FilamentLaravelAnalytics\Tests\TestCase;
use AndreasElia\FilamentLaravelAnalytics\Widgets\DevicesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\PagesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\SourcesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\UsersWidget;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Facades\FilamentAsset;
use PHPUnit\Framework\Attributes\Test;

class PluginTest extends TestCase
{
    #[Test]
    public function it_registers_every_widget_on_the_panel(): void
    {
        $widgets = Filament::getPanel('admin')->getWidgets();

        foreach ([PagesWidget::class, SourcesWidget::class, UsersWidget::class, DevicesWidget::class] as $widget) {
            $this->assertContains($widget, $widgets);
        }
    }

    #[Test]
    public function the_widgets_can_be_limited(): void
    {
        $panel = Panel::make()->id('reports');

        FilamentLaravelAnalyticsPlugin::make()
            ->widgets([PagesWidget::class, DevicesWidget::class])
            ->register($panel);

        $this->assertSame([PagesWidget::class, DevicesWidget::class], array_values($panel->getWidgets()));
    }

    #[Test]
    public function it_registers_its_stylesheet_with_filament(): void
    {
        $href = FilamentAsset::getStyleHref('filament-laravel-analytics', 'andreaselia/filament-laravel-analytics');

        $this->assertStringContainsString('filament-laravel-analytics', $href);
    }
}
