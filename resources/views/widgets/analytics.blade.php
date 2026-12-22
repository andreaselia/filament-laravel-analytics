<x-filament-widgets::widget class="fi-la-widget">
    <x-filament::section :heading="$heading">
        <x-slot name="afterHeader">
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="filter">
                    @foreach ($filters as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </x-slot>

        <div class="fi-la-table">
            <div class="fi-la-table-header">
                <span>{{ $columnHeading }}</span>
                <span>{{ __('Users') }}</span>
            </div>

            <div class="fi-la-table-body">
                @forelse ($rows as $row)
                    <div class="fi-la-table-row">
                        <span class="fi-la-table-label">
                            @if ($row['icon'])
                                <img class="fi-la-table-icon" src="{{ $row['icon'] }}" alt="" loading="lazy" />
                            @endif

                            @if ($row['url'])
                                <a href="{{ $row['url'] }}" target="_blank" rel="noopener noreferrer">{{ $row['label'] }}</a>
                            @else
                                <span>{{ $row['label'] }}</span>
                            @endif
                        </span>

                        <span class="fi-la-table-users">{{ $row['users'] }}</span>
                    </div>
                @empty
                    <div class="fi-la-table-empty">{{ __('No page views in this period.') }}</div>
                @endforelse
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
