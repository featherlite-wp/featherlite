<?php
/**
 * Title: Widget: about
 * Slug: featherlite/widget-about
 * Categories: featherlite-widgets
 * Keywords: about, bio, sidebar, footer, widget
 * Description: A short introduction with social links.
 * Viewport Width: 1400
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"className":"fl-widget","layout":{"type":"default"}} -->
<div class="wp-block-group fl-widget"><!-- wp:heading {"level":2,"className":"fl-widget-title","fontSize":"small"} -->
<h2 class="wp-block-heading fl-widget-title has-small-font-size"><?php esc_html_e( 'About', 'featherlite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'A short introduction: who you are, what you do and for whom. Two or three sentences are enough.', 'featherlite' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-logos-only"} -->
<ul class="wp-block-social-links has-small-icon-size is-style-logos-only"><!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->
