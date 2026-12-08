<?php
/**
 * Template Name: Destinations
 *
 * Custom Destinations showcase page template for Assam Explorer.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ae_img_uri = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="site-main ae-dest-page">

	<!-- 1. Hero Banner -->
	<section class="ae-dest-hero" style="background-image: url('<?php echo esc_url( $ae_img_uri . 'brahmaputra.jpg' ); ?>');">
		<div class="ae-dest-hero__overlay"></div>
		<div class="ae-container ae-dest-hero__inner">
			<span class="ae-eyebrow ae-dest-hero__eyebrow">ASSAM &amp; NORTHEAST TRAVEL GUIDE</span>
			<h1 class="ae-dest-hero__title">Explore Assam &ndash; Best Places To Visit &amp; Travel Guide</h1>
			<p class="ae-dest-hero__subtitle">Discover sacred river islands, UNESCO wildlife sanctuaries, colonial tea estates, and ancient Ahom heritage across Assam and Northeast India.</p>
		</div>
	</section>

	<!-- Quick Info Strip -->
	<section class="ae-dest-quickbar-section" aria-label="Assam Travel Quick Info">
		<div class="ae-container">
			<div class="ae-dest-quickbar">
				<div class="ae-dest-quickbar__item">
					<span class="ae-dest-quickbar__label">Best Time</span>
					<strong class="ae-dest-quickbar__value">Oct &ndash; Mar</strong>
				</div>
				<div class="ae-dest-quickbar__item">
					<span class="ae-dest-quickbar__label">Budget</span>
					<strong class="ae-dest-quickbar__value">From &#8377;8,500</strong>
				</div>
				<div class="ae-dest-quickbar__item">
					<span class="ae-dest-quickbar__label">Ideal Stay</span>
					<strong class="ae-dest-quickbar__value">3&ndash;5 Days</strong>
				</div>
				<div class="ae-dest-quickbar__item">
					<span class="ae-dest-quickbar__label">Region</span>
					<strong class="ae-dest-quickbar__value">Assam &amp; Northeast</strong>
				</div>
			</div>
		</div>
	</section>

	<!-- 2. All Destinations Section -->
	<section class="ae-section ae-dest-catalog" aria-labelledby="ae-dest-catalog-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow">Curated Destinations</span>
				<h2 id="ae-dest-catalog-heading" class="ae-section-title">Top Destinations Across Assam</h2>
				<p class="ae-section-subtitle">Filter by travel style to explore Assam&rsquo;s spiritual landmarks, heritage towns, tea valleys, and wildlife reserves.</p>
			</div>

			<div class="ae-dest-filters" role="group" aria-label="Filter destinations by category">
				<button type="button" class="ae-dest-filter-btn active" data-filter="all" aria-pressed="true">All Destinations</button>
				<button type="button" class="ae-dest-filter-btn" data-filter="heritage" aria-pressed="false">Heritage &amp; Temples</button>
				<button type="button" class="ae-dest-filter-btn" data-filter="tea-river" aria-pressed="false">Tea &amp; River Islands</button>
				<button type="button" class="ae-dest-filter-btn" data-filter="wildlife" aria-pressed="false">Wildlife &amp; Nature</button>
			</div>

			<div class="ae-dest-grid">
				<!-- 1) Kamrup Metropolitan (Guwahati) -->
				<article class="ae-dest-card" data-category="heritage">
					<div class="ae-dest-card__media">
						<img src="<?php echo esc_url( $ae_img_uri . 'kamrup.jpg' ); ?>" alt="Kamrup Metropolitan Guwahati skyline and Kamakhya Temple hills" loading="lazy">
						<span class="ae-dest-card__badge">Heritage &amp; Temples</span>
						<span class="ae-dest-card__season">Oct &ndash; Apr</span>
					</div>
					<div class="ae-dest-card__body">
						<h3>Kamrup Metropolitan (Guwahati)</h3>
						<p>Gateway to Northeast India, home to the sacred Kamakhya Temple, Umananda river island, and sunset Brahmaputra cruises.</p>
						<div class="ae-dest-card__meta">
							<span>2&ndash;3 Days</span>
							<span>From &#8377;8,500</span>
						</div>
						<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( 'kamrup-metropolitan' ) ); ?>" class="ae-card-cta">Explore Guide &rarr;</a>
					</div>
				</article>

				<!-- 2) Kamrup (Rural) – Chandubi & Hajo -->
				<article class="ae-dest-card" data-category="wildlife">
					<div class="ae-dest-card__media">
						<img src="<?php echo esc_url( $ae_img_uri . 'about.jpg' ); ?>" alt="Kamrup Rural Chandubi Lake and scenic Hajo hills" loading="lazy">
						<span class="ae-dest-card__badge">Wildlife &amp; Nature</span>
						<span class="ae-dest-card__season">Nov &ndash; Mar</span>
					</div>
					<div class="ae-dest-card__body">
						<h3>Kamrup (Rural) &ndash; Chandubi &amp; Hajo</h3>
						<p>Explore tranquil Chandubi Lake surrounded by lush forests, Sualkuchi&rsquo;s silk-weaving villages, and multi-faith shrines at Hajo.</p>
						<div class="ae-dest-card__meta">
							<span>1&ndash;2 Days</span>
							<span>From &#8377;8,500</span>
						</div>
						<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( 'kamrup-rural' ) ); ?>" class="ae-card-cta">Explore Guide &rarr;</a>
					</div>
				</article>

				<!-- 3) Jorhat – Tea Gardens & Heritage -->
				<article class="ae-dest-card" data-category="tea-river">
					<div class="ae-dest-card__media">
						<img src="<?php echo esc_url( $ae_img_uri . 'jorhat.jpg' ); ?>" alt="Lush green tea gardens in Jorhat Assam" loading="lazy">
						<span class="ae-dest-card__badge">Tea &amp; River Islands</span>
						<span class="ae-dest-card__season">Oct &ndash; Mar</span>
					</div>
					<div class="ae-dest-card__body">
						<h3>Jorhat &ndash; Tea Gardens &amp; Heritage</h3>
						<p>Stroll through century-old tea estates, stay in colonial heritage bungalows, and visit the famed Tocklai Tea Research Institute.</p>
						<div class="ae-dest-card__meta">
							<span>2&ndash;3 Days</span>
							<span>From &#8377;11,500</span>
						</div>
						<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( 'jorhat' ) ); ?>" class="ae-card-cta">Explore Guide &rarr;</a>
					</div>
				</article>

				<!-- 4) Sivasagar – Ahom Kingdom Monuments -->
				<article class="ae-dest-card" data-category="heritage">
					<div class="ae-dest-card__media">
						<img src="<?php echo esc_url( $ae_img_uri . 'kalakshetra.jpg' ); ?>" alt="Ahom Kingdom architectural heritage in Sivasagar" loading="lazy">
						<span class="ae-dest-card__badge">Heritage &amp; Temples</span>
						<span class="ae-dest-card__season">Oct &ndash; Mar</span>
					</div>
					<div class="ae-dest-card__body">
						<h3>Sivasagar &ndash; Ahom Kingdom Monuments</h3>
						<p>Step back into 600 years of Ahom royal history at Rang Ghar, Talatal Ghar, Kareng Ghar, and the towering Sivadol temple.</p>
						<div class="ae-dest-card__meta">
							<span>2 Days</span>
							<span>From &#8377;10,500</span>
						</div>
						<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( 'sivasagar' ) ); ?>" class="ae-card-cta">Explore Guide &rarr;</a>
					</div>
				</article>

				<!-- 5) Majuli – World's Largest River Island -->
				<article class="ae-dest-card" data-category="tea-river">
					<div class="ae-dest-card__media">
						<img src="<?php echo esc_url( $ae_img_uri . 'brahmaputra.jpg' ); ?>" alt="Brahmaputra ferry crossing to Majuli River Island" loading="lazy">
						<span class="ae-dest-card__badge">Tea &amp; River Islands</span>
						<span class="ae-dest-card__season">Oct &ndash; Mar</span>
					</div>
					<div class="ae-dest-card__body">
						<h3>Majuli &ndash; World&rsquo;s Largest River Island</h3>
						<p>Cross the mighty Brahmaputra by ferry to experience Neo-Vaishnavite Satras, traditional mask-making, and serene bamboo cottages.</p>
						<div class="ae-dest-card__meta">
							<span>2&ndash;3 Days</span>
							<span>From &#8377;12,000</span>
						</div>
						<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( 'majuli' ) ); ?>" class="ae-card-cta">Explore Guide &rarr;</a>
					</div>
				</article>

				<!-- 6) Kaziranga & Pobitora Wildlife -->
				<article class="ae-dest-card" data-category="wildlife">
					<div class="ae-dest-card__media">
						<img src="<?php echo esc_url( $ae_img_uri . 'museum.jpg' ); ?>" alt="Kaziranga and Pobitora Wildlife Sanctuary Assam" loading="lazy">
						<span class="ae-dest-card__badge">Wildlife &amp; Nature</span>
						<span class="ae-dest-card__season">Nov &ndash; Apr</span>
					</div>
					<div class="ae-dest-card__body">
						<h3>Kaziranga &amp; Pobitora Wildlife</h3>
						<p>Embark on thrilling jeep and elephant safaris to spot the iconic one-horned rhinoceros, wild water buffalo, and migratory birds.</p>
						<div class="ae-dest-card__meta">
							<span>2&ndash;4 Days</span>
							<span>From &#8377;13,500</span>
						</div>
						<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( 'kaziranga' ) ); ?>" class="ae-card-cta">Explore Guide &rarr;</a>
					</div>
				</article>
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
