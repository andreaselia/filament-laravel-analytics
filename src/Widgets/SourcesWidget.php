<?php

namespace AndreasElia\FilamentLaravelAnalytics\Widgets;

use AndreasElia\Analytics\Models\PageView;

class SourcesWidget extends AnalyticsWidget
{
    protected function column(): string
    {
        return 'source';
    }

    protected function heading(): string
    {
        return __('Sources');
    }

    protected function columnHeading(): string
    {
        return __('Source');
    }

    protected function url(PageView $row): ?string
    {
        return 'https://'.$row->label;
    }

    protected function icon(PageView $row): ?string
    {
        return 'https://www.google.com/s2/favicons?domain='.urlencode($row->label).'&sz=32';
    }
}
