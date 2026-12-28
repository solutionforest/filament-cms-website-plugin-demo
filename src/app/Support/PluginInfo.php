<?php

namespace App\Support;

use Composer\InstalledVersions;

class PluginInfo
{
    public const CMS_WEBSITE_PLUGIN = 'solution-forest/filament-cms-website-plugin';
    public const TREE = 'solution-forest/filament-tree';
    public const NESTABLE_TREE = 'solution-forest/filament-nestable-tree';
    public const TAB_PLUGIN = 'solution-forest/tab-layout-plugin';
    public const SIMPLE_LIGHTBOX = 'solution-forest/filament-simplelightbox';
    public const SIMPLE_CONTACT_FORM = 'solution-forest/simple-contact-form';
    public const UNSAVED_CHANGES_BAR = 'solutionforest/filament-unsaved-changes-bar';
    public const FLOW_BUILDER = 'solutionforest/filament-flow-builder';

    /**
     * @return list<string>
     */
    public static function allPlguins(): array
    {
        return [
            self::CMS_WEBSITE_PLUGIN,
            self::TREE,
            self::NESTABLE_TREE,
            self::TAB_PLUGIN,
            self::SIMPLE_LIGHTBOX,
            self::SIMPLE_CONTACT_FORM,
            self::UNSAVED_CHANGES_BAR,
            self::FLOW_BUILDER,
        ];
    }

    public static function panelId(string $pluginName): string
    {
        return match ($pluginName) {
            self::CMS_WEBSITE_PLUGIN => 'cms',
            self::TREE => 'tree',
            self::NESTABLE_TREE => 'nestable-tree',
            self::TAB_PLUGIN => 'tab',
            self::SIMPLE_LIGHTBOX => 'lightbox',
            self::SIMPLE_CONTACT_FORM => 'contact-form',
            self::UNSAVED_CHANGES_BAR => 'unsaved-changes-bar',
            self::FLOW_BUILDER => 'flow-builder',
            default => $pluginName,
        };
    }

    public static function displayName(string $pluginName): string
    {
        return match ($pluginName) {
            self::CMS_WEBSITE_PLUGIN => 'CMS Website Plugin',
            self::TREE => 'Tree',
            self::NESTABLE_TREE => 'Nestable Tree',
            self::TAB_PLUGIN => 'Tab',
            self::SIMPLE_LIGHTBOX => 'Simple LightBox',
            self::SIMPLE_CONTACT_FORM => 'Simple Contact Form',
            self::UNSAVED_CHANGES_BAR => 'Unsaved Changes Bar',
            self::FLOW_BUILDER => 'Flow Builder',
            default => $pluginName,
        };
    }

    public static function getDocLink(): string
    {
        return 'https://solutionforest.github.io/plugins-doc-site';
    }

    public static function getDemoGithubLink(): string
    {
        return "https://github.com/solutionforest/filament-cms-website-plugin-demo";
    }

    public static function installedVersion(string $pluginName): ?string
    {
        return InstalledVersions::getPrettyVersion($pluginName);
    }

    public static function filamentPluginUrl(string $pluginName): ?string
    {
        $slug = match ($pluginName) {
            self::CMS_WEBSITE_PLUGIN => 'solution-forest-cms-website',
            self::TREE => 'solution-forest-tree',
            self::NESTABLE_TREE => 'solution-forest-filament-nestable-tree',
            self::TAB_PLUGIN => 'solution-forest-tab-layout-plugin',
            self::SIMPLE_LIGHTBOX => 'solution-forest-simplelightbox',
            self::SIMPLE_CONTACT_FORM => 'solution-forest-simple-contact-form',
            self::UNSAVED_CHANGES_BAR => 'solution-forest-unsaved-changes-bar',
            self::FLOW_BUILDER => null,
            default => null,
        };

        if ($pluginName === self::FLOW_BUILDER) {
            return 'https://solutionforest.github.io/filament-flow-builder/';
        }

        if (empty($slug)) {
            return null;
        }

        return "https://filamentphp.com/plugins/{$slug}";
    }
}
