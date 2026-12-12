<?php
/**
 * Title: Split content
 * Slug: featherlite/split-content
 * Categories: featherlite, featured
 * Keywords: split, half, image and text, media
 * Description: A full-width band: image on one half, text on the other.
 * Viewport Width: 1400
 *
 * @package Featherlite
 */

?>
<!-- wp:media-text {"align":"full","mediaType":"image","mediaWidth":50,"imageFill":true,"className":"is-style-section-soft","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-media-text alignfull is-stacked-on-mobile is-image-fill-element is-style-section-soft" style="margin-top:0;margin-bottom:0"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-1.svg' ) ); ?>" alt="" style="object-position:50% 50%"/></figure><div class="wp-block-media-text__content"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"520px","justifyContent":"left"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-subtitle"} -->
<p class="is-style-subtitle"><?php esc_html_e( 'About us', 'featherlite' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'A small team with big attention to detail', 'featherlite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Use this space to tell your story. Keep it short and specific, and finish with one clear next step for the reader.', 'featherlite' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Meet the team', 'featherlite' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:media-text -->
