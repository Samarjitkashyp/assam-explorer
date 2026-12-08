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
