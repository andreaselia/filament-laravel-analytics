# Filament Laravel Analytics

Dashboard widgets for [Laravel Analytics](https://github.com/andreaselia/laravel-analytics) in your [Filament](https://filamentphp.com) panel: top pages, traffic sources, visitor countries and device types, each with a period filter.

![Screenshot](https://user-images.githubusercontent.com/5033092/184727147-59c5e72e-b16c-4e5e-9764-e5c935b043d1.png)

## Requirements

- PHP 8.3 or newer
- Laravel 12 or 13
- Filament 4 or 5
- [andreaselia/analytics](https://github.com/andreaselia/laravel-analytics) 5, installed and recording page views

## Installation

```bash
composer require andreaselia/filament-laravel-analytics
```

Register the plugin in your panel provider:

```php
use AndreasElia\FilamentLaravelAnalytics\FilamentLaravelAnalyticsPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(FilamentLaravelAnalyticsPlugin::make());
}
```

Then publish Filament's assets so the widget stylesheet is served:

```bash
php artisan filament:assets
```

The four widgets now appear on the panel's dashboard.

## Choosing widgets

Pass the widgets you want, in the order you want them:

```php
use AndreasElia\FilamentLaravelAnalytics\Widgets\DevicesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\PagesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\SourcesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\UsersWidget;

->plugin(
    FilamentLaravelAnalyticsPlugin::make()
        ->widgets([PagesWidget::class, SourcesWidget::class])
)
```

You can also skip the plugin and add the widget classes to a dashboard or page yourself, as with any Filament widget.

## Periods

Each widget has a dropdown for today, yesterday, the last 7 or 30 days, and the last 6 or 12 months. Dates use the timezone Laravel Analytics resolves, which you can change with `PageView::resolveTimezoneUsing()` as described in that package's README.

## Upgrading from 1.x

Version 2 targets Filament 4 and 5 and Laravel Analytics 5. The widgets are no longer registered automatically: add `FilamentLaravelAnalyticsPlugin::make()` to your panel provider as shown above, and run `php artisan filament:assets`. The widget class names are unchanged.

## License

The MIT License (MIT). Please see [LICENSE](LICENSE) for more information.
