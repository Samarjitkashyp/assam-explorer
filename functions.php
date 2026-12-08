<?php
/**
 * Assam Explorer theme functions and definitions.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ASSAM_EXPLORER_VERSION', '10.1.0' );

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

	if ( is_page_template( 'page-destinations.php' ) || is_page( 'destinations' ) || is_page( 'all-destinations' ) ) {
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

	if ( get_option( 'ae_cpt_rewrite_version' ) !== '9.1.0' ) {
		flush_rewrite_rules();
		update_option( 'ae_cpt_rewrite_version', '9.1.0' );
	}
}
add_action( 'init', 'assam_explorer_register_destination_cpt' );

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
	add_meta_box(
		'ae_destination_details',
		__( 'Destination Quick Facts & Connectivity', 'assam-explorer' ),
		'assam_explorer_render_destination_meta_box',
		'destination',
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_highlights',
		__( 'Key Highlights (Repeater)', 'assam-explorer' ),
		'assam_explorer_render_highlights_meta_box',
		'destination',
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_gallery',
		__( 'Photo Gallery (Multiple Images)', 'assam-explorer' ),
		'assam_explorer_render_gallery_meta_box',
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
		'destination',
		'normal',
		'high'
	);

	add_meta_box(
		'ae_destination_faqs',
		__( 'Travel Help — Frequently Asked Questions (Repeater)', 'assam-explorer' ),
		'assam_explorer_render_faqs_meta_box',
		'destination',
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
	if ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && 'destination' === get_post_type() ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'assam_explorer_admin_enqueue_media' );

/**
 * Render Destination Details meta box fields.
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_destination_meta_box( $post ) {
	wp_nonce_field( 'ae_save_destination_meta', 'ae_destination_meta_nonce' );

	$best_time   = get_post_meta( $post->ID, '_ae_best_time', true );
	$duration    = get_post_meta( $post->ID, '_ae_duration', true );
	$budget      = get_post_meta( $post->ID, '_ae_budget', true );
	$nearest_hub = get_post_meta( $post->ID, '_ae_nearest_hub', true );
	$highlights  = get_post_meta( $post->ID, '_ae_highlights', true );
	$reach_air   = get_post_meta( $post->ID, '_ae_reach_air', true );
	$reach_train = get_post_meta( $post->ID, '_ae_reach_train', true );
	$reach_road  = get_post_meta( $post->ID, '_ae_reach_road', true );
	?>
	<style>
		.ae-meta-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-bottom: 16px; }
		.ae-meta-field label { display: block; font-weight: 600; margin-bottom: 5px; }
		.ae-meta-field input, .ae-meta-field textarea { width: 100%; }
		@media (max-width: 782px) { .ae-meta-grid { grid-template-columns: 1fr; } }
	</style>
	<div class="ae-meta-grid">
		<div class="ae-meta-field">
			<label for="ae_best_time"><?php esc_html_e( 'Best Time to Visit', 'assam-explorer' ); ?></label>
			<input type="text" id="ae_best_time" name="ae_best_time" value="<?php echo esc_attr( $best_time ); ?>" placeholder="e.g. Oct – Apr">
		</div>
		<div class="ae-meta-field">
			<label for="ae_duration"><?php esc_html_e( 'Ideal Duration', 'assam-explorer' ); ?></label>
			<input type="text" id="ae_duration" name="ae_duration" value="<?php echo esc_attr( $duration ); ?>" placeholder="e.g. 2–3 Days">
		</div>
		<div class="ae-meta-field">
			<label for="ae_budget"><?php esc_html_e( 'Starting Budget', 'assam-explorer' ); ?></label>
			<input type="text" id="ae_budget" name="ae_budget" value="<?php echo esc_attr( $budget ); ?>" placeholder="e.g. From ₹8,500">
		</div>
		<div class="ae-meta-field">
			<label for="ae_nearest_hub"><?php esc_html_e( 'Nearest Hub (Airport / Station)', 'assam-explorer' ); ?></label>
			<input type="text" id="ae_nearest_hub" name="ae_nearest_hub" value="<?php echo esc_attr( $nearest_hub ); ?>" placeholder="e.g. Lokpriya Gopinath Bordoloi Intl. Airport (GAU)">
		</div>
	</div>

	<div class="ae-meta-field" style="margin-bottom: 16px;">
		<label for="ae_highlights"><?php esc_html_e( 'Key Highlights (One per line: Title | Description)', 'assam-explorer' ); ?></label>
		<textarea id="ae_highlights" name="ae_highlights" rows="4" placeholder="Sacred Shakti Peetha | Seek blessings at the iconic Kamakhya Temple atop Nilachal Hill."><?php echo esc_textarea( $highlights ); ?></textarea>
	</div>

	<?php
}

/**
 * Render Connectivity (How to Reach) meta box.
 *
 * @param WP_Post $post Current post object.
 */
