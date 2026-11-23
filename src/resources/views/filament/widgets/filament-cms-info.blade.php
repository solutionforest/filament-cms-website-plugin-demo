@use('App\Support\PluginInfo')
<x-filament-widgets::widget class="fi-filament-cms-info-widget">
    <x-filament::section>
        @foreach (PluginInfo::allPlguins() as $pluginName)
            @php
                $panel = filament()->getPanel(PluginInfo::panelId($pluginName));
                $demoUrl = $panel->getHomeUrl() ?? $panel->getUrl();
            @endphp
            <div style="display: flex; gap: 0.4rem; align-items: center; width: 100%;">
                <span class="text-sm">
                    {{ PluginInfo::displayName($pluginName) }}
                </span>
                <x-filament::badge
                    :href="PluginInfo::filamentPluginUrl($pluginName)"
                    tag="a"
                    target="_blank"
                    color="gray"
                    outlined
                    size="sm"
                    icon="heroicon-m-arrow-top-right-on-square"
                >
                    {{ PluginInfo::installedVersion($pluginName) }}
                </x-filament::badge>
                <x-filament::link
                    :href="$demoUrl"
                    size="sm"
                    icon="heroicon-m-arrow-right"
                    style="margin-left: auto;"
                    :tooltip="PluginInfo::displayName($pluginName)"
                >
                    View Demo
                </x-filament::link>
            </div>
        @endforeach
    </x-filament::section>
</x-filament-widgets::widget>
