<?php
/**
 * Title: Questions and answers
 * Slug: featherlite/faq
 * Categories: featherlite, text
 * Keywords: faq, questions, accordion, help
 * Description: Frequently asked questions as an accordion, one open at a time.
 * Viewport Width: 1400
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Questions and answers', 'featherlite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:details {"className":"is-style-accordion","name":"faq"} -->
<details class="wp-block-details is-style-accordion"><summary><?php esc_html_e( 'How long does a project take?', 'featherlite' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Most websites take four to eight weeks from the first meeting to launch.', 'featherlite' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-accordion","name":"faq"} -->
<details class="wp-block-details is-style-accordion"><summary><?php esc_html_e( 'Can I update the site myself?', 'featherlite' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Everything is built with the WordPress block editor, so you can change text, images and pages without help.', 'featherlite' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-accordion","name":"faq"} -->
<details class="wp-block-details is-style-accordion"><summary><?php esc_html_e( 'Do you offer hosting?', 'featherlite' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'We recommend and set up hosting for you, and can look after updates and backups.', 'featherlite' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-accordion","name":"faq"} -->
<details class="wp-block-details is-style-accordion"><summary><?php esc_html_e( 'What does it cost?', 'featherlite' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Every project is different. Tell us what you need and we will send a fixed quote.', 'featherlite' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->