function assam_explorer_render_connectivity_meta_box( $post ) {
	$reach_air   = get_post_meta( $post->ID, '_ae_reach_air', true );
	$reach_train = get_post_meta( $post->ID, '_ae_reach_train', true );
	$reach_road  = get_post_meta( $post->ID, '_ae_reach_road', true );
	?>
	<div class="ae-meta-grid">
		<div class="ae-meta-field">
			<label for="ae_reach_air"><?php esc_html_e( 'By Air — Nearest Airport', 'assam-explorer' ); ?></label>
			<textarea id="ae_reach_air" name="ae_reach_air" rows="3" placeholder="<?php esc_attr_e( 'e.g. Lokpriya Gopinath Bordoloi International Airport (GAU)...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $reach_air ); ?></textarea>
		</div>
		<div class="ae-meta-field">
			<label for="ae_reach_train"><?php esc_html_e( 'By Train — Rail Connectivity', 'assam-explorer' ); ?></label>
			<textarea id="ae_reach_train" name="ae_reach_train" rows="3" placeholder="<?php esc_attr_e( 'e.g. Guwahati Junction (GHY) and Kamakhya Junction (KYQ)...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $reach_train ); ?></textarea>
		</div>
	</div>
	<div class="ae-meta-field">
		<label for="ae_reach_road"><?php esc_html_e( 'By Road — Highways & Cabs', 'assam-explorer' ); ?></label>
		<textarea id="ae_reach_road" name="ae_reach_road" rows="3" placeholder="<?php esc_attr_e( 'e.g. Well-connected via NH-27 and NH-17...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $reach_road ); ?></textarea>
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
			<div class="ae-repeater-row" style="display:grid;grid-template-columns:1fr 2fr auto;gap:10px;margin-bottom:10px;align-items:center;">
				<input type="text" name="ae_hl_title[]" value="<?php echo esc_attr( $item['title'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Highlight Title (e.g. Sacred Shakti Peetha)', 'assam-explorer' ); ?>">
				<input type="text" name="ae_hl_desc[]" value="<?php echo esc_attr( $item['desc'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Short Description', 'assam-explorer' ); ?>">
				<button type="button" class="button ae-remove-row">&times;</button>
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
			row.style.cssText = 'display:grid;grid-template-columns:1fr 2fr auto;gap:10px;margin-bottom:10px;align-items:center;';
			row.innerHTML = '<input type="text" name="ae_hl_title[]" placeholder="Highlight Title"><input type="text" name="ae_hl_desc[]" placeholder="Short Description"><button type="button" class="button ae-remove-row">&times;</button>';
			wrap.appendChild(row);
		});
		wrap.addEventListener('click', function(e){
			if (e.target.classList.contains('ae-remove-row')) {
				if (wrap.children.length > 1) e.target.parentNode.remove();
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
		<?php foreach ( $days as $row ) : ?>
			<div class="ae-it-row" style="border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:10px;background:#f8fafc;">
				<div style="display:grid;grid-template-columns:130px 1fr auto;gap:10px;margin-bottom:8px;">
					<input type="text" name="ae_it_day[]" value="<?php echo esc_attr( $row['day'] ?? 'Day 01' ); ?>" placeholder="Day 01">
					<input type="text" name="ae_it_title[]" value="<?php echo esc_attr( $row['title'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Day Title', 'assam-explorer' ); ?>">
					<button type="button" class="button ae-remove-it">&times;</button>
				</div>
				<textarea name="ae_it_desc[]" rows="2" style="width:100%;" placeholder="<?php esc_attr_e( 'Day itinerary details...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $row['desc'] ?? '' ); ?></textarea>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" class="button button-secondary" id="ae-add-itinerary">+ <?php esc_html_e( 'Add Itinerary Day', 'assam-explorer' ); ?></button>
	<script>
	(function(){
		var wrap = document.getElementById('ae-itinerary-repeater');
		var addBtn = document.getElementById('ae-add-itinerary');
		if (!wrap || !addBtn) return;
		addBtn.addEventListener('click', function(){
			var n = wrap.children.length + 1;
			var label = 'Day ' + (n < 10 ? '0' + n : n);
			var div = document.createElement('div');
			div.className = 'ae-it-row';
			div.style.cssText = 'border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:10px;background:#f8fafc;';
			div.innerHTML = '<div style="display:grid;grid-template-columns:130px 1fr auto;gap:10px;margin-bottom:8px;"><input type="text" name="ae_it_day[]" value="'+label+'" placeholder="Day 01"><input type="text" name="ae_it_title[]" placeholder="Day Title"><button type="button" class="button ae-remove-it">&times;</button></div><textarea name="ae_it_desc[]" rows="2" style="width:100%;" placeholder="Day itinerary details..."></textarea>';
			wrap.appendChild(div);
		});
		wrap.addEventListener('click', function(e){
			if (e.target.classList.contains('ae-remove-it')) {
				if (wrap.children.length > 1) e.target.closest('.ae-it-row').remove();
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
				<div style="display:grid;grid-template-columns:1fr 1fr auto;gap:10px;margin-bottom:8px;">
					<input type="text" name="ae_sn_temp[]" value="<?php echo esc_attr( $s['temp'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Temp & Weather (e.g. 11°C – 24°C • Crisp & Sunny)', 'assam-explorer' ); ?>">
					<input type="text" name="ae_sn_period[]" value="<?php echo esc_attr( $s['period'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Period (e.g. Oct – Feb (Peak Season))', 'assam-explorer' ); ?>">
					<button type="button" class="button ae-remove-sn">&times;</button>
				</div>
				<textarea name="ae_sn_desc[]" rows="2" style="width:100%;" placeholder="<?php esc_attr_e( 'Season details...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $s['desc'] ?? '' ); ?></textarea>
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
			div.innerHTML = '<div style="display:grid;grid-template-columns:1fr 1fr auto;gap:10px;margin-bottom:8px;"><input type="text" name="ae_sn_temp[]" placeholder="Temp & Weather (e.g. 11°C – 24°C • Crisp & Sunny)"><input type="text" name="ae_sn_period[]" placeholder="Period (e.g. Oct – Feb (Peak Season))"><button type="button" class="button ae-remove-sn">&times;</button></div><textarea name="ae_sn_desc[]" rows="2" style="width:100%;" placeholder="Season details..."></textarea>';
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
	<div id="ae-faqs-repeater">
		<?php foreach ( $faqs as $f ) : ?>
			<div class="ae-faq-row" style="border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:10px;background:#f8fafc;">
				<div style="display:grid;grid-template-columns:1fr auto;gap:10px;margin-bottom:8px;">
					<input type="text" name="ae_faq_q[]" value="<?php echo esc_attr( $f['q'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Question (e.g. What is the best time to visit?)', 'assam-explorer' ); ?>">
					<button type="button" class="button ae-remove-faq">&times;</button>
				</div>
				<textarea name="ae_faq_a[]" rows="2" style="width:100%;" placeholder="<?php esc_attr_e( 'Answer...', 'assam-explorer' ); ?>"><?php echo esc_textarea( $f['a'] ?? '' ); ?></textarea>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" class="button button-secondary" id="ae-add-faq">+ <?php esc_html_e( 'Add FAQ', 'assam-explorer' ); ?></button>
	<script>
	(function(){
		var wrap = document.getElementById('ae-faqs-repeater');
		var addBtn = document.getElementById('ae-add-faq');
		if (!wrap || !addBtn) return;
		addBtn.addEventListener('click', function(){
			var div = document.createElement('div');
			div.className = 'ae-faq-row';
			div.style.cssText = 'border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:10px;background:#f8fafc;';
			div.innerHTML = '<div style="display:grid;grid-template-columns:1fr auto;gap:10px;margin-bottom:8px;"><input type="text" name="ae_faq_q[]" placeholder="Question"><button type="button" class="button ae-remove-faq">&times;</button></div><textarea name="ae_faq_a[]" rows="2" style="width:100%;" placeholder="Answer..."></textarea>';
			wrap.appendChild(div);
		});
		wrap.addEventListener('click', function(e){
			if (e.target.classList.contains('ae-remove-faq')) {
				if (wrap.children.length > 1) e.target.closest('.ae-faq-row').remove();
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
		'ae_best_time'   => '_ae_best_time',
		'ae_duration'    => '_ae_duration',
		'ae_budget'      => '_ae_budget',
		'ae_nearest_hub' => '_ae_nearest_hub',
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

	if ( isset( $_POST['ae_gallery_ids'] ) ) {
		$raw_ids = sanitize_text_field( wp_unslash( $_POST['ae_gallery_ids'] ) );
		$clean_ids = array_filter( array_map( 'absint', explode( ',', $raw_ids ) ) );
		update_post_meta( $post_id, '_ae_gallery_ids', implode( ',', $clean_ids ) );
	}

	if ( isset( $_POST['ae_it_title'] ) && is_array( $_POST['ae_it_title'] ) ) {
		$it_days   = isset( $_POST['ae_it_day'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_it_day'] ) ) : array();
		$it_titles = array_map( 'sanitize_text_field', wp_unslash( $_POST['ae_it_title'] ) );
		$it_descs  = isset( $_POST['ae_it_desc'] ) ? array_map( 'sanitize_textarea_field', wp_unslash( $_POST['ae_it_desc'] ) ) : array();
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
		$faq_as  = isset( $_POST['ae_faq_a'] ) ? array_map( 'sanitize_textarea_field', wp_unslash( $_POST['ae_faq_a'] ) ) : array();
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
