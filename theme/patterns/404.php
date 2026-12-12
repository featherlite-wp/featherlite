<?php
/**
 * Title: Page not found
 * Slug: featherlite/404
 * Categories: featherlite
 * Keywords: 404, not found, error
 * Description: A large 404 message with a search field and a link home.
 * Viewport Width: 1400
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"600px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"align":"center","textColor":"primary","style":{"typography":{"fontSize":"clamp(5rem, 16vw, 10rem)","fontWeight":"800","lineHeight":"1","letterSpacing":"-0.04em"}}} -->
<p class="has-text-align-center has-primary-color has-text-color" style="font-size:clamp(5rem, 16vw, 10rem);font-weight:800;letter-spacing:-0.04em;line-height:1">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"x-large"} -->
<h1 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'Page not found', 'featherlite' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'The page you are looking for does not exist or has moved. Try a search, or start again from the home page.', 'featherlite' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'featherlite' ); ?>","showLabel":false,"buttonText":"<?php esc_attr_e( 'Search', 'featherlite' ); ?>"} /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'featherlite' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
