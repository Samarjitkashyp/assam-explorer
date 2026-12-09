<?php
/**
 * Attraction Category Taxonomy Archive Template
 *
 * Matches the Top Attractions showcase layout and displays `top_attraction`
 * posts belonging to the selected `attraction_category` term.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ae_img_uri       = get_template_directory_uri() . '/assets/images/';
$ae_term          = get_queried_object();
$ae_term_id       = ( $ae_term instanceof WP_Term ) ? (int) $ae_term->term_id : 0;
$ae_term_name     = ( $ae_term instanceof WP_Term ) ? $ae_term->name : __( 'Attraction Category', 'assam-explorer' );
$ae_term_desc_raw = ( $ae_term instanceof WP_Term ) ? trim( wp_strip_all_tags( term_description( $ae_term_id, 'attraction_category' ) ) ) : '';
$ae_term_desc     = '' !== $ae_term_desc_raw
	? $ae_term_desc_raw
	: sprintf(
		/* translators: %s: attraction category name */
		__( 'Explore %s landmarks across Assam with timings, highlights, photo galleries, and travel connectivity.', 'assam-explorer' ),
		$ae_term_name
	);

$ae_all_attr_url = get_post_type_archive_link( 'top_attraction' );
$ae_attr_page    = get_page_by_path( 'all-top-attraction' );
if ( ! $ae_attr_page ) {
	$ae_attr_page = get_page_by_path( 'top-attractions' );
}
if ( $ae_attr_page ) {
	$ae_all_attr_url = get_permalink( $ae_attr_page->ID );
} elseif ( ! $ae_all_attr_url ) {
	$ae_all_attr_url = home_url( '/all-top-attraction/' );
}

$ae_all_terms = get_terms(
	array(
		'taxonomy'   => 'attraction_category',
		'hide_empty' => false,
	)
);
?>

