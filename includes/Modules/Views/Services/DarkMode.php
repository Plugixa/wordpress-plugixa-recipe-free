<?php
/**
 * Copyright (C) 2026 Plugixa (https://plugixa.com)
 * License: GNU General Public License v2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 */

namespace PlugixaRecipe\Modules\Views\Services;

defined('ABSPATH') || exit;

/**
 * Whether a recipe surface is drawn light, dark, or following the visitor's device.
 *
 * ONE answer for every surface: the listing, the recipe page, a recipe embedded in a post,
 * the category / cuisine archive and the premium layouts. Until December 2026 only the
 * listing asked; every other page printed the light palette whatever the view said, so on
 * a dark theme its titles were dark text on a dark page.
 *
 * The view stores `darkMode.mode` (`disabled` / `enabled` / `auto`). A view saved before
 * that key existed has only the switch `darkMode.enabled`, read as on / off. A listing's
 * own `dark_mode` attribute, when it names a state, wins over its view.
 *
 * @since 1.5.2
 */
final class DarkMode {

    public const OFF  = 'disabled';
    public const ON   = 'enabled';
    public const AUTO = 'auto';

    /**
     * @param array<string, mixed> $view_config The view config, raw or normalised.
     * @param mixed                $override    A shortcode's `dark_mode` attribute, if any.
     * @return string One of the three constants.
     */
    public static function state(array $view_config, $override = null): string {
        if (null !== $override && false !== $override && 'false' !== $override) {
            $state = self::read($override);
            if (self::OFF !== $state) {
                return $state;
            }
        }

        $dark = $view_config['darkMode'] ?? null;
        if (is_array($dark) && isset($dark['mode'])) {
            return self::read($dark['mode']);
        }

        if (!empty($view_config['dark_mode'])) {
            $state = self::read($view_config['dark_mode']);
            if (self::OFF !== $state) {
                return $state;
            }
        }

        return (is_array($dark) && !empty($dark['enabled'])) ? self::ON : self::OFF;
    }

    /**
     * The class the surface's root carries: `pxr-dark` when dark is forced. In auto mode the
     * page script adds it while the device asks for dark.
     */
    public static function root_class(string $state): string {
        return self::ON === $state ? 'pxr-dark' : '';
    }

    /**
     * Tri-state strings, booleans, and the filter_var spellings ('true' / '1' / 'on').
     *
     * @param mixed $value
     */
    public static function read($value): string {
        if (true === $value || 1 === $value || '1' === $value || self::ON === $value) {
            return self::ON;
        }
        if (self::AUTO === $value) {
            return self::AUTO;
        }
        if (is_string($value) && in_array(strtolower($value), ['true', 'on', 'yes'], true)) {
            return self::ON;
        }
        return self::OFF;
    }
}
