<?php
/**
 * Assam Explorer theme functions and definitions.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ASSAM_EXPLORER_VERSION', '11.0.1' );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function assam_explorer_setup() {
	load_theme_textdomain( 'assam-explorer', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary'             => esc_html__( 'Primary Menu', 'assam-explorer' ),
			'footer_quick_links'  => esc_html__( 'Footer Quick Links', 'assam-explorer' ),
			'footer_destinations' => esc_html__( 'Footer Top Destinations', 'assam-explorer' ),
		)
	);
}
add_action( 'after_setup_theme', 'assam_explorer_setup' );

/**
 * Enqueue Google Fonts, theme stylesheets, and scripts.
 */
function assam_explorer_scripts() {
	wp_enqueue_style(
		'assam-explorer-fonts',
		'https://fonts.googleapis.com/css2?family=Arimo:wght@400;600;700&family=Roboto+Condensed:wght@400;700&family=Roboto+Slab:wght@400;600;700&family=Roboto:wght@400;500;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'assam-explorer-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
		array(),
		'6.5.2'
	);

	wp_enqueue_style(
		'assam-explorer-style',
		get_stylesheet_uri(),
		array( 'assam-explorer-fonts' ),
		ASSAM_EXPLORER_VERSION
	);

	wp_enqueue_style(
		'assam-explorer-header-footer',
		get_template_directory_uri() . '/assets/css/header-footer.css',
		array( 'assam-explorer-style' ),
		ASSAM_EXPLORER_VERSION
	);

	wp_enqueue_style(
		'assam-explorer-homepage',
		get_template_directory_uri() . '/assets/css/homepage.css',
		array( 'assam-explorer-style' ),
		ASSAM_EXPLORER_VERSION
	);

	if ( is_page( 'about-us' ) || is_page_template( 'page-about-us.php' ) ) {
		wp_enqueue_style(
			'assam-explorer-about-us',
			get_template_directory_uri() . '/assets/css/about-us.css',
			array( 'assam-explorer-style' ),
			ASSAM_EXPLORER_VERSION
		);
	}

	if ( is_page( array( 'contact', 'contact-us' ) ) || is_page_template( 'page-contact.php' ) ) {
		wp_enqueue_style(
			'assam-explorer-contact',
			get_template_directory_uri() . '/assets/css/contact.css',
			array( 'assam-explorer-style' ),
			ASSAM_EXPLORER_VERSION
		);
	}

	if ( is_page_template( 'page-destinations.php' ) || is_page_template( 'page-top-attractions.php' ) || is_tax( array( 'destination_category', 'attraction_category' ) ) || is_page( 'destinations' ) || is_page( 'all-destinations' ) || is_page( 'all-top-attraction' ) || is_page( 'top-attractions' ) ) {
		wp_enqueue_style(
			'assam-explorer-destinations',
			get_template_directory_uri() . '/assets/css/destinations.css',
			array( 'assam-explorer-style' ),
			ASSAM_EXPLORER_VERSION
		);
	}

	if ( is_page_template( 'page-destination-single.php' ) || is_singular( 'destination' ) ) {
		wp_enqueue_style(
			'assam-explorer-single-destination',
			get_template_directory_uri() . '/assets/css/single-destination.css',
			array( 'assam-explorer-style' ),
			ASSAM_EXPLORER_VERSION
		);
	}

	if ( is_singular( 'top_attraction' ) ) {
		wp_enqueue_style(
			'assam-explorer-single-attraction',
			get_template_directory_uri() . '/assets/css/single-attraction.css',
			array( 'assam-explorer-style', 'assam-explorer-homepage' ),
			ASSAM_EXPLORER_VERSION
		);
	}

	wp_enqueue_script(
		'assam-explorer-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		ASSAM_EXPLORER_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'assam_explorer_scripts' );

/**
 * Resolve the Single Destination page URL for a given destination slug.
 *
 * @param string $slug Destination key (e.g. 'kamrup-metropolitan', 'jorhat').
 * @return string
 */
function assam_explorer_get_single_destination_url( $slug ) {
	static $base_url = null;

	if ( null === $base_url ) {
		$pages = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => 'page-destination-single.php',
				'number'     => 1,
			)
		);

		$base_url = ! empty( $pages ) ? get_permalink( $pages[0]->ID ) : home_url( '/destination-guide/' );
	}

	return add_query_arg( 'dest', sanitize_key( $slug ), $base_url );
}

/**
 * Register Custom Post Type: Destination & Taxonomy: Destination Category.
 */
