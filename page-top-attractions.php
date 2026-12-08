<?php
/**
 * Template Name: Top Attractions
 *
 * Custom All Top Attractions page template for Assam Explorer.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ae_img_uri = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="site-main ae-destinations-page">

	<!-- 1. Hero Banner -->
	<section class="ae-dest-hero" aria-label="<?php esc_attr_e( 'Top Attractions Hero', 'assam-explorer' ); ?>" style="background-image: url('<?php echo esc_url( $ae_img_uri . 'brahmaputra.jpg' ); ?>');">
		<div class="ae-dest-hero__overlay"></div>
		<div class="ae-container ae-dest-hero__inner">
			<span class="ae-hero-badge"><?php esc_html_e( 'Assam Must-See Landmarks', 'assam-explorer' ); ?></span>
			<h1 class="ae-dest-hero__title"><?php esc_html_e( 'Discover Top Attractions &amp; Landmarks Across Assam', 'assam-explorer' ); ?></h1>
			<p class="ae-dest-hero__subtitle"><?php esc_html_e( 'Explore ancient hilltop temples, UNESCO wildlife sanctuaries, Ahom-era royal monuments, and vibrant cultural hubs across Assam.', 'assam-explorer' ); ?></p>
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

	<!-- 2. All Top Attractions Grid -->
	<section class="ae-section ae-dest-catalog" aria-labelledby="ae-attr-catalog-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow"><?php esc_html_e( 'Must-Visit Experiences', 'assam-explorer' ); ?></span>
				<h2 id="ae-attr-catalog-heading" class="ae-section-title"><?php esc_html_e( 'Top Attractions Across Assam', 'assam-explorer' ); ?></h2>
				<p class="ae-section-subtitle"><?php esc_html_e( 'Filter by interest to discover Assam’s iconic temples, wildlife reserves, river cruises, and cultural landmarks.', 'assam-explorer' ); ?></p>
			</div>

			<div class="ae-dest-filters" role="group" aria-label="<?php esc_attr_e( 'Filter attractions by category', 'assam-explorer' ); ?>">
				<button type="button" class="ae-dest-filter-btn active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All Attractions', 'assam-explorer' ); ?></button>
				<button type="button" class="ae-dest-filter-btn" data-filter="heritage" aria-pressed="false"><?php esc_html_e( 'Temples & Heritage', 'assam-explorer' ); ?></button>
				<button type="button" class="ae-dest-filter-btn" data-filter="wildlife" aria-pressed="false"><?php esc_html_e( 'Wildlife & Nature', 'assam-explorer' ); ?></button>
				<button type="button" class="ae-dest-filter-btn" data-filter="tea-river" aria-pressed="false"><?php esc_html_e( 'River & Tea Trails', 'assam-explorer' ); ?></button>
				<button type="button" class="ae-dest-filter-btn" data-filter="culture" aria-pressed="false"><?php esc_html_e( 'Museums & Culture', 'assam-explorer' ); ?></button>
			</div>

			<?php
			$ae_attractions_list = array(
				array(
					'title'    => 'Kamakhya Temple',
					'cat'      => 'heritage',
					'cat_lbl'  => 'Temples & Heritage',
					'season'   => 'Oct – Apr',
					'image'    => 'kamrup.jpg',
					'desc'     => 'One of India’s most revered Shakti Peethas atop Nilachal Hill, offering panoramic views of Guwahati and the Brahmaputra.',
					'timing'   => '5:30 AM – 5:30 PM',
					'location' => 'Guwahati',
					'dest'     => 'kamrup-metropolitan',
				),
				array(
					'title'    => 'Brahmaputra River Cruise',
					'cat'      => 'tea-river',
					'cat_lbl'  => 'River & Tea Trails',
					'season'   => 'Oct – Apr',
					'image'    => 'brahmaputra.jpg',
					'desc'     => 'Sail across the mighty Brahmaputra at sunset with live folk performances, river-island views, and Assamese dinner.',
					'timing'   => '4:30 PM – 8:30 PM',
					'location' => 'Guwahati',
					'dest'     => 'kamrup-metropolitan',
				),
				array(
					'title'    => 'Srimanta Sankardev Kalakshetra',
					'cat'      => 'culture',
					'cat_lbl'  => 'Museums & Culture',
					'season'   => 'Year-Round',
					'image'    => 'kalakshetra.jpg',
					'desc'     => 'Assam’s premier cultural complex showcasing Sattriya dance, traditional masks, heritage villages, and art galleries.',
					'timing'   => '10:00 AM – 8:00 PM',
					'location' => 'Guwahati',
					'dest'     => 'kamrup-metropolitan',
				),
				array(
					'title'    => 'Assam State Museum',
					'cat'      => 'culture',
					'cat_lbl'  => 'Museums & Culture',
					'season'   => 'Year-Round',
					'image'    => 'museum.jpg',
					'desc'     => 'Explore rare stone sculptures, Ahom-era royal artifacts, tribal textiles, and ancient Assamese manuscripts.',
					'timing'   => '10:00 AM – 5:00 PM',
					'location' => 'Guwahati',
					'dest'     => 'kamrup-metropolitan',
				),
				array(
					'title'    => 'Kaziranga National Park',
					'cat'      => 'wildlife',
					'cat_lbl'  => 'Wildlife & Nature',
					'season'   => 'Nov – Apr',
					'image'    => 'about.jpg',
					'desc'     => 'UNESCO World Heritage Site famous for the largest population of Indian one-horned rhinoceros and thrilling jeep safaris.',
					'timing'   => '5:30 AM – 4:00 PM',
					'location' => 'Kaziranga',
					'dest'     => 'kaziranga',
				),
				array(
					'title'    => 'Pobitora Wildlife Sanctuary',
					'cat'      => 'wildlife',
					'cat_lbl'  => 'Wildlife & Nature',
					'season'   => 'Nov – Apr',
					'image'    => 'kamrup.jpg',
					'desc'     => 'Known as Mini Kaziranga, offering high-density one-horned rhino sightings just a short drive from Guwahati.',
					'timing'   => '6:00 AM – 3:30 PM',
					'location' => 'Morigaon',
					'dest'     => 'kaziranga',
				),
				array(
					'title'    => 'Majuli River Island & Satras',
					'cat'      => 'tea-river',
					'cat_lbl'  => 'River & Tea Trails',
					'season'   => 'Oct – Mar',
					'image'    => 'brahmaputra.jpg',
					'desc'     => 'The world’s largest river island, home to 16th-century Neo-Vaishnavite Satras, Samaguri mask-making, and bamboo cottages.',
					'timing'   => '6:00 AM – 6:00 PM',
					'location' => 'Majuli',
					'dest'     => 'majuli',
				),
				array(
					'title'    => 'Rang Ghar & Talatal Ghar',
					'cat'      => 'heritage',
					'cat_lbl'  => 'Temples & Heritage',
					'season'   => 'Oct – Mar',
					'image'    => 'kalakshetra.jpg',
					'desc'     => 'Asia’s oldest surviving amphitheatre and multi-storeyed Ahom royal palace showcasing 600 years of Assam history.',
					'timing'   => '9:00 AM – 5:00 PM',
					'location' => 'Sivasagar',
					'dest'     => 'sivasagar',
				),
				array(
					'title'    => 'Tocklai Tea Estate & Gibbon Sanctuary',
					'cat'      => 'tea-river',
					'cat_lbl'  => 'River & Tea Trails',
					'season'   => 'Oct – Mar',
					'image'    => 'jorhat.jpg',
					'desc'     => 'Walk through the world’s oldest tea research institute and spot India’s only ape species at Hoollongapar Sanctuary.',
					'timing'   => '6:00 AM – 4:00 PM',
					'location' => 'Jorhat',
					'dest'     => 'jorhat',
				),
			);
			?>

			<div class="ae-dest-grid">
				<?php foreach ( $ae_attractions_list as $ae_attr ) : ?>
					<article class="ae-dest-card" data-category="<?php echo esc_attr( $ae_attr['cat'] ); ?>">
						<div class="ae-dest-card__media">
							<img src="<?php echo esc_url( $ae_img_uri . $ae_attr['image'] ); ?>" alt="<?php echo esc_attr( $ae_attr['title'] ); ?>" loading="lazy">
							<span class="ae-dest-card__badge"><?php echo esc_html( $ae_attr['cat_lbl'] ); ?></span>
							<span class="ae-dest-card__season"><?php echo esc_html( $ae_attr['season'] ); ?></span>
						</div>
						<div class="ae-dest-card__body">
							<h3><?php echo esc_html( $ae_attr['title'] ); ?></h3>
							<p><?php echo esc_html( $ae_attr['desc'] ); ?></p>
							<div class="ae-dest-card__meta">
								<span><?php echo esc_html( $ae_attr['timing'] ); ?></span>
								<span><?php echo esc_html( $ae_attr['location'] ); ?></span>
							</div>
							<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( $ae_attr['dest'] ) ); ?>" class="ae-card-cta"><?php esc_html_e( 'Explore Destination', 'assam-explorer' ); ?> &rarr;</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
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
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="ae-btn ae-btn-primary">Plan Your Trip &rarr;</a>
				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-btn ae-btn-outline">Browse Packages</a>
			</div>
		</div>
	</section>

	<!-- 4. 2-Column FAQ Accordion -->
	<section class="ae-section ae-section-light ae-faq" aria-labelledby="ae-faq-heading">
		<div class="ae-container">
			<div class="ae-section-head">
				<span class="ae-eyebrow">TRAVEL HELP</span>
				<h2 id="ae-faq-heading" class="ae-section-title">Frequently Asked Questions</h2>
				<p class="ae-section-sub">Quick answers to common questions about Assam attractions, safari timings, permits, and guided tours.</p>
			</div>

			<div class="ae-faq-grid">
				<div class="ae-faq-list">
					<div class="ae-faq-item active">
						<button type="button" class="ae-faq-question active" aria-expanded="true">
							<span>Which are the top must-visit attractions in Assam?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer active">
							<p>Kamakhya Temple, Kaziranga National Park, Majuli River Island, Sivasagar’s Rang Ghar &amp; Talatal Ghar, Srimanta Sankardev Kalakshetra, and the Brahmaputra River Cruise are Assam’s most iconic attractions.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>When are Kaziranga and Pobitora open for safaris?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>Both Kaziranga National Park and Pobitora Wildlife Sanctuary are open to visitors from November to April each year, with peak wildlife sightings between December and March.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>Can I cover Guwahati attractions in a single day?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>Yes, a well-planned full-day Guwahati tour easily covers Kamakhya Temple in the morning, Assam State Museum and Kalakshetra in the afternoon, and a sunset Brahmaputra River Cruise in the evening.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>Do you arrange entry tickets, ferry passes, and safari permits?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>Yes! Assam Explorer handles all Kaziranga/Pobitora safari permits, Majuli ferry tickets, local guides, and private AC cabs end-to-end.</p>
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
