<?php
/**
 * @package PlugixaRecipe
 */

namespace PlugixaRecipe\Modules\Views;

defined('ABSPATH') || exit;

/**
 * This module's admin-app strings, keyed the way the React app asks for them.
 *
 * Merged into the page config by ModuleRegistry::strings() - for every module, switched on
 * or not, because a disabled module's name still appears on its App Manager card.
 */
final class Strings {

    /** @return array<string, string> i18n key => translated text */
    public static function all(): array {
        return [
            'views' => __('Views', 'plugixa-recipe'),
            'vw_dark_mode' => __('Dark mode', 'plugixa-recipe'),
            'vw_dark_off' => __('Off', 'plugixa-recipe'),
            'vw_dark_on' => __('On', 'plugixa-recipe'),
            'vw_dark_auto' => __('Follow device', 'plugixa-recipe'),
            'vw_dark_hint' => __('Applies to listings that use this view. The default view also colours the recipe pages and the category and cuisine pages.', 'plugixa-recipe'),
            'vw_edit_light' => __('Light colours', 'plugixa-recipe'),
            'vw_edit_dark' => __('Dark colours', 'plugixa-recipe'),
        ];
    }
}
