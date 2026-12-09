<?php
/**
 * Destination Category Taxonomy Archive Template
 *
 * Matches the Destinations showcase layout and displays destinations
 * belonging to the selected `destination_category` term.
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
$ae_term_name     = ( $ae_term instanceof WP_Term ) ? $ae_term->name : __( 'Destination Category', 'assam-explorer' );
$ae_term_desc_raw = ( $ae_term instanceof WP_Term ) ? trim( wp_strip_all_tags( term_description( $ae_term_id, 'destination_category' ) ) ) : '';
$ae_term_desc     = '' !== $ae_term_desc_raw
	? $ae_term_desc_raw
	: sprintf(
		/* translators: %s: destination category name */
		__( 'Explore handpicked %s across Assam with curated itineraries, best travel seasons, and local travel guidance.', 'assam-explorer' ),
		$ae_term_name
	);

$ae_all_dest_url = get_post_type_archive_link( 'destination' );
$ae_dest_page    = get_page_by_path( 'all-destinations' );
if ( ! $ae_dest_page ) {
	$ae_dest_page = get_page_by_path( 'destinations' );
}
if ( $ae_dest_page ) {
	$ae_all_dest_url = get_permalink( $ae_dest_page->ID );
} elseif ( ! $ae_all_dest_url ) {
	$ae_all_dest_url = home_url( '/destinations/' );
}

$ae_all_terms = get_terms(
	array(
		'taxonomy'   => 'destination_category',
		'hide_empty' => false,
	)
);
?>

