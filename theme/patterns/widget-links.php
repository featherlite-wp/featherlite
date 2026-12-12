<?php
/**
 * Title: Widget: links
 * Slug: featherlite/widget-links
 * Categories: featherlite-widgets
 * Keywords: links, menu, footer, widget
 * Description: A short list of links, for footer columns.
 * Viewport Width: 1400
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"className":"fl-widget","layout":{"type":"default"}} -->
<div class="wp-block-group fl-widget"><!-- wp:heading {"level":2,"className":"fl-widget-title","fontSize":"small"} -->
<h2 class="wp-block-heading fl-widget-title has-small-font-size"><?php esc_html_e( 'Company', 'featherlite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain","fontSize":"small"} -->
<ul class="wp-block-list is-style-plain has-small-font-size"><!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'About us', 'featherlite' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Services', 'featherlite' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Work', 'featherlite' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Contact', 'featherlite' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
