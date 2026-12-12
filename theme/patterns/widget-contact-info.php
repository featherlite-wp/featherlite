<?php
/**
 * Title: Widget: contact info
 * Slug: featherlite/widget-contact-info
 * Categories: featherlite-widgets
 * Keywords: contact, address, email, phone, footer, widget
 * Description: Address, email and phone, with spam-protected email.
 * Viewport Width: 1400
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"className":"fl-widget","layout":{"type":"default"}} -->
<div class="wp-block-group fl-widget"><!-- wp:heading {"level":2,"className":"fl-widget-title","fontSize":"small"} -->
<h2 class="wp-block-heading fl-widget-title has-small-font-size"><?php esc_html_e( 'Contact', 'featherlite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain","fontSize":"small"} -->
<ul class="wp-block-list is-style-plain has-small-font-size"><!-- wp:list-item -->
<li><?php esc_html_e( 'Example Street 12, 00100 Helsinki', 'featherlite' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>[email]hello@example.com[/email]</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>[tel]+358 40 123 4567[/tel]</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
