<?php

namespace AndreasElia\FilamentLaravelAnalytics\Widgets;

use AndreasElia\Analytics\Models\PageView;

class PagesWidget extends AnalyticsWidget
{
    protected function column(): string
    {
        return 'uri';
    }

    protected function heading(): string
    {
        return __('Pages');
    }

    protected function columnHeading(): string
    {
        return __('Page');
    }

    protected function url(PageView $row): ?string
    {
        return url($row->label);
    }
}
