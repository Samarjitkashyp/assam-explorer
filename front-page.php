<?php
/**
 * Front Page Template for Assam Explorer
 *
 * @package Assam_Explorer
 */

get_header();

$ae_img_uri = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="site-main ae-homepage">

	<!-- 1. Hero Banner -->
	<section class="ae-hero" aria-label="<?php esc_attr_e( 'Hero Banner', 'assam-explorer' ); ?>" style="background-image: url('<?php echo esc_url( $ae_img_uri . 'brahmaputra.jpg' ); ?>');">
		<div class="ae-hero-overlay"></div>
		<div class="ae-container ae-hero-content">
			<span class="ae-hero-badge">Gateway to Northeast India</span>
			<h1 class="ae-hero-title">Explore The Best Destinations<br>&amp; Tour Packages In Assam</h1>
			<p class="ae-hero-subtitle">Discover misty tea gardens, sacred river islands, one-horned rhino sanctuaries, and timeless heritage crafted by local Assam travel specialists.</p>
			<div class="ae-hero-actions">
				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-btn ae-btn-primary">Explore Tour Packages</a>
				<a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>" class="ae-btn ae-btn-outline">View Destinations</a>
			</div>
		</div>
		<div class="ae-hero-stats-wrap">
			<div class="ae-container">
				<div class="ae-hero-stats" aria-label="<?php esc_attr_e( 'Key Highlights', 'assam-explorer' ); ?>">
					<div class="ae-stat-pill">
						<span class="ae-stat-icon" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</span>
						<div class="ae-stat-text">
							<strong>50+ Destinations</strong>
							<span>Curated across Assam</span>
						</div>
					</div>
					<div class="ae-stat-pill">
						<span class="ae-stat-icon" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						</span>
						<div class="ae-stat-text">
							<strong>100% Verified Stays</strong>
							<span>Tea bungalows &amp; lodges</span>
						</div>
					</div>
					<div class="ae-stat-pill">
						<span class="ae-stat-icon" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
						</span>
						<div class="ae-stat-text">
							<strong>24/7 Local Support</strong>
							<span>On-ground regional team</span>
						</div>
					</div>
					<div class="ae-stat-pill">
						<span class="ae-stat-icon" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
						</span>
						<div class="ae-stat-text">
							<strong>Custom Itineraries</strong>
							<span>Tailored to your pace</span>
						</div>
					</div>
				</div>
				</div>

		</div>
	</section>

	<!-- About Agency (Northeast India Specialists) -->
	<section class="ae-section ae-agency-intro" aria-labelledby="ae-agency-heading">
		<div class="ae-container">
			<div class="ae-agency-grid">
				<div class="ae-agency-content">
					<span class="ae-eyebrow">About Assam Explorer</span>
					<h2 id="ae-agency-heading" class="ae-section-title">Your Trusted Local Experts in Assam &amp; Northeast India</h2>
					<p class="ae-agency-desc">Born in the heart of Guwahati, Assam Explorer goes beyond standard tourist routes. We connect you with authentic tea-estate stays, ethical wildlife safaris, sacred river islands, and hidden Northeast trails backed by our own local drivers and regional guides.</p>
					<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="ae-btn ae-btn-primary">Discover Our Story &rarr;</a>
				</div>
				<div class="ae-agency-pillars">
					<div class="ae-pillar-card">
						<span class="ae-pillar-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
						</span>
						<div>
							<h3>Deep Northeast Roots</h3>
							<p>First-hand local knowledge of Assam, Meghalaya, and Arunachal routes, permits, and seasons.</p>
						</div>
					</div>
					<div class="ae-pillar-card">
						<span class="ae-pillar-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						</span>
						<div>
							<h3>Verified Stays &amp; Fleet</h3>
							<p>Handpicked heritage bungalows, boutique resorts, and sanitized private vehicles with hill-trained drivers.</p>
						</div>
					</div>
					<div class="ae-pillar-card">
						<span class="ae-pillar-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
						</span>
						<div>
							<h3>Transparent &amp; Flexible</h3>
							<p>100% customisable itineraries with clear pricing, zero hidden charges, and 24/7 Guwahati support.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 2. Popular Destinations (Bento Grid) -->
	<section class="ae-section ae-bento-destinations" aria-labelledby="ae-destinations-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow">Top Places</span>
				<h2 id="ae-destinations-heading" class="ae-section-title">Popular Destinations In Assam</h2>
				<p class="ae-section-subtitle">Explore iconic districts celebrated for sacred temples, heritage tea estates, cultural centers, and Brahmaputra riverfront charm.</p>
			</div>

			<div class="ae-bento-grid">
				<article class="ae-bento-card ae-bento-featured">
					<img src="<?php echo esc_url( $ae_img_uri . 'kamrup.jpg' ); ?>" alt="Kamrup Metropolitan and Kamakhya Temple in Guwahati" loading="lazy">
					<div class="ae-bento-overlay"></div>
					<div class="ae-bento-content">
						<span class="ae-bento-tag">Heritage &amp; Hills</span>
						<h3 class="ae-bento-title">Kamrup Metropolitan &amp; Kamakhya</h3>
						<p class="ae-bento-desc">Guwahati's spiritual heartland, ancient hilltop shrines, and vibrant Brahmaputra riverbanks.</p>
						<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( 'kamrup-metropolitan' ) ); ?>" class="ae-bento-link">Explore Destination &rarr;</a>
					</div>
				</article>

				<article class="ae-bento-card ae-bento-tall">
					<img src="<?php echo esc_url( $ae_img_uri . 'jorhat.jpg' ); ?>" alt="Jorhat and Majuli lush tea gardens" loading="lazy">
					<div class="ae-bento-overlay"></div>
					<div class="ae-bento-content">
						<span class="ae-bento-tag">Tea &amp; Culture</span>
						<h3 class="ae-bento-title">Jorhat &amp; Majuli Tea Trails</h3>
						<p class="ae-bento-desc">Sprawling heritage tea estates and ferry access to the world's largest river island.</p>
						<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( 'jorhat' ) ); ?>" class="ae-bento-link">Explore Destination &rarr;</a>
					</div>
				</article>

				<article class="ae-bento-card">
					<img src="<?php echo esc_url( $ae_img_uri . 'brahmaputra.jpg' ); ?>" alt="Brahmaputra Riverfront sunset view" loading="lazy">
					<div class="ae-bento-overlay"></div>
					<div class="ae-bento-content">
						<span class="ae-bento-tag">Riverfront</span>
						<h3 class="ae-bento-title">Brahmaputra Riverfront</h3>
						<p class="ae-bento-desc">Golden sunset cruises, island ferries, and serene riverside promenades.</p>
						<a href="<?php echo esc_url( home_url( '/attractions/brahmaputra-river-cruise/' ) ); ?>" class="ae-bento-link">Explore Riverfront &rarr;</a>
					</div>
				</article>

				<article class="ae-bento-card">
					<img src="<?php echo esc_url( $ae_img_uri . 'kalakshetra.jpg' ); ?>" alt="Srimanta Sankardev Kalakshetra cultural complex" loading="lazy">
					<div class="ae-bento-overlay"></div>
					<div class="ae-bento-content">
						<span class="ae-bento-tag">Living Arts</span>
						<h3 class="ae-bento-title">Srimanta Sankardev Kalakshetra</h3>
						<p class="ae-bento-desc">Assam's premier cultural hub showcasing traditional dance, music, and heritage.</p>
						<a href="<?php echo esc_url( home_url( '/attractions/srimanta-sankardev-kalakshetra/' ) ); ?>" class="ae-bento-link">Explore Heritage &rarr;</a>
					</div>
				</article>
				</div>

		</div>
	</section>


	<!-- 4. Why Travel With Us -->
	<section class="ae-section ae-why-us" aria-labelledby="ae-why-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow">Our Promise</span>
				<h2 id="ae-why-heading" class="ae-section-title">Why Travel With Assam Explorer?</h2>
				<p class="ae-section-subtitle">We combine deep regional knowledge with dependable hospitality to make every journey effortless and memorable.</p>
			</div>

			<div class="ae-grid ae-grid-4">
				<article class="ae-feature-card">
					<div class="ae-feature-icon" aria-hidden="true">
						<img src="<?php echo esc_url( $ae_img_uri . 'icon-destination.png' ); ?>" alt="" width="56" height="56" loading="lazy">
					</div>
					<h3 class="ae-feature-title">Carefully Curated Destinations</h3>
					<p class="ae-feature-desc">Every route is personally researched to highlight authentic Assamese culture, wildlife, and scenic landscapes.</p>
				</article>

				<article class="ae-feature-card">
					<div class="ae-feature-icon" aria-hidden="true">
						<img src="<?php echo esc_url( $ae_img_uri . 'icon-safety.png' ); ?>" alt="" width="56" height="56" loading="lazy">
					</div>
					<h3 class="ae-feature-title">Verified Hotels &amp; Stays</h3>
					<p class="ae-feature-desc">Stay at vetted eco-lodges, heritage tea bungalows, and comfortable hotels rated for cleanliness and safety.</p>
				</article>

				<article class="ae-feature-card">
					<div class="ae-feature-icon" aria-hidden="true">
						<img src="<?php echo esc_url( $ae_img_uri . 'icon-loan.png' ); ?>" alt="" width="56" height="56" loading="lazy">
					</div>
					<h3 class="ae-feature-title">Transparent Tour Pricing</h3>
					<p class="ae-feature-desc">Flexible, value-packed itineraries designed for solo travelers, couples, and families with zero hidden costs.</p>
				</article>

				<article class="ae-feature-card">
					<div class="ae-feature-icon" aria-hidden="true">
						<img src="<?php echo esc_url( $ae_img_uri . 'icon-guide.png' ); ?>" alt="" width="56" height="56" loading="lazy">
					</div>
					<h3 class="ae-feature-title">Local Travel Insights</h3>
					<p class="ae-feature-desc">Up-to-date guidance on safari seasons, permits, local cuisine, and festivals straight from Northeast insiders.</p>
				</article>
				</div>

		</div>
	</section>

	<!-- 5. Discover More Attractions -->
	<section class="ae-section ae-section-light ae-attractions" aria-labelledby="ae-attractions-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow">Must-Visit Experiences</span>
				<h2 id="ae-attractions-heading" class="ae-section-title">Discover More Attractions Across Assam</h2>
				<p class="ae-section-subtitle">Immerse yourself in river cruises, living cultural hubs, and centuries-old historical treasures.</p>
			</div>

			<div class="ae-grid ae-grid-3">
				<article class="ae-card">
					<div class="ae-card-media">
						<img src="<?php echo esc_url( $ae_img_uri . 'brahmaputra.jpg' ); ?>" alt="Brahmaputra River Cruise at sunset" loading="lazy">
						<span class="ae-card-badge">River Cruise</span>
						<span class="ae-card-rating">4.8 <span class="ae-star">&#9733;</span> (120+ Reviews)</span>
					</div>
					<div class="ae-card-body">
						<h3 class="ae-card-title">Brahmaputra River Cruise</h3>
						<p class="ae-card-desc">Sail across the mighty Brahmaputra at sunset with panoramic hill views, traditional folk performances, and riverside dining.</p>
						<a href="<?php echo esc_url( home_url( '/attractions/brahmaputra-river-cruise/' ) ); ?>" class="ae-card-cta">Read More &rarr;</a>
					</div>
				</article>

				<article class="ae-card">
					<div class="ae-card-media">
						<img src="<?php echo esc_url( $ae_img_uri . 'kalakshetra.jpg' ); ?>" alt="Srimanta Sankardev Kalakshetra" loading="lazy">
						<span class="ae-card-badge">Cultural Hub</span>
						<span class="ae-card-rating">4.9 <span class="ae-star">&#9733;</span> (210+ Reviews)</span>
					</div>
					<div class="ae-card-body">
						<h3 class="ae-card-title">Srimanta Sankardev Kalakshetra</h3>
						<p class="ae-card-desc">A premier cultural complex showcasing Assamese art, Sattriya dance, traditional music, and heritage museums in Guwahati.</p>
						<a href="<?php echo esc_url( home_url( '/attractions/srimanta-sankardev-kalakshetra/' ) ); ?>" class="ae-card-cta">Read More &rarr;</a>
					</div>
				</article>

				<article class="ae-card">
					<div class="ae-card-media">
						<img src="<?php echo esc_url( $ae_img_uri . 'museum.jpg' ); ?>" alt="Assam State Museum artifacts" loading="lazy">
						<span class="ae-card-badge">History</span>
						<span class="ae-card-rating">4.7 <span class="ae-star">&#9733;</span> (95+ Reviews)</span>
					</div>
					<div class="ae-card-body">
						<h3 class="ae-card-title">Assam State Museum</h3>
						<p class="ae-card-desc">Explore rare stone sculptures, Ahom-era royal artifacts, tribal crafts, and ancient manuscripts preserving Assam's storied past.</p>
						<a href="<?php echo esc_url( home_url( '/attractions/assam-state-museum/' ) ); ?>" class="ae-card-cta">Read More &rarr;</a>
					</div>
				</article>
			</div>

			<div class="ae-section-footer ae-text-center" style="margin-top: 40px;">
				<a href="<?php echo esc_url( home_url( '/all-top-attraction/' ) ); ?>" class="ae-btn ae-btn-primary">View More Attractions &rarr;</a>
				</div>

		</div>
	</section>

	<!-- 6. Best Assam Tour Packages -->
	<section class="ae-section ae-packages" aria-labelledby="ae-packages-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow">Curated Itineraries</span>
				<h2 id="ae-packages-heading" class="ae-section-title">Best Assam Tour Packages</h2>
				<p class="ae-section-subtitle">Handcrafted multi-day journeys across Assam's wildlife sanctuaries, tea valleys, and river islands.</p>
			</div>

			<div class="ae-grid ae-grid-3">
				<article class="ae-package-card">
					<div class="ae-package-media">
						<img src="<?php echo esc_url( $ae_img_uri . 'kamrup.jpg' ); ?>" alt="Guwahati and Pobitora Wildlife Tour" loading="lazy">
						<span class="ae-package-duration">2 Nights / 3 Days</span>
					</div>
					<div class="ae-package-body">
						<h3 class="ae-package-title">Guwahati &amp; Pobitora Wildlife Tour</h3>
						<p class="ae-package-desc">Experience thrilling jeep safaris in Pobitora Wildlife Sanctuary, Kamakhya Temple darshan, and an evening Brahmaputra cruise.</p>
						<div class="ae-package-meta">
							<span>Guwahati &bull; Pobitora</span>
							<span>Private Cab &amp; Stay</span>
						</div>
						<div class="ae-package-footer" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
							<div class="ae-package-price" style="font-weight:700;color:var(--ae-dark);font-size:1rem;">From ₹8,999 <span style="font-weight:400;font-size:0.8rem;color:var(--ae-text);">/ person</span></div>
							<a href="<?php echo esc_url( home_url( '/tour-packages/pobitora-wildlife-tour/' ) ); ?>" class="ae-btn ae-btn-primary">View Package</a>
						</div>
					</div>
				</article>

				<article class="ae-package-card">
					<div class="ae-package-media">
						<img src="<?php echo esc_url( $ae_img_uri . 'jorhat.jpg' ); ?>" alt="Jorhat Tea Estates and Majuli Heritage Tour" loading="lazy">
						<span class="ae-package-duration">5 Nights / 6 Days</span>
					</div>
					<div class="ae-package-body">
						<h3 class="ae-package-title">Upper Assam Tea &amp; Majuli Heritage</h3>
						<p class="ae-package-desc">Journey through Kaziranga's rhino habitats, Jorhat's colonial tea bungalows, and the Vaishnavite Satras of Majuli Island.</p>
						<div class="ae-package-meta">
							<span>Kaziranga &bull; Jorhat &bull; Majuli</span>
							<span>All Transfers</span>
						</div>
						<div class="ae-package-footer" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
							<div class="ae-package-price" style="font-weight:700;color:var(--ae-dark);font-size:1rem;">From ₹18,499 <span style="font-weight:400;font-size:0.8rem;color:var(--ae-text);">/ person</span></div>
							<a href="<?php echo esc_url( home_url( '/tour-packages/upper-assam-tea-majuli-tour/' ) ); ?>" class="ae-btn ae-btn-primary">View Package</a>
						</div>
					</div>
				</article>

				<article class="ae-package-card">
					<div class="ae-package-media">
						<img src="<?php echo esc_url( $ae_img_uri . 'about.jpg' ); ?>" alt="Assam Cultural and River Trail" loading="lazy">
						<span class="ae-package-duration">3 Nights / 4 Days</span>
					</div>
					<div class="ae-package-body">
						<h3 class="ae-package-title">Brahmaputra Cultural &amp; River Trail</h3>
						<p class="ae-package-desc">Discover Sualkuchi's silk-weaving villages, Srimanta Sankardev Kalakshetra, Assam State Museum, and scenic valley viewpoints.</p>
						<div class="ae-package-meta">
							<span>Guwahati &bull; Sualkuchi</span>
							<span>Guided Sightseeing</span>
						</div>
						<div class="ae-package-footer" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
							<div class="ae-package-price" style="font-weight:700;color:var(--ae-dark);font-size:1rem;">From ₹11,999 <span style="font-weight:400;font-size:0.8rem;color:var(--ae-text);">/ person</span></div>
							<a href="<?php echo esc_url( home_url( '/tour-packages/brahmaputra-cultural-trail/' ) ); ?>" class="ae-btn ae-btn-primary">View Package</a>
						</div>
					</div>
				</article>
				</div>

		</div>
	</section>

	<!-- 7. CTA Banner -->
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

	<!-- 8. FAQ Accordion -->
	<section class="ae-section ae-section-light ae-faq" aria-labelledby="ae-faq-heading">
		<div class="ae-container">
			<div class="ae-section-header ae-text-center">
				<span class="ae-eyebrow">Travel Help</span>
				<h2 id="ae-faq-heading" class="ae-section-title">Frequently Asked Questions About Assam Travel</h2>
				<p class="ae-section-subtitle">Quick answers to common questions about seasons, permits, connectivity, and custom tour bookings.</p>
			</div>

			<div class="ae-faq-grid">
				<div class="ae-faq-list">
					<div class="ae-faq-item active">
						<button type="button" class="ae-faq-question active" aria-expanded="true">
							<span>What is the best time to visit Assam?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer active">
							<p>The best time to visit Assam is from October to April when the weather is pleasant and wildlife sanctuaries like Kaziranga and Pobitora are open for safaris.</p>
						</div>
					</div>

				<div class="ae-faq-item">
					<button type="button" class="ae-faq-question" aria-expanded="false">
						<span>Do Indian or foreign travelers need a permit to visit Assam?</span>
						<span class="ae-faq-icon" aria-hidden="true">+</span>
					</button>
					<div class="ae-faq-answer">
						<p>No Inner Line Permit (ILP) is required to visit Assam for domestic or international tourists. However, nearby states like Arunachal Pradesh, Nagaland, and Mizoram require permits.</p>
					</div>
				</div>

				<div class="ae-faq-item">
					<button type="button" class="ae-faq-question" aria-expanded="false">
						<span>How can I reach Assam by air or train?</span>
						<span class="ae-faq-icon" aria-hidden="true">+</span>
					</button>
					<div class="ae-faq-answer">
						<p>Lokpriya Gopinath Bordoloi International Airport in Guwahati is the primary air hub with direct flights from major Indian cities. Guwahati, Jorhat, and Dibrugarh are also well connected by rail.</p>
					</div>
				</div>

				<div class="ae-faq-item">
					<button type="button" class="ae-faq-question" aria-expanded="false">
						<span>Can I customize an Assam tour package?</span>
						<span class="ae-faq-icon" aria-hidden="true">+</span>
					</button>
					<div class="ae-faq-answer">
						<p>Yes! All our tour packages can be customized based on your group size, preferred hotel category, travel dates, and specific destinations.</p>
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
