<?php
/**
 * Content types: Portfolio and Testimonial.
 *
 * Portfolio: public, with Category and Field taxonomies, project details
 * (client, date, link) and slugs that can be changed under Settings >
 * Permalinks. Testimonial: not public (shown through blocks), with
 * categories, role, company and a star rating. The person's photo is the
 * featured image, their name the title and the quote the content.
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Permalink bases, filterable and editable under Settings > Permalinks.
 *
 * @return array{portfolio:string,category:string,field:string}
 */
function featherlite_blocks_portfolio_bases() {
	$saved = (array) get_option( 'featherlite_portfolio_permalinks', array() );
	$bases = array(
		'portfolio' => ! empty( $saved['portfolio'] ) ? $saved['portfolio'] : 'portfolio',
		'category'  => ! empty( $saved['category'] ) ? $saved['category'] : 'portfolio-category',
		'field'     => ! empty( $saved['field'] ) ? $saved['field'] : 'portfolio-field',
	);
	return apply_filters( 'featherlite_portfolio_bases', $bases );
}

/**
 * Register the post types, taxonomies and meta.
 */
function featherlite_blocks_register_content_types() {
	$bases = featherlite_blocks_portfolio_bases();

	register_post_type(
		'fl_portfolio',
		array(
			'labels'        => array(
				'name'                  => __( 'Portfolio', 'featherlite-blocks' ),
				'singular_name'         => __( 'Project', 'featherlite-blocks' ),
				'menu_name'             => __( 'Portfolio', 'featherlite-blocks' ),
				'all_items'             => __( 'All projects', 'featherlite-blocks' ),
				'add_new'               => __( 'Add project', 'featherlite-blocks' ),
				'add_new_item'          => __( 'Add project', 'featherlite-blocks' ),
				'edit_item'             => __( 'Edit project', 'featherlite-blocks' ),
				'new_item'              => __( 'New project', 'featherlite-blocks' ),
				'view_item'             => __( 'View project', 'featherlite-blocks' ),
				'view_items'            => __( 'View projects', 'featherlite-blocks' ),
				'search_items'          => __( 'Search projects', 'featherlite-blocks' ),
				'not_found'             => __( 'No projects found.', 'featherlite-blocks' ),
				'not_found_in_trash'    => __( 'No projects found in the bin.', 'featherlite-blocks' ),
				'archives'              => __( 'Portfolio', 'featherlite-blocks' ),
				'featured_image'        => __( 'Project image', 'featherlite-blocks' ),
				'set_featured_image'    => __( 'Set project image', 'featherlite-blocks' ),
				'remove_featured_image' => __( 'Remove project image', 'featherlite-blocks' ),
				'use_featured_image'    => __( 'Use as project image', 'featherlite-blocks' ),
				'item_published'        => __( 'Project published.', 'featherlite-blocks' ),
				'item_updated'          => __( 'Project updated.', 'featherlite-blocks' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 21,
			'has_archive'   => $bases['portfolio'],
			'rewrite'       => array(
				'slug'       => $bases['portfolio'],
				'with_front' => false,
			),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes', 'author' ),
		)
	);

	register_taxonomy(
		'fl_portfolio_category',
		'fl_portfolio',
		array(
			'labels'            => array(
				'name'          => __( 'Project categories', 'featherlite-blocks' ),
				'singular_name' => __( 'Project category', 'featherlite-blocks' ),
				'menu_name'     => __( 'Categories', 'featherlite-blocks' ),
				'all_items'     => __( 'All categories', 'featherlite-blocks' ),
				'edit_item'     => __( 'Edit category', 'featherlite-blocks' ),
				'add_new_item'  => __( 'Add category', 'featherlite-blocks' ),
				'search_items'  => __( 'Search categories', 'featherlite-blocks' ),
				'not_found'     => __( 'No categories found.', 'featherlite-blocks' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => $bases['category'],
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'fl_portfolio_field',
		'fl_portfolio',
		array(
			'labels'            => array(
				'name'                       => __( 'Project fields', 'featherlite-blocks' ),
				'singular_name'              => __( 'Project field', 'featherlite-blocks' ),
				'menu_name'                  => __( 'Fields', 'featherlite-blocks' ),
				'all_items'                  => __( 'All fields', 'featherlite-blocks' ),
				'edit_item'                  => __( 'Edit field', 'featherlite-blocks' ),
				'add_new_item'               => __( 'Add field', 'featherlite-blocks' ),
				'search_items'               => __( 'Search fields', 'featherlite-blocks' ),
				'separate_items_with_commas' => __( 'Separate fields with commas, for example Branding, Web design.', 'featherlite-blocks' ),
				'not_found'                  => __( 'No fields found.', 'featherlite-blocks' ),
			),
			'hierarchical'      => false,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => $bases['field'],
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'fl_testimonial',
		array(
			'labels'              => array(
				'name'                  => __( 'Testimonials', 'featherlite-blocks' ),
				'singular_name'         => __( 'Testimonial', 'featherlite-blocks' ),
				'all_items'             => __( 'All testimonials', 'featherlite-blocks' ),
				'add_new'               => __( 'Add testimonial', 'featherlite-blocks' ),
				'add_new_item'          => __( 'Add testimonial', 'featherlite-blocks' ),
				'edit_item'             => __( 'Edit testimonial', 'featherlite-blocks' ),
				'new_item'              => __( 'New testimonial', 'featherlite-blocks' ),
				'search_items'          => __( 'Search testimonials', 'featherlite-blocks' ),
				'not_found'             => __( 'No testimonials found.', 'featherlite-blocks' ),
				'not_found_in_trash'    => __( 'No testimonials found in the bin.', 'featherlite-blocks' ),
				'featured_image'        => __( 'Photo', 'featherlite-blocks' ),
				'set_featured_image'    => __( 'Set photo', 'featherlite-blocks' ),
				'remove_featured_image' => __( 'Remove photo', 'featherlite-blocks' ),
				'use_featured_image'    => __( 'Use as photo', 'featherlite-blocks' ),
				'item_published'        => __( 'Testimonial published.', 'featherlite-blocks' ),
				'item_updated'          => __( 'Testimonial updated.', 'featherlite-blocks' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-format-quote',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ),
			// The quote is plain text; one paragraph block to start with.
			'template'            => array( array( 'core/paragraph', array( 'placeholder' => __( 'What they said…', 'featherlite-blocks' ) ) ) ),
		)
	);

	register_taxonomy(
		'fl_testimonial_category',
		'fl_testimonial',
		array(
			'labels'            => array(
				'name'          => __( 'Testimonial categories', 'featherlite-blocks' ),
				'singular_name' => __( 'Testimonial category', 'featherlite-blocks' ),
				'menu_name'     => __( 'Categories', 'featherlite-blocks' ),
				'all_items'     => __( 'All categories', 'featherlite-blocks' ),
				'edit_item'     => __( 'Edit category', 'featherlite-blocks' ),
				'add_new_item'  => __( 'Add category', 'featherlite-blocks' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => false,
		)
	);

	$meta = array(
		'fl_portfolio'   => array(
			'fl_client'       => 'string',
			'fl_project_date' => 'string',
			'fl_project_url'  => 'string',
		),
		'fl_testimonial' => array(
			'fl_role'    => 'string',
			'fl_company' => 'string',
			'fl_rating'  => 'integer',
		),
	);
	foreach ( $meta as $post_type => $fields ) {
		foreach ( $fields as $key => $type ) {
			register_post_meta(
				$post_type,
				$key,
				array(
					'type'              => $type,
					'single'            => true,
					'show_in_rest'      => true,
					'default'           => 'integer' === $type ? 0 : '',
					'sanitize_callback' => 'fl_rating' === $key
						? static function ( $v ) {
							return max( 0, min( 5, (int) $v ) );
						}
						: ( 'fl_project_url' === $key ? 'esc_url_raw' : 'sanitize_text_field' ),
					'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}

	// Flush rewrite rules once after the slugs change or the plugin updates.
	$version = FEATHERLITE_BLOCKS_VERSION . '|' . implode( '|', $bases );
	if ( get_option( 'featherlite_blocks_rewrite' ) !== $version ) {
		add_action(
			'wp_loaded',
			static function () use ( $version ) {
				flush_rewrite_rules( false );
				update_option( 'featherlite_blocks_rewrite', $version );
			}
		);
	}
}
add_action( 'init', 'featherlite_blocks_register_content_types', 0 );

/**
 * Testimonial list columns: show the photo and rating.
 *
 * @param array $columns Columns.
 * @return array
 */
function featherlite_blocks_testimonial_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['fl_photo'] = '<span class="screen-reader-text">' . esc_html__( 'Photo', 'featherlite-blocks' ) . '</span>';
			$label           = __( 'Name', 'featherlite-blocks' );
		}
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['fl_rating'] = __( 'Rating', 'featherlite-blocks' );
		}
	}
	return $new;
}
add_filter( 'manage_fl_testimonial_posts_columns', 'featherlite_blocks_testimonial_columns' );

/**
 * Output the testimonial list columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function featherlite_blocks_testimonial_column( $column, $post_id ) {
	if ( 'fl_photo' === $column ) {
		echo get_the_post_thumbnail( $post_id, array( 40, 40 ), array( 'style' => 'width:40px;height:40px;border-radius:50%;object-fit:cover' ) );
	} elseif ( 'fl_rating' === $column ) {
		$rating = (int) get_post_meta( $post_id, 'fl_rating', true );
		echo $rating ? esc_html( str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating ) ) : '—';
	}
}
add_action( 'manage_fl_testimonial_posts_custom_column', 'featherlite_blocks_testimonial_column', 10, 2 );

/**
 * "Name" placeholder for the testimonial title field.
 *
 * @param string  $text Placeholder.
 * @param WP_Post $post Post.
 * @return string
 */
function featherlite_blocks_testimonial_title_placeholder( $text, $post ) {
	return 'fl_testimonial' === $post->post_type ? __( 'Name of the person', 'featherlite-blocks' ) : $text;
}
add_filter( 'enter_title_here', 'featherlite_blocks_testimonial_title_placeholder', 10, 2 );

/**
 * Portfolio slug fields under Settings > Permalinks.
 */
function featherlite_blocks_permalink_settings() {
	add_settings_section(
		'featherlite-portfolio',
		__( 'Portfolio', 'featherlite-blocks' ),
		static function () {
			echo '<p>' . esc_html__( 'Change the web addresses of portfolio projects and their category and field pages. Leave empty for the default.', 'featherlite-blocks' ) . '</p>';
			wp_nonce_field( 'featherlite-permalinks', 'featherlite_permalinks_nonce' );
		},
		'permalink'
	);
	$fields = array(
		'portfolio' => __( 'Portfolio base', 'featherlite-blocks' ),
		'category'  => __( 'Project category base', 'featherlite-blocks' ),
		'field'     => __( 'Project field base', 'featherlite-blocks' ),
	);
	$bases  = featherlite_blocks_portfolio_bases();
	foreach ( $fields as $key => $label ) {
		add_settings_field(
			'featherlite_portfolio_' . $key,
			$label,
			static function () use ( $key, $bases ) {
				printf(
					'<input name="featherlite_portfolio_permalinks[%1$s]" id="featherlite_portfolio_%1$s" type="text" class="regular-text code" value="%2$s" placeholder="%2$s">',
					esc_attr( $key ),
					esc_attr( $bases[ $key ] )
				);
			},
			'permalink',
			'featherlite-portfolio',
			array( 'label_for' => 'featherlite_portfolio_' . $key )
		);
	}

	// Settings API does not save fields on the Permalinks screen; do it here.
	if ( isset( $_POST['featherlite_portfolio_permalinks'], $_POST['featherlite_permalinks_nonce'] )
		&& wp_verify_nonce( sanitize_key( $_POST['featherlite_permalinks_nonce'] ), 'featherlite-permalinks' )
		&& current_user_can( 'manage_options' ) ) {
		$input = (array) wp_unslash( $_POST['featherlite_portfolio_permalinks'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized below.
		$clean = array();
		foreach ( array_keys( $fields ) as $key ) {
			$clean[ $key ] = sanitize_title( $input[ $key ] ?? '' );
		}
		update_option( 'featherlite_portfolio_permalinks', $clean );
	}
}
add_action( 'load-options-permalink.php', 'featherlite_blocks_permalink_settings' );

/**
 * Flush rewrite rules on activation so the portfolio addresses work at once.
 */
function featherlite_blocks_activate() {
	featherlite_blocks_register_content_types();
	flush_rewrite_rules( false );
}
