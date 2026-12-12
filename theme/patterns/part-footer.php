<?php
/**
 * Title: Footer
 * Slug: featherlite/part-footer
 * Inserter: no
 * Description: Content of the "Footer" template part.
 * Block Types: core/template-part/footer
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"tagName":"footer","className":"site-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|60"}}},"backgroundColor":"base-2","layout":{"type":"constrained","contentSize":"1240px"}} -->
<footer class="wp-block-group site-footer has-base-2-background-color has-background" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:site-title {"level":0} /-->
		<!-- wp:paragraph {"fontSize":"small","textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color has-small-font-size"><?php esc_html_e( 'Built with Featherlite', 'featherlite' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:featherlite/back-to-top /-->
</footer>
<!-- /wp:group -->
