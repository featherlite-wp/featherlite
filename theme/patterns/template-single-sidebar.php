<?php
/**
 * Title: Single post with sidebar
 * Slug: featherlite/template-single-sidebar
 * Inserter: no
 * Description: Main content of the single post with sidebar template.
 *
 * @package Featherlite
 */

?>
<!-- wp:group {"tagName":"main","anchor":"content","layout":{"type":"constrained"}} -->
<main id="content" class="wp-block-group">
	<!-- wp:columns {"align":"wide","className":"fl-with-sidebar fl-sidebar-right"} -->
	<div class="wp-block-columns alignwide fl-with-sidebar fl-sidebar-right">
		<!-- wp:column {"className":"fl-main-column"} -->
		<div class="wp-block-column fl-main-column">
			<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"},"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--40)">
				<!-- wp:breadcrumbs {"fontSize":"small"} /-->
				<!-- wp:post-title {"level":1} /-->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"textColor":"contrast-2","fontSize":"small","layout":{"type":"flex"}} -->
				<div class="wp-block-group has-contrast-2-color has-text-color has-small-font-size">
					<!-- wp:post-date /-->
					<!-- wp:post-terms {"term":"category","prefix":"· "} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:post-featured-image /-->

			<!-- wp:post-content {"layout":{"type":"default"}} /-->

			<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
			<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">
				<!-- wp:post-terms {"term":"post_tag","prefix":"<?php echo esc_attr__( 'Tags:', 'featherlite' ); ?> ","fontSize":"small"} /-->
				<!-- wp:featherlite/social-share {"size":34} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:post-author {"avatarSize":72,"showBio":true,"byline":"<?php echo esc_attr__( 'Written by', 'featherlite' ); ?>","className":"is-style-box","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /-->

			<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}}}} -->
			<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--40)"/>
			<!-- /wp:separator -->

			<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr__( 'Previous', 'featherlite' ); ?>","showTitle":true,"linkLabel":true,"arrow":"arrow"} /-->
				<!-- wp:post-navigation-link {"label":"<?php echo esc_attr__( 'Next', 'featherlite' ); ?>","showTitle":true,"linkLabel":true,"arrow":"arrow"} /-->
			</div>
			<!-- /wp:group -->


			<!-- wp:comments {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
			<div class="wp-block-comments" style="margin-top:var(--wp--preset--spacing--60)">
				<!-- wp:comments-title /-->
				<!-- wp:comment-template -->
					<!-- wp:comment-author-name /-->
					<!-- wp:comment-date {"fontSize":"small"} /-->
					<!-- wp:comment-content /-->
					<!-- wp:comment-reply-link {"fontSize":"small"} /-->
				<!-- /wp:comment-template -->
				<!-- wp:comments-pagination /-->
				<!-- wp:post-comments-form /-->
			</div>
			<!-- /wp:comments -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"fl-sidebar","flColumn":{"sticky":true,"stickyOffset":24}} -->
		<div class="wp-block-column fl-sidebar">
			<!-- wp:template-part {"slug":"sidebar","tagName":"aside","className":"fl-sidebar-area"} /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:heading {"align":"wide","fontSize":"x-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
	<h2 class="wp-block-heading alignwide has-x-large-font-size" style="margin-top:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Related posts', 'featherlite' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":3,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","flQuery":{"related":true,"card":"card","hover":"zoom","colsTablet":2,"colsMobile":1}} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2"} /-->
			<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->
			<!-- wp:post-date {"fontSize":"small","textColor":"contrast-2"} /-->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</main>
<!-- /wp:group -->