function assam_explorer_register_destination_cpt() {
	$labels = array(
		'name'                  => _x( 'Destinations', 'Post Type General Name', 'assam-explorer' ),
		'singular_name'         => _x( 'Destination', 'Post Type Singular Name', 'assam-explorer' ),
		'menu_name'             => __( 'Destinations', 'assam-explorer' ),
		'name_admin_bar'        => __( 'Destination', 'assam-explorer' ),
		'add_new'               => __( 'Add New', 'assam-explorer' ),
		'add_new_item'          => __( 'Add New Destination', 'assam-explorer' ),
		'new_item'              => __( 'New Destination', 'assam-explorer' ),
		'edit_item'             => __( 'Edit Destination', 'assam-explorer' ),
		'view_item'             => __( 'View Destination', 'assam-explorer' ),
		'all_items'             => __( 'All Destinations', 'assam-explorer' ),
		'search_items'          => __( 'Search Destinations', 'assam-explorer' ),
		'not_found'             => __( 'No destinations found.', 'assam-explorer' ),
		'not_found_in_trash'    => __( 'No destinations found in Trash.', 'assam-explorer' ),
		'featured_image'        => __( 'Destination Cover Image', 'assam-explorer' ),
		'set_featured_image'    => __( 'Set destination cover image', 'assam-explorer' ),
		'remove_featured_image' => __( 'Remove destination cover image', 'assam-explorer' ),
	);

	$args = array(
		'label'               => __( 'Destination', 'assam-explorer' ),
		'description'         => __( 'Assam and Northeast India travel destinations.', 'assam-explorer' ),
		'labels'              => $labels,
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 20,
		'menu_icon'           => 'dashicons-location-alt',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => true,
		'can_export'          => true,
		'has_archive'         => 'destinations',
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'show_in_rest'        => true,
		'rewrite'             => array(
			'slug'       => 'destinations',
			'with_front' => false,
		),
	);

	register_post_type( 'destination', $args );

	register_taxonomy(
		'destination_category',
		array( 'destination' ),
		array(
			'labels'            => array(
				'name'          => _x( 'Destination Categories', 'taxonomy general name', 'assam-explorer' ),
				'singular_name' => _x( 'Destination Category', 'taxonomy singular name', 'assam-explorer' ),
				'all_items'     => __( 'All Categories', 'assam-explorer' ),
				'edit_item'     => __( 'Edit Category', 'assam-explorer' ),
				'add_new_item'  => __( 'Add New Category', 'assam-explorer' ),
				'menu_name'     => __( 'Categories', 'assam-explorer' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'destination-category' ),
		)
	);

	if ( get_option( 'ae_cpt_rewrite_version' ) !== '10.7.0' ) {
		flush_rewrite_rules();
		update_option( 'ae_cpt_rewrite_version', '10.7.0' );
	}
}
add_action( 'init', 'assam_explorer_register_destination_cpt' );

/**
 * Register Custom Post Type: Top Attraction & Taxonomy: Attraction Category.
 */
function assam_explorer_register_top_attraction_cpt() {
	$labels = array(
		'name'                  => _x( 'Top Attractions', 'Post Type General Name', 'assam-explorer' ),
		'singular_name'         => _x( 'Top Attraction', 'Post Type Singular Name', 'assam-explorer' ),
		'menu_name'             => __( 'Top Attractions', 'assam-explorer' ),
		'name_admin_bar'        => __( 'Top Attraction', 'assam-explorer' ),
		'add_new'               => __( 'Add New', 'assam-explorer' ),
		'add_new_item'          => __( 'Add New Top Attraction', 'assam-explorer' ),
		'new_item'              => __( 'New Top Attraction', 'assam-explorer' ),
		'edit_item'             => __( 'Edit Top Attraction', 'assam-explorer' ),
		'view_item'             => __( 'View Top Attraction', 'assam-explorer' ),
		'all_items'             => __( 'All Top Attractions', 'assam-explorer' ),
		'search_items'          => __( 'Search Top Attractions', 'assam-explorer' ),
		'not_found'             => __( 'No top attractions found.', 'assam-explorer' ),
		'not_found_in_trash'    => __( 'No top attractions found in Trash.', 'assam-explorer' ),
		'featured_image'        => __( 'Attraction Cover Image', 'assam-explorer' ),
		'set_featured_image'    => __( 'Set attraction cover image', 'assam-explorer' ),
		'remove_featured_image' => __( 'Remove attraction cover image', 'assam-explorer' ),
	);

	register_post_type(
		'top_attraction',
		array(
			'label'               => __( 'Top Attraction', 'assam-explorer' ),
			'description'         => __( 'Assam and Northeast India top attractions and landmarks.', 'assam-explorer' ),
			'labels'              => $labels,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-star-filled',
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => true,
			'can_export'          => true,
			'has_archive'         => 'top-attractions',
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'show_in_rest'        => true,
			'rewrite'             => array(
				'slug'       => 'top-attractions',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'attraction_category',
		array( 'top_attraction' ),
		array(
			'labels'            => array(
				'name'          => _x( 'Attraction Categories', 'taxonomy general name', 'assam-explorer' ),
				'singular_name' => _x( 'Attraction Category', 'taxonomy singular name', 'assam-explorer' ),
				'all_items'     => __( 'All Categories', 'assam-explorer' ),
				'edit_item'     => __( 'Edit Category', 'assam-explorer' ),
				'add_new_item'  => __( 'Add New Category', 'assam-explorer' ),
				'menu_name'     => __( 'Categories', 'assam-explorer' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'attraction-category' ),
		)
	);
}
add_action( 'init', 'assam_explorer_register_top_attraction_cpt', 5 );

/**
 * Flush rewrite rules on theme activation so Destination CPT permalinks work immediately.
 */
function assam_explorer_rewrite_flush() {
	assam_explorer_register_destination_cpt();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'assam_explorer_rewrite_flush' );

/**
 * Add Destination Details meta box on the Destination CPT edit screen.
 */
function assam_explorer_add_destination_meta_box() {
	$shared_post_types = array( 'destination', 'top_attraction' );

	add_meta_box(
		'ae_attraction_visitor_info',
		__( 'Attraction Visitor Info', 'assam-explorer' ),
		'assam_explorer_render_attraction_info_meta_box',
		'top_attraction',
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_highlights',
		__( 'Key Highlights (Repeater)', 'assam-explorer' ),
		'assam_explorer_render_highlights_meta_box',
		$shared_post_types,
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_gallery',
		__( 'Photo Gallery (Multiple Images)', 'assam-explorer' ),
		'assam_explorer_render_gallery_meta_box',
		$shared_post_types,
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_related_attractions',
		__( 'Related Top Attractions (Must-See Landmarks)', 'assam-explorer' ),
		'assam_explorer_render_related_attractions_meta_box',
		'destination',
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_itinerary',
		__( 'Curated Itinerary — Day-by-Day (Repeater)', 'assam-explorer' ),
		'assam_explorer_render_itinerary_meta_box',
		'destination',
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_seasons',
		__( 'Weather & Seasons Guide (Repeater)', 'assam-explorer' ),
		'assam_explorer_render_seasons_meta_box',
		'destination',
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_connectivity',
		__( 'Connectivity — How to Reach (By Air / Train / Road)', 'assam-explorer' ),
		'assam_explorer_render_connectivity_meta_box',
		$shared_post_types,
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_faqs',
		__( 'Travel Help — Frequently Asked Questions (Repeater)', 'assam-explorer' ),
		'assam_explorer_render_faqs_meta_box',
		$shared_post_types,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'assam_explorer_add_destination_meta_box' );

/**
 * Enqueue WP Media Uploader on Destination CPT admin edit screen.
 *
 * @param string $hook Current admin page hook.
 */
function assam_explorer_admin_enqueue_media( $hook ) {
	if ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && in_array( get_post_type(), array( 'destination', 'top_attraction' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_editor();
	}
}
add_action( 'admin_enqueue_scripts', 'assam_explorer_admin_enqueue_media' );

/**
 * Professional styling for Destination & Top Attraction CPT meta boxes in WP Admin.
 */
function assam_explorer_admin_destination_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->post_type, array( 'destination', 'top_attraction' ), true ) ) {
		return;
	}
	?>
	<style>
		#ae_attraction_visitor_info.postbox,
		#ae_destination_related_attractions.postbox,
		#ae_destination_highlights.postbox,
		#ae_destination_gallery.postbox,
		#ae_destination_itinerary.postbox,
		#ae_destination_seasons.postbox,
		#ae_destination_connectivity.postbox,
		#ae_destination_faqs.postbox {
			border: none !important;
			border-radius: 0 !important;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.07);
			overflow: hidden;
			margin-bottom: 24px;
			background: #ffffff;
		}
		#ae_attraction_visitor_info .postbox-header,
		#ae_destination_related_attractions .postbox-header,
		#ae_destination_highlights .postbox-header,
		#ae_destination_gallery .postbox-header,
		#ae_destination_itinerary .postbox-header,
		#ae_destination_seasons .postbox-header,
		#ae_destination_connectivity .postbox-header,
		#ae_destination_faqs .postbox-header {
			background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
			border-bottom: none;
			padding: 6px 12px;
		}
		#ae_attraction_visitor_info .hndle,
		#ae_destination_related_attractions .hndle,
		#ae_destination_highlights .hndle,
		#ae_destination_gallery .hndle,
		#ae_destination_itinerary .hndle,
		#ae_destination_seasons .hndle,
		#ae_destination_connectivity .hndle,
		#ae_destination_faqs .hndle {
			font-size: 14px;
			font-weight: 700;
			color: #ffffff;
			letter-spacing: 0.01em;
		}
		#ae_attraction_visitor_info .handle-actions button,
		#ae_destination_related_attractions .handle-actions button,
		#ae_destination_highlights .handle-actions button,
		#ae_destination_gallery .handle-actions button,
		#ae_destination_itinerary .handle-actions button,
		#ae_destination_seasons .handle-actions button,
		#ae_destination_connectivity .handle-actions button,
		#ae_destination_faqs .handle-actions button {
			color: rgba(255, 255, 255, 0.75);
		}
		#ae_attraction_visitor_info .inside,
		#ae_destination_related_attractions .inside,
		#ae_destination_highlights .inside,
		#ae_destination_gallery .inside,
		#ae_destination_itinerary .inside,
		#ae_destination_seasons .inside,
		#ae_destination_connectivity .inside,
		#ae_destination_faqs .inside {
			padding: 22px 24px 24px;
		}
		.ae-repeater-row,
		.ae-it-row,
		.ae-season-row,
		.ae-faq-row {
			border: none !important;
			border-radius: 0 !important;
			padding: 16px !important;
			background: #f1f5f9 !important;
			margin-bottom: 14px !important;
		}
		.ae-repeater-row input[type="text"],
		.ae-it-row input[type="text"],
		.ae-it-row textarea,
		.ae-season-row input[type="text"],
		.ae-season-row textarea,
		.ae-faq-row input[type="text"],
		.ae-faq-row textarea,
		#ae_destination_connectivity input[type="text"],
		#ae_destination_connectivity textarea {
			border: none !important;
			border-radius: 0 !important;
			padding: 10px 14px;
			font-size: 13.5px;
			background: #ffffff;
			color: #1e293b;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
			transition: box-shadow 0.2s ease;
		}
		.ae-repeater-row input:focus,
		.ae-it-row input:focus,
		.ae-it-row textarea:focus,
		.ae-season-row input:focus,
		.ae-season-row textarea:focus,
		.ae-faq-row input:focus,
		#ae_destination_connectivity textarea:focus {
			box-shadow: 0 0 0 2px #046bd2, 0 4px 12px rgba(4, 107, 210, 0.14);
			outline: none;
		}
		.ae-repeater-row textarea,
		.ae-it-row textarea,
		.ae-season-row textarea,
		#ae_destination_connectivity textarea {
			min-height: 100px;
			resize: vertical;
		}
		.ae-remove-row,
		.ae-remove-it,
		.ae-remove-sn,
		.ae-remove-faq {
			border: none !important;
			border-radius: 0 !important;
			color: #64748b !important;
			background: #ffffff !important;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
			font-weight: 700 !important;
			min-width: 36px;
			height: 36px;
		}
		.ae-remove-row:hover,
		.ae-remove-it:hover,
		.ae-remove-sn:hover,
		.ae-remove-faq:hover {
			background: #fee2e2 !important;
			color: #dc2626 !important;
		}
		#ae-add-highlight,
		#ae-add-itinerary,
		#ae-add-season,
		#ae-add-faq,
		#ae-upload-gallery {
			background: #f59e0b !important;
			border: none !important;
			color: #111111 !important;
			border-radius: 0 !important;
			padding: 7px 18px !important;
			font-weight: 700 !important;
			box-shadow: 0 6px 16px rgba(245, 158, 11, 0.24);
		}
		#ae-add-highlight:hover,
		#ae-add-itinerary:hover,
		#ae-add-season:hover,
		#ae-add-faq:hover,
		#ae-upload-gallery:hover {
			background: #d97706 !important;
			color: #111111 !important;
		}
		.ae-gal-thumb {
			border: none !important;
			border-radius: 0 !important;
			box-shadow: 0 6px 16px rgba(15, 23, 42, 0.1);
		}
	</style>
	<?php
}
add_action( 'admin_head', 'assam_explorer_admin_destination_styles' );

