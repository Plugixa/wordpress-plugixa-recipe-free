<?php
/**
 * What a page builder's editor shows where a recipe widget has nothing to draw yet.
 *
 * Only ever printed inside the editor: a visitor gets nothing, as before.
 *
 * @package PlugixaRecipe
 *
 * @var string $pxr_placeholder_message What the editor is told (plain text).
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- template-scope render variable, set by the caller.
?>
<div class="pxr-editor-placeholder pxr:flex pxr:items-center pxr:gap-3 pxr:rounded-lg pxr:border-2 pxr:border-dashed pxr:p-6 pxr:text-sm pxr:leading-relaxed">
    <span class="dashicons dashicons-food pxr:shrink-0" aria-hidden="true"></span>
    <p class="pxr:m-0">
        <strong class="pxr:block"><?php esc_html_e( 'Recipe', 'plugixa-recipe' ); ?></strong>
        <?php echo esc_html( $pxr_placeholder_message ); ?>
    </p>
</div>
