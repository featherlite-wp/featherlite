<?php
/**
 * Title: Widget: recent posts
 * Slug: featherlite/widget-recent-posts
 * Categories: featherlite-widgets
 * Keywords: recent posts, latest, sidebar, widget
 * Description: The five latest posts with dates.
 * Viewport Width: 1400
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"className":"fl-widget","layout":{"type":"default"}} -->
<div class="wp-block-group fl-widget"><!-- wp:heading {"level":2,"className":"fl-widget-title","fontSize":"small"} -->
<h2 class="wp-block-heading fl-widget-title has-small-font-size"><?php esc_html_e( 'Recent posts', 'featherlite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":5,"displayPostDate":true,"className":"fl-widget-list"} /--></div>
<!-- /wp:group -->
