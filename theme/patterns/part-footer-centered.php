<?php
/**
 * Title: Footer: centred
 * Slug: featherlite/part-footer-centered
 * Inserter: no
 * Description: Content of the "Footer: centred" template part.
 * Block Types: core/template-part/footer
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"tagName":"footer","className":"site-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"base-2","layout":{"type":"constrained","contentSize":"1240px"}} -->
<footer class="wp-block-group site-footer has-base-2-background-color has-background" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:site-title {"level":0,"textAlign":"center","fontSize":"large"} /-->
	<!-- wp:list {"className":"is-style-plain fl-inline-list","fontSize":"small"} -->
	<ul class="wp-block-list is-style-plain fl-inline-list has-small-font-size"><!-- wp:list-item --><li><a href="#"><?php esc_html_e( 'About', 'featherlite' ); ?></a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#"><?php esc_html_e( 'Work', 'featherlite' ); ?></a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#"><?php esc_html_e( 'Blog', 'featherlite' ); ?></a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#"><?php esc_html_e( 'Contact', 'featherlite' ); ?></a></li><!-- /wp:list-item --></ul>
	<!-- /wp:list -->
	<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-logos-only","layout":{"type":"flex","justifyContent":"center"}} -->
	<ul class="wp-block-social-links has-small-icon-size is-style-logos-only"><!-- wp:social-link {"url":"#","service":"instagram"} /--><!-- wp:social-link {"url":"#","service":"linkedin"} /--><!-- wp:social-link {"url":"#","service":"x"} /--></ul>
	<!-- /wp:social-links -->
	<!-- wp:paragraph {"align":"center","fontSize":"small","textColor":"contrast-2"} -->
	<p class="has-text-align-center has-contrast-2-color has-text-color has-small-font-size">© [year] <?php esc_html_e( 'All rights reserved.', 'featherlite' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:featherlite/back-to-top /-->
</footer>
<!-- /wp:group -->
