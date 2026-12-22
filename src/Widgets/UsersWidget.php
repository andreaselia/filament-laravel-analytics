<?php

namespace AndreasElia\FilamentLaravelAnalytics\Widgets;

class UsersWidget extends AnalyticsWidget
{
    protected function column(): string
    {
        return 'country';
    }

    protected function heading(): string
    {
        return __('Users');
    }

    protected function columnHeading(): string
    {
        return __('Country');
    }
}
