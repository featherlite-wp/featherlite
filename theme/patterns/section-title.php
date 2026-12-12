<?php
/**
 * Title: Section title
 * Slug: featherlite/section-title
 * Categories: featherlite
 * Keywords: heading, title, intro, subtitle
 * Description: A small label, a heading and an introduction, centred.
 * Viewport Width: 1200
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"is-style-subtitle"} -->
<p class="has-text-align-center is-style-subtitle"><?php esc_html_e( 'What we do', 'featherlite' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","className":"is-style-line-under"} -->
<h2 class="wp-block-heading has-text-align-center is-style-line-under"><?php esc_html_e( 'Services built around your goals', 'featherlite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"is-style-lead"} -->
<p class="has-text-align-center is-style-lead"><?php esc_html_e( 'A short introduction that tells visitors what this section is about and why it matters to them.', 'featherlite' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