/**
 * Render Related Top Attractions meta box (Destination CPT only).
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_related_attractions_meta_box( $post ) {
	$selected_ids = get_post_meta( $post->ID, '_ae_related_attraction_ids', true );
	$selected_ids = is_array( $selected_ids ) ? array_map( 'absint', $selected_ids ) : array();

	$attractions = get_posts( array(
		'post_type'      => 'top_attraction',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	) );
	?>
	<input type="hidden" name="ae_related_attractions_present" value="1">
	<p class="description" style="margin-top:0;margin-bottom:12px;">
		<?php esc_html_e( 'Select Top Attractions to display in the "Must-See Landmarks" section on this destination page. Leave unchecked to automatically show published Top Attractions.', 'assam-explorer' ); ?>
	</p>
	<?php if ( empty( $attractions ) ) : ?>
		<p style="color:#64748b;"><?php esc_html_e( 'No published Top Attractions found yet. Add posts under Top Attractions first.', 'assam-explorer' ); ?></p>
	<?php else : ?>
		<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:10px;max-height:240px;overflow-y:auto;padding:12px;background:#f8fafc;border:1px solid #e2e8f0;">
			<?php foreach ( $attractions as $attr ) : ?>
				<label style="display:flex;align-items:flex-start;gap:8px;font-weight:500;cursor:pointer;line-height:1.4;">
					<input type="checkbox" name="ae_related_attraction_ids[]" value="<?php echo esc_attr( $attr->ID ); ?>" <?php checked( in_array( (int) $attr->ID, $selected_ids, true ) ); ?> style="margin-top:3px;">
					<span><?php echo esc_html( $attr->post_title ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php
}

/**
 * Render Attraction Visitor Info meta box (Top Attraction CPT only).
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_attraction_info_meta_box( $post ) {
	wp_nonce_field( 'ae_save_destination_meta', 'ae_destination_meta_nonce' );
	$timings       = get_post_meta( $post->ID, '_ae_attr_timings', true );
	$best_time_day = get_post_meta( $post->ID, '_ae_attr_best_time_day', true );
	$location      = get_post_meta( $post->ID, '_ae_attr_location', true );
	?>
	<style>
		.ae-attr-admin-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
		.ae-attr-admin-grid .ae-meta-field label { display: block; font-weight: 600; margin-bottom: 6px; }
		.ae-attr-admin-grid .ae-meta-field input { width: 100%; }
		@media (max-width: 782px) { .ae-attr-admin-grid { grid-template-columns: 1fr; } }
	</style>
	<div class="ae-attr-admin-grid">
		<div class="ae-meta-field">
			<label for="ae_attr_timings"><?php esc_html_e( 'Opening & Closing Hours', 'assam-explorer' ); ?></label>
			<input type="text" id="ae_attr_timings" name="ae_attr_timings" value="<?php echo esc_attr( $timings ); ?>" placeholder="<?php esc_attr_e( 'e.g. 6:00 AM – 6:00 PM (Daily)', 'assam-explorer' ); ?>">
		</div>
		<div class="ae-meta-field">
			<label for="ae_attr_best_time_day"><?php esc_html_e( 'Best Time of Day / Season', 'assam-explorer' ); ?></label>
			<input type="text" id="ae_attr_best_time_day" name="ae_attr_best_time_day" value="<?php echo esc_attr( $best_time_day ); ?>" placeholder="<?php esc_attr_e( 'e.g. Early Morning (Oct – Apr)', 'assam-explorer' ); ?>">
		</div>
		<div class="ae-meta-field" style="grid-column: 1 / -1;">
			<label for="ae_attr_location"><?php esc_html_e( 'Location / District', 'assam-explorer' ); ?></label>
			<input type="text" id="ae_attr_location" name="ae_attr_location" value="<?php echo esc_attr( $location ); ?>" placeholder="<?php esc_attr_e( 'e.g. Nilachal Hill, Guwahati, Kamrup', 'assam-explorer' ); ?>">
		</div>
	</div>
	<?php
}

/**
 * Render Connectivity (How to Reach) meta box.
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_connectivity_meta_box( $post ) {
	wp_nonce_field( 'ae_save_destination_meta', 'ae_destination_meta_nonce' );
	$reach_air   = get_post_meta( $post->ID, '_ae_reach_air', true );
	$reach_train = get_post_meta( $post->ID, '_ae_reach_train', true );
	$reach_road  = get_post_meta( $post->ID, '_ae_reach_road', true );
	?>
	<style>
		.ae-meta-grid { display: grid; grid-template-columns: 1fr; gap: 14px; margin-bottom: 14px; }
		.ae-meta-field label { display: block; font-weight: 600; margin-bottom: 6px; }
		.ae-meta-field input, .ae-meta-field textarea { width: 100%; }
	</style>
	<div class="ae-meta-grid">
		<div class="ae-meta-field">
			<label for="ae_reach_air"><?php esc_html_e( 'By Air — Nearest Airport', 'assam-explorer' ); ?></label>
			<textarea id="ae_reach_air" name="ae_reach_air" rows="4" placeholder="<?php esc_attr_e( 'e.g. Lokpriya Gopinath Bordoloi International Airport (GAU)...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $reach_air ); ?></textarea>
		</div>
		<div class="ae-meta-field">
			<label for="ae_reach_train"><?php esc_html_e( 'By Train — Rail Connectivity', 'assam-explorer' ); ?></label>
			<textarea id="ae_reach_train" name="ae_reach_train" rows="4" placeholder="<?php esc_attr_e( 'e.g. Guwahati Junction (GHY) and Kamakhya Junction (KYQ)...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $reach_train ); ?></textarea>
		</div>
	</div>
	<div class="ae-meta-field">
		<label for="ae_reach_road"><?php esc_html_e( 'By Road — Highways & Cabs', 'assam-explorer' ); ?></label>
		<textarea id="ae_reach_road" name="ae_reach_road" rows="4" placeholder="<?php esc_attr_e( 'e.g. Well-connected via NH-27 and NH-17...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $reach_road ); ?></textarea>
	</div>
	<?php
}

/**
 * Render Key Highlights Repeater meta box.
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_highlights_meta_box( $post ) {
	$items = get_post_meta( $post->ID, '_ae_highlights_list', true );
	if ( ! is_array( $items ) || empty( $items ) ) {
		$items = array( array( 'title' => '', 'desc' => '' ) );
	}
	?>
	<div id="ae-highlights-repeater">
		<?php foreach ( $items as $item ) : ?>
			<div class="ae-repeater-row" style="display:flex;flex-direction:column;gap:10px;margin-bottom:12px;">
				<div style="display:grid;grid-template-columns:1fr auto;gap:10px;align-items:center;">
					<input type="text" name="ae_hl_title[]" value="<?php echo esc_attr( $item['title'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Highlight Title (e.g. Sacred Shakti Peetha)', 'assam-explorer' ); ?>">
					<button type="button" class="button ae-remove-row">&times;</button>
				</div>
				<textarea name="ae_hl_desc[]" rows="3" style="width:100%;" placeholder="<?php esc_attr_e( 'Highlight Description', 'assam-explorer' ); ?>"><?php echo esc_textarea( $item['desc'] ?? '' ); ?></textarea>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" class="button button-secondary" id="ae-add-highlight">+ <?php esc_html_e( 'Add Key Highlight', 'assam-explorer' ); ?></button>
	<script>
	(function(){
		var wrap = document.getElementById('ae-highlights-repeater');
		var addBtn = document.getElementById('ae-add-highlight');
		if (!wrap || !addBtn) return;
		addBtn.addEventListener('click', function(){
			var row = document.createElement('div');
			row.className = 'ae-repeater-row';
			row.style.cssText = 'display:flex;flex-direction:column;gap:10px;margin-bottom:12px;';
			row.innerHTML = '<div style="display:grid;grid-template-columns:1fr auto;gap:10px;align-items:center;"><input type="text" name="ae_hl_title[]" placeholder="Highlight Title"><button type="button" class="button ae-remove-row">&times;</button></div><textarea name="ae_hl_desc[]" rows="3" style="width:100%;" placeholder="Highlight Description"></textarea>';
			wrap.appendChild(row);
		});
		wrap.addEventListener('click', function(e){
			if (e.target.classList.contains('ae-remove-row')) {
				if (wrap.children.length > 1) e.target.closest('.ae-repeater-row').remove();
			}
		});
	})();
	</script>
	<?php
}

/**
 * Render Photo Gallery Multi-Image Uploader meta box.
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_gallery_meta_box( $post ) {
	$ids_str = get_post_meta( $post->ID, '_ae_gallery_ids', true );
	$ids     = array_filter( array_map( 'absint', explode( ',', (string) $ids_str ) ) );
	?>
	<input type="hidden" id="ae_gallery_ids" name="ae_gallery_ids" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
	<div id="ae-gallery-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
		<?php foreach ( $ids as $img_id ) :
			$thumb = wp_get_attachment_image_url( $img_id, 'thumbnail' );
			if ( ! $thumb ) continue;
			?>
			<div class="ae-gal-thumb" data-id="<?php echo esc_attr( $img_id ); ?>" style="position:relative;width:90px;height:90px;border-radius:6px;overflow:hidden;border:1px solid #ddd;">
				<img src="<?php echo esc_url( $thumb ); ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
				<button type="button" class="ae-gal-remove" style="position:absolute;top:2px;right:2px;background:#111;color:#fff;border:0;border-radius:50%;width:20px;height:20px;line-height:18px;cursor:pointer;">&times;</button>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" class="button button-primary" id="ae-upload-gallery">+ <?php esc_html_e( 'Add / Upload Gallery Photos', 'assam-explorer' ); ?></button>
	<script>
	(function($){
		var frame, input = document.getElementById('ae_gallery_ids'), preview = document.getElementById('ae-gallery-preview');
		function syncIds() {
			var ids = [];
			preview.querySelectorAll('.ae-gal-thumb').forEach(function(el){ ids.push(el.getAttribute('data-id')); });
			input.value = ids.join(',');
		}
		document.getElementById('ae-upload-gallery').addEventListener('click', function(e){
			e.preventDefault();
			if (frame) { frame.open(); return; }
			frame = wp.media({ title: 'Select Gallery Photos', button: { text: 'Add to Gallery' }, multiple: true });
			frame.on('select', function(){
				frame.state().get('selection').each(function(att){
					var data = att.toJSON();
					var url = (data.sizes && data.sizes.thumbnail) ? data.sizes.thumbnail.url : data.url;
					var div = document.createElement('div');
					div.className = 'ae-gal-thumb';
					div.setAttribute('data-id', data.id);
					div.style.cssText = 'position:relative;width:90px;height:90px;border-radius:6px;overflow:hidden;border:1px solid #ddd;';
					div.innerHTML = '<img src="'+url+'" style="width:100%;height:100%;object-fit:cover;display:block;"><button type="button" class="ae-gal-remove" style="position:absolute;top:2px;right:2px;background:#111;color:#fff;border:0;border-radius:50%;width:20px;height:20px;line-height:18px;cursor:pointer;">&times;</button>';
					preview.appendChild(div);
				});
				syncIds();
			});
			frame.open();
		});
		preview.addEventListener('click', function(e){
			if (e.target.classList.contains('ae-gal-remove')) {
				e.target.parentNode.remove();
				syncIds();
			}
		});
	})(jQuery);
	</script>
	<?php
}

/**
 * Render Curated Itinerary Day-by-Day Repeater meta box.
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_itinerary_meta_box( $post ) {
	$days = get_post_meta( $post->ID, '_ae_itinerary_list', true );
	if ( ! is_array( $days ) || empty( $days ) ) {
		$days = array( array( 'day' => 'Day 01', 'title' => '', 'desc' => '' ) );
	}
	?>
	<div id="ae-itinerary-repeater">
		<?php foreach ( $days as $idx => $row ) :
			$editor_id = 'ae_it_desc_' . absint( $idx );
			?>
			<div class="ae-it-row" style="border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:10px;background:#f8fafc;">
				<div style="display:grid;grid-template-columns:1fr auto;gap:10px;margin-bottom:8px;">
					<input type="text" name="ae_it_day[]" value="<?php echo esc_attr( $row['day'] ?? 'Day 01' ); ?>" placeholder="Day 01">
					<button type="button" class="button ae-remove-it">&times;</button>
				</div>
				<input type="text" name="ae_it_title[]" value="<?php echo esc_attr( $row['title'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Day Title', 'assam-explorer' ); ?>" style="width:100%;margin-bottom:10px;">
				<?php
				wp_editor(
					$row['desc'] ?? '',
					$editor_id,
					array(
						'textarea_name' => 'ae_it_desc[]',
						'textarea_rows' => 5,
						'media_buttons' => false,
						'quicktags'     => false,
						'tinymce'       => array(
							'toolbar1' => 'bold,bullist,numlist,link,unlink',
							'toolbar2' => '',
						),
					)
				);
				?>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" class="button button-secondary" id="ae-add-itinerary">+ <?php esc_html_e( 'Add Itinerary Day', 'assam-explorer' ); ?></button>
	<script>
	(function(){
		var wrap = document.getElementById('ae-itinerary-repeater');
		var addBtn = document.getElementById('ae-add-itinerary');
		var itCounter = <?php echo count( $days ); ?>;
		if (!wrap || !addBtn) return;
		addBtn.addEventListener('click', function(){
			var n = wrap.children.length + 1;
			var label = 'Day ' + (n < 10 ? '0' + n : n);
			var id = 'ae_it_desc_' + (itCounter++);
			var div = document.createElement('div');
			div.className = 'ae-it-row';
			div.style.cssText = 'border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:10px;background:#f8fafc;';
			div.innerHTML = '<div style="display:grid;grid-template-columns:1fr auto;gap:10px;margin-bottom:8px;"><input type="text" name="ae_it_day[]" value="'+label+'" placeholder="Day 01"><button type="button" class="button ae-remove-it">&times;</button></div><input type="text" name="ae_it_title[]" placeholder="Day Title" style="width:100%;margin-bottom:10px;"><textarea id="'+id+'" name="ae_it_desc[]" rows="5" style="width:100%;" placeholder="Day itinerary details..."></textarea>';
			wrap.appendChild(div);
			if (window.wp && wp.editor && wp.editor.initialize) {
				wp.editor.initialize(id, {
					tinymce: {
						wpautop: true,
						toolbar1: 'bold,bullist,numlist,link,unlink',
						toolbar2: ''
					},
					quicktags: false
				});
			}
		});
		wrap.addEventListener('click', function(e){
			if (e.target.classList.contains('ae-remove-it')) {
				if (wrap.children.length > 1) {
					var row = e.target.closest('.ae-it-row');
					var ta = row.querySelector('textarea[id^="ae_it_desc_"]');
					if (ta && window.wp && wp.editor && wp.editor.remove) {
						wp.editor.remove(ta.id);
					}
					row.remove();
				}
			}
		});
	})();
	</script>
	<?php
}

/**
 * Render Weather & Seasons Guide Repeater meta box.
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_seasons_meta_box( $post ) {
	$seasons = get_post_meta( $post->ID, '_ae_seasons_list', true );
	if ( ! is_array( $seasons ) || empty( $seasons ) ) {
		$seasons = array( array( 'temp' => '', 'period' => '', 'desc' => '' ) );
	}
	?>
	<div id="ae-seasons-repeater">
		<?php foreach ( $seasons as $s ) : ?>
			<div class="ae-season-row" style="border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:10px;background:#f8fafc;">
				<div style="display:grid;grid-template-columns:1fr auto;gap:10px;margin-bottom:8px;">
					<input type="text" name="ae_sn_period[]" value="<?php echo esc_attr( $s['period'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Period (e.g. Oct – Feb (Peak Season))', 'assam-explorer' ); ?>">
					<button type="button" class="button ae-remove-sn">&times;</button>
				</div>
				<textarea name="ae_sn_desc[]" rows="4" style="width:100%;" placeholder="<?php esc_attr_e( 'Season details...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $s['desc'] ?? '' ); ?></textarea>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" class="button button-secondary" id="ae-add-season">+ <?php esc_html_e( 'Add Season', 'assam-explorer' ); ?></button>
	<script>
	(function(){
		var wrap = document.getElementById('ae-seasons-repeater');
		var addBtn = document.getElementById('ae-add-season');
		if (!wrap || !addBtn) return;
		addBtn.addEventListener('click', function(){
			var div = document.createElement('div');
			div.className = 'ae-season-row';
			div.style.cssText = 'border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:10px;background:#f8fafc;';
			div.innerHTML = '<div style="display:grid;grid-template-columns:1fr auto;gap:10px;margin-bottom:8px;"><input type="text" name="ae_sn_period[]" placeholder="Period (e.g. Oct – Feb (Peak Season))"><button type="button" class="button ae-remove-sn">&times;</button></div><textarea name="ae_sn_desc[]" rows="4" style="width:100%;" placeholder="Season details..."></textarea>';
			wrap.appendChild(div);
		});
		wrap.addEventListener('click', function(e){
			if (e.target.classList.contains('ae-remove-sn')) {
				if (wrap.children.length > 1) e.target.closest('.ae-season-row').remove();
			}
		});
	})();
	</script>
	<?php
}

/**
 * Render Travel Help — FAQs Repeater meta box.
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_faqs_meta_box( $post ) {
	$faqs = get_post_meta( $post->ID, '_ae_faqs_list', true );
	if ( ! is_array( $faqs ) || empty( $faqs ) ) {
		$faqs = array( array( 'q' => '', 'a' => '' ) );
	}
	?>
	<p class="description" style="margin-bottom:10px;"><?php esc_html_e( 'FAQs automatically output FAQPage Schema (JSON-LD) on the frontend.', 'assam-explorer' ); ?></p>
	<div id="ae-faqs-repeater">
		<?php foreach ( $faqs as $idx => $f ) :
			$editor_id = 'ae_faq_a_' . absint( $idx );
			?>
			<div class="ae-faq-row" style="border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:12px;background:#f8fafc;">
				<div style="display:grid;grid-template-columns:1fr auto;gap:10px;margin-bottom:8px;">
					<input type="text" name="ae_faq_q[]" value="<?php echo esc_attr( $f['q'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Question (e.g. What is the best time to visit?)', 'assam-explorer' ); ?>">
					<button type="button" class="button ae-remove-faq">&times;</button>
				</div>
				<?php
				wp_editor(
					$f['a'] ?? '',
					$editor_id,
					array(
						'textarea_name' => 'ae_faq_a[]',
						'textarea_rows' => 4,
						'media_buttons' => false,
						'quicktags'     => false,
						'tinymce'       => array(
							'toolbar1' => 'bold,bullist,numlist,link,unlink',
							'toolbar2' => '',
						),
					)
				);
				?>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" class="button button-secondary" id="ae-add-faq">+ <?php esc_html_e( 'Add FAQ', 'assam-explorer' ); ?></button>
	<script>
	(function(){
		var wrap = document.getElementById('ae-faqs-repeater');
		var addBtn = document.getElementById('ae-add-faq');
		var faqCounter = <?php echo count( $faqs ); ?>;
		if (!wrap || !addBtn) return;
		addBtn.addEventListener('click', function(){
			var id = 'ae_faq_a_' + (faqCounter++);
			var div = document.createElement('div');
			div.className = 'ae-faq-row';
			div.style.cssText = 'border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:12px;background:#f8fafc;';
			div.innerHTML = '<div style="display:grid;grid-template-columns:1fr auto;gap:10px;margin-bottom:8px;"><input type="text" name="ae_faq_q[]" placeholder="Question"><button type="button" class="button ae-remove-faq">&times;</button></div><textarea id="'+id+'" name="ae_faq_a[]" rows="4" style="width:100%;" placeholder="Answer..."></textarea>';
			wrap.appendChild(div);
			if (window.wp && wp.editor && wp.editor.initialize) {
				wp.editor.initialize(id, {
					tinymce: {
						wpautop: true,
						toolbar1: 'bold,bullist,numlist,link,unlink',
						toolbar2: ''
					},
					quicktags: false
				});
			}
		});
		wrap.addEventListener('click', function(e){
			if (e.target.classList.contains('ae-remove-faq')) {
				if (wrap.children.length > 1) {
					var row = e.target.closest('.ae-faq-row');
					var ta = row.querySelector('textarea[id^="ae_faq_a_"]');
					if (ta && window.wp && wp.editor && wp.editor.remove) {
						wp.editor.remove(ta.id);
					}
					row.remove();
				}
			}
		});
	})();
	</script>
	<?php
}

/**
 * Save Destination Details meta box fields.
 *
 * @param int $post_id Post ID.
 */
