<?php
/**
 * Single Top Attraction CPT Template
 *
 * Dedicated, professional attraction detail layout for `top_attraction` posts.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ae_img_uri = get_template_directory_uri() . '/assets/images/';
$ae_post_id = get_the_ID();
$ae_title   = get_the_title( $ae_post_id );
$ae_excerpt = has_excerpt( $ae_post_id ) ? get_the_excerpt( $ae_post_id ) : __( 'Explore timings, entry details, visitor highlights, and travel connectivity for this iconic Assam landmark.', 'assam-explorer' );
$ae_hero_bg = has_post_thumbnail( $ae_post_id ) ? get_the_post_thumbnail_url( $ae_post_id, 'full' ) : $ae_img_uri . 'kamrup.jpg';

$ae_terms    = get_the_terms( $ae_post_id, 'attraction_category' );
$ae_cat_name = ( ! empty( $ae_terms ) && ! is_wp_error( $ae_terms ) ) ? $ae_terms[0]->name : __( 'Top Attraction', 'assam-explorer' );

$ae_attr_location = trim( (string) get_post_meta( $ae_post_id, '_ae_attr_location', true ) );

$ae_raw_content = trim( get_post_field( 'post_content', $ae_post_id ) );
$ae_content_html = '' !== $ae_raw_content ? apply_filters( 'the_content', $ae_raw_content ) : '<p>' . esc_html__( 'One of Assam’s most celebrated landmarks, offering rich cultural heritage, scenic surroundings, and memorable visitor experiences.', 'assam-explorer' ) . '</p>';

$ae_hl_list = get_post_meta( $ae_post_id, '_ae_highlights_list', true );
$ae_highlights = ( is_array( $ae_hl_list ) && ! empty( $ae_hl_list ) ) ? $ae_hl_list : array(
	array( 'title' => 'Iconic Landmark', 'desc' => 'Recognized among Assam’s most visited cultural and scenic attractions.' ),
	array( 'title' => 'Easy Accessibility', 'desc' => 'Well connected by city cabs, highways, and local transport.' ),
	array( 'title' => 'Guided Visits Available', 'desc' => 'Local Assam Explorer guides and private cab transfers on request.' ),
);

$ae_gal_raw = trim( (string) get_post_meta( $ae_post_id, '_ae_gallery_ids', true ) );
$ae_gallery = array();
if ( '' !== $ae_gal_raw ) {
	foreach ( array_filter( array_map( 'absint', explode( ',', $ae_gal_raw ) ) ) as $ae_gid ) {
		$ae_gurl = wp_get_attachment_image_url( $ae_gid, 'large' );
		if ( $ae_gurl ) {
			$ae_gcap      = wp_get_attachment_caption( $ae_gid );
			$ae_gallery[] = array(
				'src' => $ae_gurl,
				'cap' => $ae_gcap ? $ae_gcap : get_the_title( $ae_gid ),
			);
		}
	}
}
if ( empty( $ae_gallery ) ) {
	$ae_gallery = array(
		array( 'src' => $ae_hero_bg, 'cap' => $ae_title . ' — Main View' ),
		array( 'src' => $ae_img_uri . 'brahmaputra.jpg', 'cap' => 'Nearby Brahmaputra Riverfront' ),
		array( 'src' => $ae_img_uri . 'kalakshetra.jpg', 'cap' => 'Assam Cultural & Architectural Heritage' ),
	);
}

$ae_reach_air   = trim( (string) get_post_meta( $ae_post_id, '_ae_reach_air', true ) );
$ae_reach_train = trim( (string) get_post_meta( $ae_post_id, '_ae_reach_train', true ) );
$ae_reach_road  = trim( (string) get_post_meta( $ae_post_id, '_ae_reach_road', true ) );
if ( '' === $ae_reach_air ) {
	$ae_reach_air = __( 'Lokpriya Gopinath Bordoloi International Airport (GAU) connects directly with major Indian cities.', 'assam-explorer' );
}
if ( '' === $ae_reach_train ) {
	$ae_reach_train = __( 'Accessible via Guwahati Junction (GHY) and Kamakhya Junction (KYQ) railway stations.', 'assam-explorer' );
}
if ( '' === $ae_reach_road ) {
	$ae_reach_road = __( 'Easily reachable by private cab, ASTC buses, and city auto-rickshaws via well-paved highways.', 'assam-explorer' );
}

$ae_faqs_list = get_post_meta( $ae_post_id, '_ae_faqs_list', true );
$ae_faq_items = ( is_array( $ae_faqs_list ) && ! empty( $ae_faqs_list ) ) ? $ae_faqs_list : array(
	array(
		'q' => sprintf( __( 'What is the best time to visit %s?', 'assam-explorer' ), $ae_title ),
		'a' => __( 'October to April offers the most pleasant weather for sightseeing, photography, and outdoor exploration.', 'assam-explorer' ),
	),
	array(
		'q' => __( 'Can Assam Explorer arrange private cab and guide for this visit?', 'assam-explorer' ),
		'a' => __( 'Yes, we provide sanitized private AC cabs, experienced local drivers, and curated half-day or full-day sightseeing tours.', 'assam-explorer' ),
	),
);
?>

<main id="primary" class="site-main ae-attr-page">

	<!-- 1. Hero Banner -->
	<section class="ae-attr-hero" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.86) 0%, rgba(15, 23, 42, 0.62) 55%, rgba(15, 23, 42, 0.84) 100%), url('<?php echo esc_url( $ae_hero_bg ); ?>');">
		<div class="ae-container ae-attr-hero__inner">
			<h1 class="ae-attr-hero__title"><?php echo esc_html( $ae_title ); ?></h1>
			<p class="ae-attr-hero__subtitle"><?php echo esc_html( $ae_excerpt ); ?></p>

			<div class="ae-attr-hero__actions">
				<a href="#ae-attr-inquiry" class="ae-btn ae-btn-primary"><?php esc_html_e( 'Plan Your Visit', 'assam-explorer' ); ?> &rarr;</a>
				<a href="#ae-attr-gallery" class="ae-btn ae-btn-outline"><?php esc_html_e( 'View Photos', 'assam-explorer' ); ?></a>
			</div>
		</div>
	</section>

	<!-- 2. 2-Column Main Attraction Details + Sticky Visit Planner -->
	<section class="ae-section ae-attr-body">
		<div class="ae-container">
			<div class="ae-attr-layout">

				<!-- Left Main Column -->
				<div class="ae-attr-main">

					<!-- About Attraction -->
					<div class="ae-attr-block">
						<span class="ae-eyebrow"><?php esc_html_e( 'ATTRACTION GUIDE', 'assam-explorer' ); ?></span>
						<h2 class="ae-attr-heading"><?php echo esc_html( sprintf( __( 'About %s', 'assam-explorer' ), $ae_title ) ); ?></h2>
						<div class="ae-attr-prose">
							<?php echo wp_kses_post( $ae_content_html ); ?>
						</div>

						<h3 class="ae-attr-subheading"><?php esc_html_e( 'Key Highlights', 'assam-explorer' ); ?></h3>
						<div class="ae-attr-highlights">
							<?php foreach ( $ae_highlights as $ae_hl ) : ?>
								<div class="ae-attr-highlight-item">
									<span class="ae-attr-highlight-icon" aria-hidden="true"><i class="fa-solid fa-circle-chevron-right"></i></span>
									<p class="ae-attr-highlight-line"><strong><?php echo esc_html( $ae_hl['title'] ); ?>:</strong> <?php echo esc_html( $ae_hl['desc'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- Photo Gallery -->
					<div id="ae-attr-gallery" class="ae-attr-block">
						<span class="ae-eyebrow"><?php esc_html_e( 'PHOTO GALLERY', 'assam-explorer' ); ?></span>
						<h2 class="ae-attr-heading"><?php echo esc_html( sprintf( __( '%s in Pictures', 'assam-explorer' ), $ae_title ) ); ?></h2>
						<div class="ae-attr-gallery">
							<?php foreach ( $ae_gallery as $ae_g_idx => $ae_g_img ) : ?>
								<button type="button" class="ae-gallery-item" data-src="<?php echo esc_url( $ae_g_img['src'] ); ?>" data-caption="<?php echo esc_attr( $ae_g_img['cap'] ); ?>" data-index="<?php echo esc_attr( $ae_g_idx ); ?>" aria-label="<?php echo esc_attr( $ae_g_img['cap'] ); ?>">
									<img src="<?php echo esc_url( $ae_g_img['src'] ); ?>" alt="<?php echo esc_attr( $ae_g_img['cap'] ); ?>" loading="lazy">
									<span class="ae-gallery-item__zoom" aria-hidden="true">&#128269;</span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- How to Reach -->
					<div class="ae-attr-block">
						<span class="ae-eyebrow"><?php esc_html_e( 'CONNECTIVITY', 'assam-explorer' ); ?></span>
						<h2 class="ae-attr-heading"><?php echo esc_html( sprintf( __( 'How to Reach %s', 'assam-explorer' ), $ae_title ) ); ?></h2>
						<div class="ae-attr-reach">
							<div class="ae-attr-reach-card">
								<span class="ae-attr-reach-icon" aria-hidden="true"><i class="fa-solid fa-plane-departure"></i></span>
								<h3><?php esc_html_e( 'By Air', 'assam-explorer' ); ?></h3>
								<p><?php echo esc_html( $ae_reach_air ); ?></p>
							</div>
							<div class="ae-attr-reach-card">
								<span class="ae-attr-reach-icon" aria-hidden="true"><i class="fa-solid fa-train"></i></span>
								<h3><?php esc_html_e( 'By Train', 'assam-explorer' ); ?></h3>
								<p><?php echo esc_html( $ae_reach_train ); ?></p>
							</div>
							<div class="ae-attr-reach-card">
								<span class="ae-attr-reach-icon" aria-hidden="true"><i class="fa-solid fa-car"></i></span>
								<h3><?php esc_html_e( 'By Road', 'assam-explorer' ); ?></h3>
								<p><?php echo esc_html( $ae_reach_road ); ?></p>
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>
	</section>

	<!-- 3. Full-Width Visit Inquiry Form (Same as Single Destination Page) -->
	<section class="ae-section ae-attr-inquiry-section" aria-label="<?php esc_attr_e( 'Visit Inquiry', 'assam-explorer' ); ?>">
		<div class="ae-container">
			<div class="ae-section-head ae-text-center" style="text-align: center; max-width: 680px; margin: 0 auto 36px;">
				<span class="ae-eyebrow"><?php esc_html_e( 'CUSTOM ITINERARY', 'assam-explorer' ); ?></span>
				<h2 class="ae-section-title"><?php echo esc_html( sprintf( __( 'Plan Your %s Visit', 'assam-explorer' ), $ae_title ) ); ?></h2>
				<p class="ae-section-sub"><?php esc_html_e( 'Get a personalized visit plan with private cab transfers and local guide quotes within 2 hours.', 'assam-explorer' ); ?></p>
			</div>

			<div id="ae-attr-inquiry" class="ae-attr-quote-card ae-attr-quote-card--full">
				<form class="ae-attr-quote-form" id="ae-attr-quote-form" action="#ae-attr-inquiry" method="post">
					<input type="hidden" name="attraction" value="<?php echo esc_attr( $ae_title ); ?>">

					<!-- 1st Row: Date, No. of People, Kids, Regions/Destinations -->
					<div class="ae-attr-field-row ae-attr-field-row--4">
						<div class="ae-attr-field">
							<label for="ae-attr-date"><?php esc_html_e( 'Date', 'assam-explorer' ); ?></label>
							<input type="date" id="ae-attr-date" name="visit_date" required>
						</div>

						<div class="ae-attr-field">
							<label for="ae-attr-people"><?php esc_html_e( 'No. of People', 'assam-explorer' ); ?></label>
							<select id="ae-attr-people" name="people">
								<option value="1">1</option>
								<option value="2" selected>2</option>
								<option value="3">3</option>
								<option value="4">4</option>
								<option value="5">5</option>
								<option value="6+">6+</option>
							</select>
						</div>

						<div class="ae-attr-field">
							<label for="ae-attr-kids"><?php esc_html_e( 'Kids', 'assam-explorer' ); ?></label>
							<select id="ae-attr-kids" name="kids">
								<option value="0" selected>0</option>
								<option value="1">1</option>
								<option value="2">2</option>
								<option value="3">3</option>
								<option value="4+">4+</option>
							</select>
						</div>

						<div class="ae-attr-field">
							<label for="ae-attr-region"><?php esc_html_e( 'Regions/Destinations', 'assam-explorer' ); ?></label>
							<select id="ae-attr-region" name="region">
								<?php
								$ae_regions = array( 'Assam', 'Arunachal Pradesh', 'Meghalaya', 'Nagaland', 'Manipur', 'Tripura', 'Mizoram', 'Sikkim & North Bengal' );
								foreach ( $ae_regions as $ae_region ) :
									?>
									<option value="<?php echo esc_attr( $ae_region ); ?>"><?php echo esc_html( $ae_region ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<!-- 2nd Row: Your name, Email, Country, Phone No. -->
					<div class="ae-attr-field-row ae-attr-field-row--4">
						<div class="ae-attr-field">
							<label for="ae-attr-name"><?php esc_html_e( 'Your name', 'assam-explorer' ); ?></label>
							<input type="text" id="ae-attr-name" name="name" placeholder="<?php esc_attr_e( 'Your name', 'assam-explorer' ); ?>" required>
						</div>

						<div class="ae-attr-field">
							<label for="ae-attr-email"><?php esc_html_e( 'Email', 'assam-explorer' ); ?></label>
							<input type="email" id="ae-attr-email" name="email" placeholder="<?php esc_attr_e( 'Email', 'assam-explorer' ); ?>" required>
						</div>

						<div class="ae-attr-field">
							<label for="ae-attr-country"><?php esc_html_e( 'Country', 'assam-explorer' ); ?></label>
							<select id="ae-attr-country" name="country">
								<option value="India" selected><?php esc_html_e( 'India', 'assam-explorer' ); ?></option>
								<option value="United States"><?php esc_html_e( 'United States', 'assam-explorer' ); ?></option>
								<option value="United Kingdom"><?php esc_html_e( 'United Kingdom', 'assam-explorer' ); ?></option>
								<option value="Australia"><?php esc_html_e( 'Australia', 'assam-explorer' ); ?></option>
								<option value="Canada"><?php esc_html_e( 'Canada', 'assam-explorer' ); ?></option>
								<option value="Other"><?php esc_html_e( 'Other', 'assam-explorer' ); ?></option>
							</select>
						</div>

						<div class="ae-attr-field">
							<label for="ae-attr-phone"><?php esc_html_e( 'Phone No.', 'assam-explorer' ); ?></label>
							<input type="tel" id="ae-attr-phone" name="phone" placeholder="<?php esc_attr_e( 'Phone No.', 'assam-explorer' ); ?>" required>
						</div>
					</div>

					<!-- 4th Row: Describe Requirements & Travel Plan -->
					<div class="ae-attr-field">
						<label for="ae-attr-plan"><?php esc_html_e( 'Describe Requirements & Travel Plan', 'assam-explorer' ); ?></label>
						<textarea id="ae-attr-plan" name="requirements" rows="3" placeholder="<?php esc_attr_e( 'Describe Requirements & Travel Plan', 'assam-explorer' ); ?>"></textarea>
					</div>

					<button type="submit" class="ae-btn ae-btn-primary ae-attr-submit"><?php esc_html_e( 'Get Free Quote', 'assam-explorer' ); ?> &rarr;</button>
				</form>
			</div>
		</div>
	</section>

	<!-- 4. Full-Width Sticky CTA Banner -->
	<section class="ae-cta-banner ae-cta-full" aria-labelledby="ae-cta-heading" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.88) 0%, rgba(30, 41, 59, 0.78) 100%), url('<?php echo esc_url( $ae_img_uri . 'jorhat.jpg' ); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
		<div class="ae-container ae-cta-inner">
			<div class="ae-cta-text">
				<span class="ae-hero-badge" style="margin-bottom: 14px;">Tailored Assam Experiences</span>
				<h2 id="ae-cta-heading" class="ae-cta-title">Start Planning Your Assam<br>Trip Today</h2>
				<p class="ae-cta-subtitle">Get a custom itinerary tailored to your travel dates, budget, and interests from our local Assam experts.</p>
			</div>
			<div class="ae-cta-actions">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="ae-btn ae-btn-primary">Plan Your Trip &rarr;</a>
				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-btn ae-btn-outline">Browse Packages</a>
			</div>
		</div>
	</section>

	<!-- 5. 2-Column FAQ Accordion + Schema -->
	<section class="ae-section ae-section-light ae-faq" aria-labelledby="ae-faq-heading">
		<div class="ae-container">
			<div class="ae-section-head ae-text-center" style="text-align: center; max-width: 680px; margin: 0 auto 40px;">
				<span class="ae-eyebrow">TRAVEL HELP</span>
				<h2 id="ae-faq-heading" class="ae-section-title">Frequently Asked Questions</h2>
				<p class="ae-section-sub">Quick answers to common questions about timings, entry passes, and guided visits.</p>
			</div>

			<div class="ae-faq-grid">
				<div class="ae-faq-list">
					<?php foreach ( $ae_faq_items as $ae_f_idx => $ae_f_item ) :
						$ae_f_open = ( 0 === $ae_f_idx );
						?>
						<div class="ae-faq-item <?php echo $ae_f_open ? 'active' : ''; ?>">
							<button type="button" class="ae-faq-question <?php echo $ae_f_open ? 'active' : ''; ?>" aria-expanded="<?php echo $ae_f_open ? 'true' : 'false'; ?>">
								<span><?php echo esc_html( $ae_f_item['q'] ); ?></span>
								<span class="ae-faq-icon" aria-hidden="true">+</span>
							</button>
							<div class="ae-faq-answer <?php echo $ae_f_open ? 'active' : ''; ?>">
								<?php echo wp_kses_post( wpautop( $ae_f_item['a'] ) ); ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="ae-faq-media">
					<img src="<?php echo esc_url( $ae_img_uri . 'about.jpg' ); ?>" alt="Scenic Assam travel landscape" loading="lazy">
				</div>
			</div>

			<?php
			$ae_faq_schema_entities = array();
			foreach ( $ae_faq_items as $ae_s_item ) {
				if ( '' === trim( $ae_s_item['q'] ) || '' === trim( $ae_s_item['a'] ) ) {
					continue;
				}
				$ae_faq_schema_entities[] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $ae_s_item['q'] ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => wp_strip_all_tags( $ae_s_item['a'] ),
					),
				);
			}
			if ( ! empty( $ae_faq_schema_entities ) ) :
				?>
				<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ae_faq_schema_entities ) ); ?></script>
			<?php endif; ?>
		</div>
	</section>

</main>

<!-- Gallery Lightbox Modal -->
<div id="ae-lightbox" class="ae-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Photo Lightbox', 'assam-explorer' ); ?>" hidden>
	<button type="button" class="ae-lightbox__close" aria-label="<?php esc_attr_e( 'Close lightbox', 'assam-explorer' ); ?>">&times;</button>
	<button type="button" class="ae-lightbox__nav ae-lightbox__prev" aria-label="<?php esc_attr_e( 'Previous photo', 'assam-explorer' ); ?>">&larr;</button>
	<figure class="ae-lightbox__figure">
		<img src="" alt="" class="ae-lightbox__img">
		<figcaption class="ae-lightbox__caption"></figcaption>
	</figure>
	<button type="button" class="ae-lightbox__nav ae-lightbox__next" aria-label="<?php esc_attr_e( 'Next photo', 'assam-explorer' ); ?>">&rarr;</button>
</div>

<?php
get_footer();