<main id="primary" class="site-main ae-dest-page">

	<!-- 1. Hero Banner -->
	<section class="ae-dest-hero" style="background-image: url('<?php echo esc_url( $ae_img_uri . 'brahmaputra.jpg' ); ?>');">
		<div class="ae-dest-hero__overlay"></div>
		<div class="ae-container ae-dest-hero__inner">
			<span class="ae-eyebrow ae-dest-hero__eyebrow"><?php esc_html_e( 'DESTINATION CATEGORY • ASSAM & NORTHEAST', 'assam-explorer' ); ?></span>
			<h1 class="ae-dest-hero__title"><?php echo esc_html( $ae_term_name ); ?></h1>
			<p class="ae-dest-hero__subtitle"><?php echo esc_html( $ae_term_desc ); ?></p>
		</div>
	</section>

	<!-- Big Travel Agency Filter & Search Bar -->
	<section class="ae-dest-quickbar-section" aria-label="<?php esc_attr_e( 'Destination Filter & Search Bar', 'assam-explorer' ); ?>">
		<div class="ae-container">
			<div class="ae-sdest-searchbar-card">
				<form class="ae-sdest-searchbar" method="get" action="<?php echo esc_url( remove_query_arg( 'dest', assam_explorer_get_single_destination_url( 'kamrup-metropolitan' ) ) ); ?>">
					<div class="ae-sdest-searchbar__field">
						<label for="ae-filter-dest">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
							<span><?php esc_html_e( 'Destination', 'assam-explorer' ); ?></span>
						</label>
						<select id="ae-filter-dest" name="dest">
							<option value="kamrup-metropolitan"><?php esc_html_e( 'Kamrup Metropolitan (Guwahati)', 'assam-explorer' ); ?></option>
							<option value="kamrup-rural"><?php esc_html_e( 'Kamrup (Rural) – Chandubi & Hajo', 'assam-explorer' ); ?></option>
							<option value="jorhat"><?php esc_html_e( 'Jorhat – Tea Gardens & Heritage', 'assam-explorer' ); ?></option>
							<option value="sivasagar"><?php esc_html_e( 'Sivasagar – Ahom Monuments', 'assam-explorer' ); ?></option>
							<option value="majuli"><?php esc_html_e( 'Majuli – River Island', 'assam-explorer' ); ?></option>
							<option value="kaziranga"><?php esc_html_e( 'Kaziranga & Pobitora Wildlife', 'assam-explorer' ); ?></option>
						</select>
					</div>

					<div class="ae-sdest-searchbar__field">
						<label for="ae-filter-season">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
							<span><?php esc_html_e( 'Travel Season', 'assam-explorer' ); ?></span>
						</label>
						<select id="ae-filter-season" name="season">
							<option value="oct-apr"><?php esc_html_e( 'Oct – Apr (Best Time)', 'assam-explorer' ); ?></option>
							<option value="mar-may"><?php esc_html_e( 'Mar – May (Spring)', 'assam-explorer' ); ?></option>
							<option value="jun-sep"><?php esc_html_e( 'Jun – Sep (Monsoon)', 'assam-explorer' ); ?></option>
						</select>
					</div>

					<div class="ae-sdest-searchbar__field">
						<label for="ae-filter-duration">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
							<span><?php esc_html_e( 'Ideal Duration', 'assam-explorer' ); ?></span>
						</label>
						<select id="ae-filter-duration" name="duration">
							<option value="1-2"><?php esc_html_e( '1–2 Days (Weekend)', 'assam-explorer' ); ?></option>
							<option value="2-3" selected><?php esc_html_e( '2–3 Days (Standard)', 'assam-explorer' ); ?></option>
							<option value="3-5"><?php esc_html_e( '3–5 Days (Extended)', 'assam-explorer' ); ?></option>
						</select>
					</div>

					<div class="ae-sdest-searchbar__field">
						<label for="ae-filter-budget">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 3h12"/><path d="M6 8h12"/><path d="M6 13l8.5 8"/><path d="M6 13h3a4 4 0 0 0 0-8"/></svg>
							<span><?php esc_html_e( 'Budget Range', 'assam-explorer' ); ?></span>
						</label>
						<select id="ae-filter-budget" name="budget">
							<option value="under-10k"><?php esc_html_e( 'From ₹8,500', 'assam-explorer' ); ?></option>
							<option value="10k-15k"><?php esc_html_e( '₹10,000 – ₹15,000', 'assam-explorer' ); ?></option>
							<option value="15k-plus"><?php esc_html_e( '₹15,000+ (Luxury)', 'assam-explorer' ); ?></option>
						</select>
					</div>

					<div class="ae-sdest-searchbar__action">
						<button type="submit" class="ae-btn ae-btn-primary ae-sdest-searchbar__btn"><?php esc_html_e( 'Explore Guide', 'assam-explorer' ); ?> &rarr;</button>
					</div>
				</form>
			</div>
		</div>
	</section>

	<!-- 2. Category Destinations Section -->
	<section class="ae-section ae-dest-catalog" aria-labelledby="ae-dest-catalog-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow"><?php esc_html_e( 'Curated Destinations', 'assam-explorer' ); ?></span>
				<h2 id="ae-dest-catalog-heading" class="ae-section-title"><?php echo esc_html( sprintf( __( '%s Destinations in Assam', 'assam-explorer' ), $ae_term_name ) ); ?></h2>
				<p class="ae-section-subtitle"><?php esc_html_e( 'Browse verified destination guides, ideal seasons, and curated itineraries in this category.', 'assam-explorer' ); ?></p>
			</div>

			<?php if ( ! empty( $ae_all_terms ) && ! is_wp_error( $ae_all_terms ) ) : ?>
				<div class="ae-dest-filters" role="navigation" aria-label="<?php esc_attr_e( 'Destination categories', 'assam-explorer' ); ?>">
					<a href="<?php echo esc_url( $ae_all_dest_url ); ?>" class="ae-dest-filter-btn"><?php esc_html_e( 'All Destinations', 'assam-explorer' ); ?></a>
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
						$ae_dest_id       = get_the_ID();
						$ae_dest_img      = has_post_thumbnail( $ae_dest_id ) ? get_the_post_thumbnail_url( $ae_dest_id, 'large' ) : $ae_img_uri . 'kamrup.jpg';
						$ae_dest_season   = trim( (string) get_post_meta( $ae_dest_id, '_ae_best_time', true ) );
						$ae_dest_duration = trim( (string) get_post_meta( $ae_dest_id, '_ae_duration', true ) );
						$ae_dest_budget   = trim( (string) get_post_meta( $ae_dest_id, '_ae_budget', true ) );
						$ae_dest_raw_desc = has_excerpt( $ae_dest_id ) ? get_the_excerpt( $ae_dest_id ) : wp_strip_all_tags( get_the_content() );
						$ae_dest_desc     = $ae_dest_raw_desc ? wp_trim_words( $ae_dest_raw_desc, 22, '...' ) : __( 'Explore curated itineraries, landmarks, and local travel guidance for this Assam destination.', 'assam-explorer' );
						?>
						<article class="ae-dest-card">
							<div class="ae-dest-card__media">
								<a href="<?php echo esc_url( get_permalink( $ae_dest_id ) ); ?>">
									<img src="<?php echo esc_url( $ae_dest_img ); ?>" alt="<?php echo esc_attr( get_the_title( $ae_dest_id ) ); ?>" loading="lazy">
								</a>
								<span class="ae-dest-card__badge"><?php echo esc_html( $ae_term_name ); ?></span>
								<span class="ae-dest-card__season"><?php echo esc_html( '' !== $ae_dest_season ? $ae_dest_season : 'Oct – Apr' ); ?></span>
							</div>
							<div class="ae-dest-card__body">
								<h3><a href="<?php echo esc_url( get_permalink( $ae_dest_id ) ); ?>" style="color:inherit;text-decoration:none;"><?php the_title(); ?></a></h3>
								<p><?php echo esc_html( $ae_dest_desc ); ?></p>
								<div class="ae-dest-card__meta">
									<span><?php echo esc_html( '' !== $ae_dest_duration ? $ae_dest_duration : '2–3 Days' ); ?></span>
									<span><?php echo esc_html( '' !== $ae_dest_budget ? $ae_dest_budget : 'From ₹8,500' ); ?></span>
								</div>
								<a href="<?php echo esc_url( get_permalink( $ae_dest_id ) ); ?>" class="ae-card-cta"><?php esc_html_e( 'Explore Guide', 'assam-explorer' ); ?> &rarr;</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<div class="ae-text-center" style="padding: 40px 20px; background: #F0F5FA; border-radius: 12px;">
					<p style="margin-bottom: 18px; font-size: 1.05rem;"><?php esc_html_e( 'No destinations have been added to this category yet.', 'assam-explorer' ); ?></p>
					<a href="<?php echo esc_url( $ae_all_dest_url ); ?>" class="ae-btn ae-btn-primary"><?php esc_html_e( 'View All Destinations', 'assam-explorer' ); ?> &rarr;</a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- 3. Full-Width Sticky CTA Banner -->
	<section class="ae-cta-banner ae-cta-full" aria-labelledby="ae-cta-heading" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.88) 0%, rgba(30, 41, 59, 0.78) 100%), url('<?php echo esc_url( $ae_img_uri . 'jorhat.jpg' ); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
		<div class="ae-container ae-cta-inner">
			<div class="ae-cta-text">
				<span class="ae-hero-badge" style="margin-bottom: 14px;">Tailored Assam Experiences</span>
				<h2 id="ae-cta-heading" class="ae-cta-title">Start Planning Your Assam<br>Trip Today</h2>
				<p class="ae-cta-subtitle">Get a custom itinerary tailored to your travel dates, budget, and interests from our local Assam experts.</p>
			</div>
			<div class="ae-cta-actions">
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ae-btn ae-btn-primary">Plan Your Trip &rarr;</a>
				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-btn ae-btn-outline">Browse Packages</a>
			</div>
		</div>
	</section>

	<!-- 4. 2-Column FAQ Accordion -->
	<section class="ae-section ae-section-light ae-faq" aria-labelledby="ae-faq-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow">Travel Help</span>
				<h2 id="ae-faq-heading" class="ae-section-title">Frequently Asked Questions About Assam Travel</h2>
				<p class="ae-section-subtitle">Quick answers to common questions about seasons, permits, connectivity, and custom destination itineraries.</p>
			</div>

			<div class="ae-faq-grid">
				<div class="ae-faq-list">
					<div class="ae-faq-item active">
						<button type="button" class="ae-faq-question active" aria-expanded="true">
							<span>What is the best time to visit Assam&rsquo;s top destinations?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer active">
							<p>October to March offers the most pleasant weather for sightseeing in Guwahati, Majuli, Jorhat, and Sivasagar, while Kaziranga and Pobitora wildlife safaris operate from November to April.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>How many days are ideal to cover Assam&rsquo;s major highlights?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>A 5 to 7-day trip comfortably covers Guwahati, Kaziranga National Park, Majuli Island, and Jorhat or Sivasagar. Short 3-day itineraries work great for Guwahati and Pobitora.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>Do I need any special permits to travel across Assam?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>No Inner Line Permit (ILP) is required to visit destinations within Assam. Permits are only needed if you extend your route into neighboring states like Arunachal Pradesh or Nagaland.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>Can Assam Explorer combine multiple destinations into one tour?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>Yes! Our Guwahati-based team designs seamless multi-destination routes with private cabs, ferry bookings for Majuli, safari permits for Kaziranga, and verified stays.</p>
						</div>
					</div>
				</div>

				<div class="ae-faq-media">
					<img src="<?php echo esc_url( $ae_img_uri . 'about.jpg' ); ?>" alt="Scenic Assam travel landscape" loading="lazy">
				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