function assam_explorer_save_destination_meta( $post_id ) {
	if ( ! isset( $_POST['ae_destination_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ae_destination_meta_nonce'] ) ), 'ae_save_destination_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'ae_best_time'          => '_ae_best_time',
		'ae_duration'           => '_ae_duration',
		'ae_budget'             => '_ae_budget',
		'ae_nearest_hub'        => '_ae_nearest_hub',
		'ae_attr_timings'       => '_ae_attr_timings',
		'ae_attr_best_time_day' => '_ae_attr_best_time_day',
		'ae_attr_location'      => '_ae_attr_location',
	);
	foreach ( $text_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	$textarea_fields = array(
		'ae_highlights'  => '_ae_highlights',
		'ae_reach_air'   => '_ae_reach_air',
		'ae_reach_train' => '_ae_reach_train',
		'ae_reach_road'  => '_ae_reach_road',
	);
	foreach ( $textarea_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	if ( isset( $_POST['ae_hl_title'] ) && is_array( $_POST['ae_hl_title'] ) ) {
		$titles = array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_hl_title'] ) );
		$descs  = isset( $_POST['ae_hl_desc'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_hl_desc'] ) ) : array();
		$hl_out = array();
		foreach ( $titles as $idx => $t ) {
			if ( '' !== trim( $t ) || '' !== trim( $descs[ $idx ] ?? '' ) ) {
				$hl_out[] = array( 'title' => $t, 'desc' => $descs[ $idx ] ?? '' );
			}
		}
		update_post_meta( $post_id, '_ae_highlights_list', $hl_out );
	}

	if ( isset( $_POST['ae_related_attractions_present'] ) ) {
		$rel_ids = isset( $_POST['ae_related_attraction_ids'] ) && is_array( $_POST['ae_related_attraction_ids'] )
			? array_values( array_unique( array_filter( array_map( 'absint', wp_unslash( $_POST['ae_related_attraction_ids'] ) ) ) ) )
			: array();
		update_post_meta( $post_id, '_ae_related_attraction_ids', $rel_ids );
	}

	if ( isset( $_POST['ae_gallery_ids'] ) ) {
		$raw_ids = sanitize_text_field( wp_unslash( $_POST['ae_gallery_ids'] ) );
		$clean_ids = array_filter( array_map( 'absint', explode( ',', $raw_ids ) ) );
		update_post_meta( $post_id, '_ae_gallery_ids', implode( ',', $clean_ids ) );
	}

	if ( isset( $_POST['ae_it_title'] ) && is_array( $_POST['ae_it_title'] ) ) {
		$it_days   = isset( $_POST['ae_it_day'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_it_day'] ) ) : array();
		$it_titles = array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_it_title'] ) );
		$it_descs  = isset( $_POST['ae_it_desc'] ) ? array_map( 'wp_kses_post', wp_unslash( $_POST['ae_it_desc'] ) ) : array();
		$it_out    = array();
		foreach ( $it_titles as $idx => $t ) {
			if ( '' !== trim( $t ) || '' !== trim( $it_descs[ $idx ] ?? '' ) ) {
				$it_out[] = array(
					'day'   => $it_days[ $idx ] ?? 'Day ' . ( $idx + 1 ),
					'title' => $t,
					'desc'  => $it_descs[ $idx ] ?? '',
				);
			}
		}
		update_post_meta( $post_id, '_ae_itinerary_list', $it_out );
	}

	if ( isset( $_POST['ae_sn_period'] ) && is_array( $_POST['ae_sn_period'] ) ) {
		$sn_temps   = isset( $_POST['ae_sn_temp'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_sn_temp'] ) ) : array();
		$sn_periods = array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_sn_period'] ) );
		$sn_descs   = isset( $_POST['ae_sn_desc'] ) ? array_map( 'sanitize_textarea_field', wp_unslash( $_POST['ae_sn_desc'] ) ) : array();
		$sn_out     = array();
		foreach ( $sn_periods as $idx => $p ) {
			if ( '' !== trim( $p ) || '' !== trim( $sn_temps[ $idx ] ?? '' ) || '' !== trim( $sn_descs[ $idx ] ?? '' ) ) {
				$sn_out[] = array(
					'temp'   => $sn_temps[ $idx ] ?? '',
					'period' => $p,
					'desc'   => $sn_descs[ $idx ] ?? '',
				);
			}
		}
		update_post_meta( $post_id, '_ae_seasons_list', $sn_out );
	}

	if ( isset( $_POST['ae_faq_q'] ) && is_array( $_POST['ae_faq_q'] ) ) {
		$faq_qs  = array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_faq_q'] ) );
		$faq_as  = isset( $_POST['ae_faq_a'] ) ? array_map( 'wp_kses_post', wp_unslash( $_POST['ae_faq_a'] ) ) : array();
		$faq_out = array();
		foreach ( $faq_qs as $idx => $q ) {
			if ( '' !== trim( $q ) || '' !== trim( $faq_as[ $idx ] ?? '' ) ) {
				$faq_out[] = array(
					'q' => $q,
					'a' => $faq_as[ $idx ] ?? '',
				);
			}
		}
		update_post_meta( $post_id, '_ae_faqs_list', $faq_out );
	}
}
add_action( 'save_post_destination', 'assam_explorer_save_destination_meta' );
add_action( 'save_post_top_attraction', 'assam_explorer_save_destination_meta' );
