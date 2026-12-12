<?php
/**
 * Title: Media boxes
 * Slug: featherlite/media-boxes
 * Categories: featherlite, gallery
 * Keywords: media, portfolio, images, gallery, caption
 * Description: Three tall images with their captions on top.
 * Viewport Width: 1400
 *
 * @package Featherlite
 */

?>
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-caption-overlay"} -->
<figure class="wp-block-image size-full is-style-caption-overlay"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-1.svg' ) ); ?>" alt="" style="aspect-ratio:3/4;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Brand identity', 'featherlite' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-caption-overlay"} -->
<figure class="wp-block-image size-full is-style-caption-overlay"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-2.svg' ) ); ?>" alt="" style="aspect-ratio:3/4;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Campaign', 'featherlite' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-caption-overlay"} -->
<figure class="wp-block-image size-full is-style-caption-overlay"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-3.svg' ) ); ?>" alt="" style="aspect-ratio:3/4;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Product launch', 'featherlite' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
