<?php

namespace AndreasElia\FilamentLaravelAnalytics\Tests\Feature;

use AndreasElia\Analytics\Models\PageView;
use AndreasElia\FilamentLaravelAnalytics\Tests\TestCase;
use AndreasElia\FilamentLaravelAnalytics\Widgets\DevicesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\PagesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\SourcesWidget;
use AndreasElia\FilamentLaravelAnalytics\Widgets\UsersWidget;
use Carbon\CarbonInterface;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;

class WidgetsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->pageView(['uri' => '/about', 'source' => 'https://news.ycombinator.com/item?id=1', 'country' => 'en-GB', 'device' => 'desktop']);
        $this->pageView(['uri' => '/about', 'source' => 'https://news.ycombinator.com/', 'country' => 'en-GB', 'device' => 'desktop']);
        $this->pageView(['uri' => '/about', 'source' => null, 'country' => 'en-US', 'device' => 'phone']);
        $this->pageView(['uri' => '/pricing', 'source' => null, 'country' => 'en-GB', 'device' => 'desktop']);
    }

    #[Test]
    public function the_pages_widget_lists_pages_by_views_with_links(): void
    {
        $component = Livewire::test(PagesWidget::class)
            ->assertOk()
            ->assertSee('Pages')
            ->assertSee('/about')
            ->assertSee('/pricing')
            ->assertSeeHtml('href="'.url('/about').'"');

        $this->assertOrdered($component->html(), '/about', '/pricing');
    }

    #[Test]
    public function the_sources_widget_skips_direct_visits_and_links_to_the_source(): void
    {
        Livewire::test(SourcesWidget::class)
            ->assertOk()
            ->assertSee('Sources')
            ->assertSee('news.ycombinator.com')
            ->assertSeeHtml('href="https://news.ycombinator.com"')
            ->assertDontSee('/about');

        $this->assertSame(1, substr_count(Livewire::test(SourcesWidget::class)->html(), 'fi-la-table-row"'));
    }

    #[Test]
    public function the_users_widget_groups_by_country_name(): void
    {
        $component = Livewire::test(UsersWidget::class)
            ->assertOk()
            ->assertSee('Users')
            ->assertSee('United Kingdom')
            ->assertSee('United States');

        $this->assertOrdered($component->html(), 'United Kingdom', 'United States');
    }

    #[Test]
    public function the_devices_widget_capitalises_the_device_type(): void
    {
        $component = Livewire::test(DevicesWidget::class)
            ->assertOk()
            ->assertSee('Devices')
            ->assertSee('Desktop')
            ->assertSee('Phone');

        $this->assertOrdered($component->html(), 'Desktop', 'Phone');
    }

    #[Test]
    public function the_filter_limits_the_period(): void
    {
        $this->pageView(['uri' => '/old', 'country' => 'en-GB', 'device' => 'desktop'], now()->subDays(10));
        $this->pageView(['uri' => '/yesterday', 'country' => 'en-GB', 'device' => 'desktop'], now()->subDay()->startOfDay()->addHours(12));

        Livewire::test(PagesWidget::class)
            ->assertDontSee('/old')
            ->assertDontSee('/yesterday')
            ->set('filter', 'yesterday')
            ->assertSee('/yesterday')
            ->assertDontSee('/old')
            ->assertDontSee('/about')
            ->set('filter', '7_days')
            ->assertSee('/about')
            ->assertSee('/yesterday')
            ->assertDontSee('/old')
            ->set('filter', '30_days')
            ->assertSee('/old');
    }

    #[Test]
    public function an_unknown_filter_falls_back_to_today(): void
    {
        $this->pageView(['uri' => '/old', 'country' => 'en-GB', 'device' => 'desktop'], now()->subDays(10));

        Livewire::test(PagesWidget::class)
            ->set('filter', '999_centuries')
            ->assertOk()
            ->assertSee('/about')
            ->assertDontSee('/old');
    }

    #[Test]
    public function rows_without_a_value_are_left_out(): void
    {
        $this->pageView(['uri' => '/about', 'country' => '', 'device' => 'desktop']);
        $this->pageView(['uri' => '/about', 'country' => null, 'device' => null]);

        $this->assertSame(2, substr_count(Livewire::test(UsersWidget::class)->html(), 'fi-la-table-row"'));
        $this->assertSame(2, substr_count(Livewire::test(DevicesWidget::class)->html(), 'fi-la-table-row"'));
    }

    #[Test]
    public function an_empty_period_says_so(): void
    {
        PageView::query()->delete();

        Livewire::test(PagesWidget::class)
            ->assertOk()
            ->assertSee('No page views in this period.');
    }

    protected function pageView(array $attributes, ?CarbonInterface $at = null): PageView
    {
        return PageView::forceCreate(array_merge([
            'session' => 'abc',
            'browser' => 'Chrome',
            'created_at' => $at ?? now(),
            'updated_at' => $at ?? now(),
        ], $attributes));
    }

    protected function assertOrdered(string $html, string $first, string $second): void
    {
        $this->assertLessThan(strpos($html, $second), strpos($html, $first), "Expected [$first] to be listed before [$second].");
    }
}