<main id="primary" class="site-main ae-destinations-page">

	<!-- 1. Hero Banner -->
	<section class="ae-dest-hero" aria-label="<?php esc_attr_e( 'Attraction Category Hero', 'assam-explorer' ); ?>" style="background-image: url('<?php echo esc_url( $ae_img_uri . 'brahmaputra.jpg' ); ?>');">
		<div class="ae-dest-hero__overlay"></div>
		<div class="ae-container ae-dest-hero__inner">
			<span class="ae-hero-badge"><?php esc_html_e( 'ATTRACTION CATEGORY • ASSAM LANDMARKS', 'assam-explorer' ); ?></span>
			<h1 class="ae-dest-hero__title"><?php echo esc_html( $ae_term_name ); ?></h1>
			<p class="ae-dest-hero__subtitle"><?php echo esc_html( $ae_term_desc ); ?></p>
		</div>
	</section>

	<!-- Big Travel Agency Filter & Search Bar -->
	<section class="ae-dest-quickbar-section" aria-label="<?php esc_attr_e( 'Attraction Filter & Search Bar', 'assam-explorer' ); ?>">
		<div class="ae-container">
			<div class="ae-sdest-searchbar-card">
				<form class="ae-sdest-searchbar" method="get" action="<?php echo esc_url( remove_query_arg( 'dest', assam_explorer_get_single_destination_url( 'kamrup-metropolitan' ) ) ); ?>">
					<div class="ae-sdest-searchbar__field">
						<label for="ae-filter-dest">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
							<span><?php esc_html_e( 'Region / District', 'assam-explorer' ); ?></span>
						</label>
						<select id="ae-filter-dest" name="dest">
							<option value="kamrup-metropolitan"><?php esc_html_e( 'Guwahati (Kamrup Metro)', 'assam-explorer' ); ?></option>
							<option value="kamrup-rural"><?php esc_html_e( 'Kamrup Rural (Chandubi & Hajo)', 'assam-explorer' ); ?></option>
							<option value="jorhat"><?php esc_html_e( 'Jorhat (Tea Estates)', 'assam-explorer' ); ?></option>
							<option value="sivasagar"><?php esc_html_e( 'Sivasagar (Ahom Heritage)', 'assam-explorer' ); ?></option>
							<option value="majuli"><?php esc_html_e( 'Majuli (River Island)', 'assam-explorer' ); ?></option>
							<option value="kaziranga"><?php esc_html_e( 'Kaziranga & Pobitora', 'assam-explorer' ); ?></option>
						</select>
					</div>

					<div class="ae-sdest-searchbar__field">
						<label for="ae-filter-season">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
							<span><?php esc_html_e( 'Best Season', 'assam-explorer' ); ?></span>
						</label>
						<select id="ae-filter-season" name="season">
							<option value="oct-apr"><?php esc_html_e( 'Oct – Apr (Peak Season)', 'assam-explorer' ); ?></option>
							<option value="mar-may"><?php esc_html_e( 'Mar – May (Spring)', 'assam-explorer' ); ?></option>
							<option value="jun-sep"><?php esc_html_e( 'Jun – Sep (Monsoon)', 'assam-explorer' ); ?></option>
						</select>
					</div>

					<div class="ae-sdest-searchbar__field">
						<label for="ae-filter-duration">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
							<span><?php esc_html_e( 'Visit Duration', 'assam-explorer' ); ?></span>
						</label>
						<select id="ae-filter-duration" name="duration">
							<option value="half-day"><?php esc_html_e( 'Half Day Tour', 'assam-explorer' ); ?></option>
							<option value="1-2" selected><?php esc_html_e( '1–2 Days (Circuit)', 'assam-explorer' ); ?></option>
							<option value="3-5"><?php esc_html_e( '3–5 Days (Full Assam)', 'assam-explorer' ); ?></option>
						</select>
					</div>

					<div class="ae-sdest-searchbar__field">
						<label for="ae-filter-budget">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 3h12"/><path d="M6 8h12"/><path d="M6 13l8.5 8"/><path d="M6 13h3a4 4 0 0 0 0-8"/></svg>
							<span><?php esc_html_e( 'Experience Type', 'assam-explorer' ); ?></span>
						</label>
						<select id="ae-filter-budget" name="budget">
							<option value="all"><?php esc_html_e( 'All Experiences', 'assam-explorer' ); ?></option>
							<option value="safari"><?php esc_html_e( 'Wildlife & Safari', 'assam-explorer' ); ?></option>
							<option value="heritage"><?php esc_html_e( 'Temples & Heritage', 'assam-explorer' ); ?></option>
						</select>
					</div>

					<div class="ae-sdest-searchbar__action">
						<button type="submit" class="ae-btn ae-btn-primary ae-sdest-searchbar__btn"><?php esc_html_e( 'Explore Guide', 'assam-explorer' ); ?> &rarr;</button>
					</div>
				</form>
			</div>
		</div>
	</section>

	<!-- 2. Category Top Attractions Grid -->
	<section class="ae-section ae-dest-catalog" aria-labelledby="ae-attr-catalog-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow"><?php esc_html_e( 'Must-Visit Experiences', 'assam-explorer' ); ?></span>
				<h2 id="ae-attr-catalog-heading" class="ae-section-title"><?php echo esc_html( sprintf( __( '%s Attractions in Assam', 'assam-explorer' ), $ae_term_name ) ); ?></h2>
				<p class="ae-section-subtitle"><?php esc_html_e( 'Discover landmarks, timings, highlights, and travel connectivity in this attraction category.', 'assam-explorer' ); ?></p>
			</div>

			<?php if ( ! empty( $ae_all_terms ) && ! is_wp_error( $ae_all_terms ) ) : ?>
				<div class="ae-dest-filters" role="navigation" aria-label="<?php esc_attr_e( 'Attraction categories', 'assam-explorer' ); ?>">
					<a href="<?php echo esc_url( $ae_all_attr_url ); ?>" class="ae-dest-filter-btn"><?php esc_html_e( 'All Attractions', 'assam-explorer' ); ?></a>
					<?php foreach ( $ae_all_terms as $ae_cat_term ) :
						$ae_term_link = get_term_link( $ae_cat_term );
						if ( is_wp_error( $ae_term_link ) ) {
							continue;
						}
						$ae_is_current = ( (int) $ae_cat_term->term_id === $ae_term_id );
						?>
						<a href="<?php echo esc_url( $ae_term_link ); ?>" class="ae-dest-filter-btn <?php echo $ae_is_current ? 'active' : ''; ?>" <?php echo $ae_is_current ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $ae_cat_term->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="ae-dest-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						$ae_attr_id       = get_the_ID();
						$ae_attr_img      = has_post_thumbnail( $ae_attr_id ) ? get_the_post_thumbnail_url( $ae_attr_id, 'large' ) : $ae_img_uri . 'kamrup.jpg';
						$ae_attr_timing   = trim( (string) get_post_meta( $ae_attr_id, '_ae_attr_timings', true ) );
						$ae_attr_location = trim( (string) get_post_meta( $ae_attr_id, '_ae_attr_location', true ) );
						$ae_attr_best     = trim( (string) get_post_meta( $ae_attr_id, '_ae_attr_best_time_day', true ) );
						$ae_attr_raw_desc = has_excerpt( $ae_attr_id ) ? get_the_excerpt( $ae_attr_id ) : wp_strip_all_tags( get_the_content() );
						$ae_attr_desc     = $ae_attr_raw_desc ? wp_trim_words( $ae_attr_raw_desc, 22, '...' ) : __( 'Explore timings, key highlights, photo gallery, and connectivity for this Assam attraction.', 'assam-explorer' );
						?>
						<article class="ae-dest-card">
							<div class="ae-dest-card__media">
								<a href="<?php echo esc_url( get_permalink( $ae_attr_id ) ); ?>">
									<img src="<?php echo esc_url( $ae_attr_img ); ?>" alt="<?php echo esc_attr( get_the_title( $ae_attr_id ) ); ?>" loading="lazy">
								</a>
								<span class="ae-dest-card__badge"><?php echo esc_html( $ae_term_name ); ?></span>
								<span class="ae-dest-card__season"><?php echo esc_html( '' !== $ae_attr_best ? $ae_attr_best : 'Oct – Apr' ); ?></span>
							</div>
							<div class="ae-dest-card__body">
								<h3><a href="<?php echo esc_url( get_permalink( $ae_attr_id ) ); ?>" style="color:inherit;text-decoration:none;"><?php the_title(); ?></a></h3>
								<p><?php echo esc_html( $ae_attr_desc ); ?></p>
								<div class="ae-dest-card__meta">
									<span><?php echo esc_html( '' !== $ae_attr_timing ? $ae_attr_timing : '6:00 AM – 6:00 PM' ); ?></span>
									<span><?php echo esc_html( '' !== $ae_attr_location ? $ae_attr_location : __( 'Assam', 'assam-explorer' ) ); ?></span>
								</div>
								<a href="<?php echo esc_url( get_permalink( $ae_attr_id ) ); ?>" class="ae-card-cta"><?php esc_html_e( 'Explore Attraction', 'assam-explorer' ); ?> &rarr;</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<div class="ae-text-center" style="padding: 40px 20px; background: #F0F5FA; border-radius: 12px;">
					<p style="margin-bottom: 18px; font-size: 1.05rem;"><?php esc_html_e( 'No attractions have been added to this category yet.', 'assam-explorer' ); ?></p>
					<a href="<?php echo esc_url( $ae_all_attr_url ); ?>" class="ae-btn ae-btn-primary"><?php esc_html_e( 'View All Attractions', 'assam-explorer' ); ?> &rarr;</a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- 3. Full-Width Sticky CTA Banner -->
	<section class="ae-cta-banner ae-cta-full" aria-labelledby="ae-cta-heading" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.88) 0%, rgba(30, 41, 59, 0.78) 100%), url('<?php echo esc_url( $ae_img_uri . 'jorhat.jpg' ); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
		<div class="ae-container ae-cta-inner">
			<div class="ae-cta-text">
				<span class="ae-hero-badge" style="margin-bottom: 14px;"><?php esc_html_e( 'Tailored Assam Experiences', 'assam-explorer' ); ?></span>
				<h2 id="ae-cta-heading" class="ae-cta-title"><?php esc_html_e( 'Start Planning Your Assam', 'assam-explorer' ); ?><br><?php esc_html_e( 'Trip Today', 'assam-explorer' ); ?></h2>
				<p class="ae-cta-subtitle"><?php esc_html_e( 'Get a custom itinerary tailored to your travel dates, budget, and interests from our local Assam experts.', 'assam-explorer' ); ?></p>
			</div>
			<div class="ae-cta-actions">
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ae-btn ae-btn-primary"><?php esc_html_e( 'Plan Your Trip', 'assam-explorer' ); ?> &rarr;</a>
				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-btn ae-btn-outline"><?php esc_html_e( 'Browse Packages', 'assam-explorer' ); ?></a>
			</div>
		</div>
	</section>

	<!-- 4. 2-Column FAQ Accordion -->
	<section class="ae-section ae-section-light ae-faq" aria-labelledby="ae-faq-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow"><?php esc_html_e( 'Travel Help', 'assam-explorer' ); ?></span>
				<h2 id="ae-faq-heading" class="ae-section-title"><?php esc_html_e( 'Frequently Asked Questions About Assam Attractions', 'assam-explorer' ); ?></h2>
				<p class="ae-section-subtitle"><?php esc_html_e( 'Quick answers to common questions about entry timings, safari bookings, and guided sightseeing.', 'assam-explorer' ); ?></p>
			</div>

			<div class="ae-faq-grid">
				<div class="ae-faq-list">
					<div class="ae-faq-item active">
						<button type="button" class="ae-faq-question active" aria-expanded="true">
							<span><?php esc_html_e( 'What is the best time to visit Assam’s top attractions?', 'assam-explorer' ); ?></span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer active">
							<p><?php esc_html_e( 'October to April offers pleasant weather for temples, river cruises, and heritage sites, while Kaziranga and Pobitora safaris remain open from November to April.', 'assam-explorer' ); ?></p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span><?php esc_html_e( 'Can Assam Explorer arrange private cabs and local guides?', 'assam-explorer' ); ?></span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p><?php esc_html_e( 'Yes, we provide sanitized private AC cabs, experienced local drivers, and curated sightseeing tours across Guwahati, Kaziranga, Majuli, and Sivasagar.', 'assam-explorer' ); ?></p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span><?php esc_html_e( 'Do I need advance booking for Kaziranga jeep safaris?', 'assam-explorer' ); ?></span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p><?php esc_html_e( 'Yes, jeep and elephant safari slots in Kaziranga National Park fill up fast during peak winter months. Booking in advance guarantees your preferred zone and timing.', 'assam-explorer' ); ?></p>
						</div>
					</div>
				</div>

				<div class="ae-faq-media">
					<img src="<?php echo esc_url( $ae_img_uri . 'about.jpg' ); ?>" alt="<?php esc_attr_e( 'Scenic Assam travel landscape', 'assam-explorer' ); ?>" loading="lazy">
				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
