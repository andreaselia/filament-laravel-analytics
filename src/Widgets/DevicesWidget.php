<?php

namespace AndreasElia\FilamentLaravelAnalytics\Widgets;

use AndreasElia\Analytics\Models\PageView;

class DevicesWidget extends AnalyticsWidget
{
    protected function column(): string
    {
        return 'device';
    }

    protected function heading(): string
    {
        return __('Devices');
    }

    protected function columnHeading(): string
    {
        return __('Type');
    }

    protected function label(PageView $row): string
    {
        return ucfirst((string) $row->label);
    }
}
