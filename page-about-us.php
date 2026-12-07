<?php
/**
 * Template Name: About Us
 *
 * Custom About Us page template for Assam Explorer.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main ae-about-page">

	<!-- 1. Hero Banner (Preserved) -->
	<section class="ae-about-hero" style="background-image: url('https://assamexplorer.com/wp-content/uploads/2026/01/pexels-andreimike-1271619-1-1024x683.jpg');">
		<div class="ae-about-hero__overlay"></div>
		<div class="ae-container ae-about-hero__inner">
			<h1 class="ae-about-hero__title">About Assam Explorer &ndash; Trusted Assam &amp; Northeast India Travel Guide</h1>
			<p class="ae-about-hero__subtitle">Based in Guwahati, we help travelers discover authentic destinations, wildlife safaris, verified hotels, and custom tour packages across Assam &amp; North East India.</p>
			<div class="ae-about-hero__actions" style="margin-top: 24px; display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-btn">Explore Tour Packages</a>
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ae-btn ae-btn-outline">Plan Your Custom Trip</a>
			</div>
		</div>
	</section>

	<!-- 2. Floating Trust Metrics Strip -->
	<section class="ae-floating-trust" aria-label="Key Travel Metrics">
		<div class="ae-container">
			<div class="ae-floating-trust__card">
				<div class="ae-floating-trust__item">
					<div class="ae-floating-trust__icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
					</div>
					<div class="ae-floating-trust__meta">
						<span class="ae-floating-trust__num">120+</span>
						<span class="ae-floating-trust__lbl">Northeast Destinations</span>
					</div>
				</div>
				<div class="ae-floating-trust__item">
					<div class="ae-floating-trust__icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
					</div>
					<div class="ae-floating-trust__meta">
						<span class="ae-floating-trust__num">800+</span>
						<span class="ae-floating-trust__lbl">Happy Travelers</span>
					</div>
				</div>
				<div class="ae-floating-trust__item">
					<div class="ae-floating-trust__icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
					</div>
					<div class="ae-floating-trust__meta">
						<span class="ae-floating-trust__num">7+ Yrs</span>
						<span class="ae-floating-trust__lbl">On-Ground Expertise</span>
					</div>
				</div>
				<div class="ae-floating-trust__item">
					<div class="ae-floating-trust__icon ae-floating-trust__icon--gold">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
					</div>
					<div class="ae-floating-trust__meta">
						<span class="ae-floating-trust__num">4.8 / 5</span>
						<span class="ae-floating-trust__lbl">Verified Guest Rating</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. Editorial Story Section (Who We Are) -->
	<section class="ae-editorial-story">
		<div class="ae-container">
			<div class="ae-editorial-story__grid">
				<div class="ae-editorial-story__content">
					<span class="ae-eyebrow">OUR STORY &bull; GUWAHATI, ASSAM</span>
					<h2 class="ae-section-title">Crafted by Locals Who Know Every River, Tea Garden &amp; Trail</h2>
					<blockquote class="ae-pull-quote">
						&ldquo;We don&rsquo;t sell cookie-cutter itineraries. We design journeys rooted in Assam&rsquo;s living culture, wildlife, and warm hospitality.&rdquo;
					</blockquote>
					<p>Assam Explorer was born in Guwahati with a clear purpose: to replace confusing travel guesswork with honest, locally curated experiences across Assam and the Seven Sisters.</p>
					<p>Whether it is securing early-morning Kaziranga jeep safaris, arranging serene Majuli river-island stays, or coordinating Inner Line Permits for Arunachal Pradesh, our team handles every detail on the ground so you can travel with complete peace of mind.</p>
				</div>
				<div class="ae-editorial-story__visual">
					<div class="ae-photo-frame">
						<img src="https://assamexplorer.com/wp-content/uploads/2026/02/zfieksxhhpffcwmxna2h.jpg" alt="Assam Explorer Local Travel Experts" loading="lazy" />
						<div class="ae-photo-badge">
							<strong>100% Local</strong>
							<span>Guwahati Headquartered</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. How We Craft Your Journey (3-Step Connected Timeline) -->
	<section class="ae-journey-steps">
		<div class="ae-container">
			<div class="ae-section-head">
				<span class="ae-eyebrow">HOW WE WORK</span>
				<h2 class="ae-section-title">From First Idea to Unforgettable Memories</h2>
				<p class="ae-section-sub">A simple, transparent 3-step planning experience built around your pace and budget.</p>
			</div>

			<div class="ae-journey-steps__grid">
				<article class="ae-step-card">
					<span class="ae-step-card__bg-num" aria-hidden="true">01</span>
					<div class="ae-step-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
					</div>
					<h3>Share Your Travel Wish List</h3>
					<p>Tell us your dates, group size, and whether you crave wildlife safaris, tea-estate retreats, or off-beat mountain routes.</p>
				</article>

				<article class="ae-step-card">
					<span class="ae-step-card__bg-num" aria-hidden="true">02</span>
					<div class="ae-step-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
					</div>
					<h3>Collaborate With Local Experts</h3>
					<p>Receive a custom day-by-day itinerary with verified stays, transparent pricing, and permit guidance from our Guwahati team.</p>
				</article>

				<article class="ae-step-card">
					<span class="ae-step-card__bg-num" aria-hidden="true">03</span>
					<div class="ae-step-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
					</div>
					<h3>Travel With 24/7 Support</h3>
					<p>Enjoy dedicated drivers, local guides, and round-the-clock WhatsApp assistance throughout your Northeast journey.</p>
				</article>
			</div>
		</div>
	</section>

	<!-- 5. Deep Forest Bento Section (Mission, Vision & Specialties) -->
	<section class="ae-bento-purpose">
		<div class="ae-container">
			<div class="ae-bento-purpose__grid">
				<div class="ae-bento-main">
					<span class="ae-eyebrow ae-eyebrow--gold">OUR PURPOSE</span>
					<h2>Responsible Travel That Empowers Local Communities</h2>
					<div class="ae-bento-main__blocks">
						<div class="ae-bento-main__block">
							<h3>Our Mission</h3>
							<p>To make Northeast India accessible, honest, and sustainable&mdash;supporting local homestays, preserving fragile wildlife habitats, and delivering genuine cultural encounters.</p>
						</div>
						<div class="ae-bento-main__block">
							<h3>Our Vision</h3>
							<p>To be the most trusted digital and on-ground travel companion for Assam and the Seven Sisters, turning every trip into a lifelong story.</p>
						</div>
					</div>
				</div>

				<div class="ae-bento-tiles">
					<div class="ae-bento-tile">
						<span class="ae-bento-tile__tag">01</span>
						<h4>Eco-Friendly Tourism</h4>
						<p>Low-impact stays and responsible wildlife viewing across Assam&rsquo;s sanctuaries.</p>
					</div>
					<div class="ae-bento-tile">
						<span class="ae-bento-tile__tag">02</span>
						<h4>Wildlife &amp; Safaris</h4>
						<p>Expert-guided Kaziranga &amp; Manas safaris timed for peak sightings.</p>
					</div>
					<div class="ae-bento-tile">
						<span class="ae-bento-tile__tag">03</span>
						<h4>Heritage &amp; Culture</h4>
						<p>Sattriya traditions in Majuli, Ahom monuments, and vibrant Bihu festivals.</p>
					</div>
					<div class="ae-bento-tile">
						<span class="ae-bento-tile__tag">04</span>
						<h4>Off-Beat Expeditions</h4>
						<p>Seamless ILP permits and curated routes into Meghalaya &amp; Arunachal.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 6. What We Offer (2x2 Icon Cards with Direct Links) -->
	<section class="ae-offer-modern">
		<div class="ae-container">
			<div class="ae-section-head">
				<span class="ae-eyebrow">WHAT WE OFFER</span>
				<h2 class="ae-section-title">Everything You Need for Northeast Travel</h2>
			</div>

			<div class="ae-offer-modern__grid">
				<a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>" class="ae-offer-card">
					<div class="ae-offer-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7l6-3 6 3 6-3v13l-6 3-6-3-6 3z"/><line x1="9" y1="4" x2="9" y2="17"/><line x1="15" y1="7" x2="15" y2="20"/></svg>
					</div>
					<div class="ae-offer-card__body">
						<h3>Travel Destinations</h3>
						<p>Explore tea-estate towns, river islands, and scenic hill circuits across Assam &amp; Northeast India.</p>
						<span class="ae-offer-card__link">Explore Destinations &rarr;</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/top-attraction/' ) ); ?>" class="ae-offer-card">
					<div class="ae-offer-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
					</div>
					<div class="ae-offer-card__body">
						<h3>Tourist Attractions</h3>
						<p>Discover UNESCO wildlife parks, ancient temples, waterfalls, and authentic local experiences.</p>
						<span class="ae-offer-card__link">View Attractions &rarr;</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/nearby-hotels/' ) ); ?>" class="ae-offer-card">
					<div class="ae-offer-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
					</div>
					<div class="ae-offer-card__body">
						<h3>Hotels &amp; Stays</h3>
						<p>Handpicked boutique resorts, heritage tea bungalows, and verified homestays at honest rates.</p>
						<span class="ae-offer-card__link">Browse Stays &rarr;</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-offer-card">
					<div class="ae-offer-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
					</div>
					<div class="ae-offer-card__body">
						<h3>Tour Packages</h3>
						<p>Customizable Assam, Meghalaya, and Arunachal packages tailored for families, couples, and groups.</p>
						<span class="ae-offer-card__link">See Tour Packages &rarr;</span>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- 7. Trust Guarantees + Featured Traveler Review -->
	<section class="ae-trust-showcase">
		<div class="ae-container">
			<div class="ae-trust-showcase__grid">
				<div class="ae-trust-showcase__left">
					<span class="ae-eyebrow">WHY ASSAM EXPLORER</span>
					<h2 class="ae-section-title">Travel With Confidence &amp; Local Backing</h2>
					<div class="ae-guarantee-grid">
						<div class="ae-guarantee-item">
							<strong>Zero Hidden Costs</strong>
							<span>Clear, itemized quotes before you book.</span>
						</div>
						<div class="ae-guarantee-item">
							<strong>24/7 WhatsApp Support</strong>
							<span>Instant local help throughout your trip.</span>
						</div>
						<div class="ae-guarantee-item">
							<strong>Permit &amp; Safari Desk</strong>
							<span>ILP &amp; Kaziranga permits handled end-to-end.</span>
						</div>
						<div class="ae-guarantee-item">
							<strong>Vetted Stays &amp; Cabs</strong>
							<span>Personally inspected hotels and experienced drivers.</span>
						</div>
					</div>
				</div>

				<div class="ae-trust-showcase__right">
					<div class="ae-review-highlight">
						<div class="ae-review-highlight__stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
						<p class="ae-review-highlight__quote">&ldquo;Assam Explorer turned our 7-day Kaziranga &amp; Majuli trip into the smoothest family vacation we&rsquo;ve ever taken. Every safari permit, ferry, and tea-bungalow stay was spot on.&rdquo;</p>
						<div class="ae-review-highlight__author">
							<strong>Ananya &amp; Rohit Sharma</strong>
							<span>Bengaluru &bull; 7-Day Assam Heritage &amp; Wildlife Tour</span>
						</div>
					</div>
					<div class="ae-cruise-thumb">
						<img src="https://assamexplorer.com/wp-content/uploads/2026/02/brahmaputra-cruise-1024x611.jpg" alt="Brahmaputra River Cruise - Assam Explorer" loading="lazy" />
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 8. Contained Rounded CTA Card -->
	<section class="ae-cta-wrap">
		<div class="ae-container">
			<div class="ae-cta-card">
				<div class="ae-cta-card__text">
					<span class="ae-eyebrow ae-eyebrow--gold">READY TO EXPLORE?</span>
					<h2>Start Planning Your Assam &amp; Northeast Journey</h2>
					<p>Speak directly with our Guwahati travel specialists for a free, no-obligation custom itinerary.</p>
				</div>
				<div class="ae-cta-card__actions">
					<a href="tel:+919127825344" class="ae-btn">Call / WhatsApp +91 91278 25344</a>
					<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ae-btn ae-btn-outline">Get Free Consultation</a>
				</div>
			</div>
		</div>
	</section>

	<!-- 9. Clean Modern FAQ -->
	<section class="ae-faq-modern">
		<div class="ae-container ae-faq-modern__wrap">
			<div class="ae-section-head">
				<span class="ae-eyebrow">FAQ</span>
				<h2 class="ae-section-title">Frequently Asked Questions</h2>
			</div>
			<div class="ae-faq-list">
				<details class="ae-faq-item" open>
					<summary class="ae-faq-item__question">What is Assam Explorer?</summary>
					<div class="ae-faq-item__answer">
						<p>Assam Explorer is a Guwahati-based travel platform and tour specialist dedicated to helping travelers discover destinations, attractions, verified hotels, and custom tour packages across Assam and North East India.</p>
					</div>
				</details>
				<details class="ae-faq-item">
					<summary class="ae-faq-item__question">Do you offer customized Assam &amp; Northeast tour packages?</summary>
					<div class="ae-faq-item__answer">
						<p>Yes, we craft flexible and affordable itineraries covering Kaziranga, Majuli, Guwahati, Meghalaya, and Arunachal Pradesh for families, couples, and groups.</p>
					</div>
				</details>
				<details class="ae-faq-item">
					<summary class="ae-faq-item__question">Can I book verified hotels and cabs through Assam Explorer?</summary>
					<div class="ae-faq-item__answer">
						<p>Yes, you can book verified hotels, eco-resorts, tea bungalows, and experienced local drivers with transparent pricing and 24/7 support.</p>
					</div>
				</details>
				<details class="ae-faq-item">
					<summary class="ae-faq-item__question">Do you assist with Inner Line Permits (ILP) and safari bookings?</summary>
					<div class="ae-faq-item__answer">
						<p>Yes, our local team handles Kaziranga jeep/elephant safari bookings as well as Inner Line Permits (ILP) required for Arunachal Pradesh, Nagaland, and Mizoram.</p>
					</div>
				</details>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
