<?php

namespace App\Providers\Filament;

use App\Filament\Resources\ApprovalFlows\ApprovalFlowResource;
use App\Flows\PurchaseFlow;
use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use App\Support\PluginInfo;
use Filament\Panel;
use Filament\PanelProvider;
use SolutionForest\FilamentFlowBuilder\FlowBuilderPlugin;

class FlowBuilderPanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        $key = PluginInfo::FLOW_BUILDER;
        $id = PluginInfo::panelId($key);

        return $this->configureDemoPanel($panel, $key)
            ->id($id)
            ->path($id)
            ->plugin(FlowBuilderPlugin::make()->definitions([PurchaseFlow::class]))
            ->resources([
                ApprovalFlowResource::class,
            ])
            ->widgets([])
            ->homeUrl(fn (): string => ApprovalFlowResource::getUrl(panel: $id));
    }
}
