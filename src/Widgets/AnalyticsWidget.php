<?php

namespace AndreasElia\FilamentLaravelAnalytics\Widgets;

use AndreasElia\Analytics\Models\PageView;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

abstract class AnalyticsWidget extends Widget
{
    protected string $view = 'filament-laravel-analytics::widgets.analytics';

    public string $filter = 'today';

    /**
     * The page_views column the widget groups by.
     */
    abstract protected function column(): string;

    abstract protected function heading(): string;

    abstract protected function columnHeading(): string;

    /**
     * The periods offered in the widget's filter, keyed by the value
     * accepted by the PageView model's filter scope.
     *
     * @return array<string, string>
     */
    protected function filters(): array
    {
        return [
            'today' => __('Today'),
            'yesterday' => __('Yesterday'),
            '7_days' => __('Last 7 days'),
            '30_days' => __('Last 30 days'),
            '6_months' => __('Last 6 months'),
            '12_months' => __('Last 12 months'),
        ];
    }

    protected function label(PageView $row): string
    {
        return (string) $row->label;
    }

    protected function url(PageView $row): ?string
    {
        return null;
    }

    protected function icon(PageView $row): ?string
    {
        return null;
    }

    protected function query(): Builder
    {
        $column = $this->column();

        return PageView::query()
            ->filter($this->period())
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->select($column.' as label', DB::raw('count(*) as users'))
            ->groupBy($column)
            ->orderByDesc('users')
            ->orderBy('label');
    }

    /**
     * Only a period the widget offers reaches the query, whatever the client sends.
     */
    protected function period(): string
    {
        return array_key_exists($this->filter, $this->filters()) ? $this->filter : 'today';
    }

    protected function getViewData(): array
    {
        return [
            'heading' => $this->heading(),
            'columnHeading' => $this->columnHeading(),
            'filters' => $this->filters(),
            'rows' => $this->query()->get()->map(fn (PageView $row): array => [
                'label' => $this->label($row),
                'url' => $this->url($row),
                'icon' => $this->icon($row),
                'users' => (int) $row->users,
            ]),
        ];
    }
}
