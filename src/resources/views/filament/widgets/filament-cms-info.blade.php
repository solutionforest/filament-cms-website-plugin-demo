@use('App\Support\PluginInfo')
@use('Filament\Actions\ActionGroup')
@use('Filament\Actions\Action')
<x-filament-widgets::widget 
    class="fi-filament-cms-info-widget grid gap-6 grid-cols-2 md:grid-cols-4"
>
    @foreach (PluginInfo::allPlguins() as $pluginName)
        @php
            $panel = filament()->getPanel(PluginInfo::panelId($pluginName));
            $demoUrl = $panel?->getHomeUrl() ?? $panel?->getUrl() ?? null;
            $pluginUrl = PluginInfo::filamentPluginUrl($pluginName);
            
            $pluginDisplayName = PluginInfo::displayName($pluginName);
            $pluginVersion = PluginInfo::installedVersion($pluginName);

        @endphp
        <x-filament::section
            :class="\Arr::toCssClasses([
                'relative group cursor-pointer',
                '[&_.fi-section-content]:py-10',
                'transform transition hover:-translate-y-1 motion-reduce:transition-none motion-reduce:hover:transform-none hover:bg-primary-500/20',
            ])"
        >
            <span class="font-oswald text-[20px] font-[600] tracking-wider text-gray-700 dark:text-gray-200 group-hover:text-primary-500">{{ $pluginDisplayName }}</span>
            <div class="hover:visible flex gap-3 items-center justify-center">
                @if (filled($demoUrl))
                    <x-filament::link :href="$demoUrl">Demo</x-filament::link>
                @endif
                <x-filament::link :href="$pluginUrl" target="_blank" icon="heroicon-o-book-open">Documentation</x-filament::link>
            </div>
            <x-filament::badge class="absolute -top-3 -right-3" color="gray">{{ $pluginVersion }}</x-filament::badge>
        </x-filament::section>
    @endforeach
</x-filament-widgets::widget>
