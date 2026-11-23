<?php

namespace App\Providers\Filament;

use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use App\Support\PluginInfo;
use Filament\Actions\Action;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use SolutionForest\SimpleContactForm\Resources\ContactForms\ContactFormResource;
use SolutionForest\SimpleContactForm\SimpleContactFormPlugin;

class ContactFormPanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        $key = PluginInfo::SIMPLE_CONTACT_FORM;
        $id = PluginInfo::panelId($key);

        return $this->configureDemoPanel($panel, $key)
            ->id($id)
            ->path($id)
            ->plugin(SimpleContactFormPlugin::make())
            ->widgets([])
            ->homeUrl(fn (): string => ContactFormResource::getUrl(panel: $id))
            ->renderHook(
                PanelsRenderHook::PAGE_HEADER_ACTIONS_AFTER,
                function () {
                    $action = Action::make('preview')
                        ->color('gray')
                        ->url(function () {
                            try {
                                $id = request()->route('record');
                                if (empty($id) || ! is_numeric($id)) {
                                    return null;
                                }

                                return route('contact-form.display', ['key' => $id]);
                            } catch (\Throwable $e) {
                                //
                            }

                            return null;
                        })
                        ->visible(fn (Action $action) => ! empty($action->getUrl()));

                    return $action->toHtmlString();
                },
                [
                    \SolutionForest\SimpleContactForm\Resources\ContactForms\Pages\ViewContactForms::class,
                    \SolutionForest\SimpleContactForm\Resources\ContactForms\Pages\EditContactForms::class,
                ]
            );
    }
}
