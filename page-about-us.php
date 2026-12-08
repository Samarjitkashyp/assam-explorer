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
			<div class="ae-about-hero__actions" style="margin-top: 28px; display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-btn ae-btn-primary">Explore Tour Packages</a>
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
							<span class="ae-photo-badge__tag">Seven Sisters Specialists</span>
							<strong>Assam &bull; Meghalaya &bull; Arunachal</strong>
							<span>On-Ground Local Support Since 2019</span>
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
				<p class="ae-section-sub">A simple, transparent 6-step planning experience built around your pace and budget.</p>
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
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
					</div>
					<h3>Seamless Permits &amp; Safaris</h3>
					<p>We arrange Kaziranga jeep/elephant safaris, Inner Line Permits (ILP), and entry passes in advance with zero last-minute hassle.</p>
				</article>

				<article class="ae-step-card">
					<span class="ae-step-card__bg-num" aria-hidden="true">04</span>
					<div class="ae-step-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
					</div>
					<h3>Handpicked Stays &amp; Verified Cabs</h3>
					<p>Check into personally inspected tea bungalows, eco-lodges, and travel with experienced local hill drivers.</p>
				</article>

				<article class="ae-step-card">
					<span class="ae-step-card__bg-num" aria-hidden="true">05</span>
					<div class="ae-step-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
					</div>
					<h3>Travel With 24/7 Support</h3>
					<p>Enjoy dedicated drivers, local guides, and round-the-clock WhatsApp assistance throughout your Northeast journey.</p>
				</article>

				<article class="ae-step-card">
					<span class="ae-step-card__bg-num" aria-hidden="true">06</span>
					<div class="ae-step-card__icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
					</div>
					<h3>Flexible Pace &amp; Post-Trip Care</h3>
					<p>Adjust sightseeing stops on the go and count on our Guwahati team for smooth airport drops and future Northeast trails.</p>
				</article>
			</div>
		</div>
	</section>

	<!-- 5. Deep Forest Bento Section (Mission, Vision & Specialties) -->
	<section class="ae-bento-purpose" style="background-image: url('https://assamexplorer.com/wp-content/uploads/2026/02/rqGubX9aa6PEJbpFwnghydS9TYR200INuJrsL45l_1DK4MimVWYL6SSuoVeMvlpaN5Rxo_T7XQZRP7Ou0LEl6ZShAj77qWSywzziMYBZCpk-1024x683.jpg');">
		<div class="ae-bento-purpose__overlay"></div>
		<div class="ae-container ae-bento-purpose__inner">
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
						<div class="ae-bento-tile__icon">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
						</div>
						<h4>Eco-Friendly Tourism</h4>
						<p>Low-impact stays and responsible wildlife viewing across Assam&rsquo;s sanctuaries.</p>
					</div>
					<div class="ae-bento-tile">
						<div class="ae-bento-tile__icon">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
						</div>
						<h4>Wildlife &amp; Safaris</h4>
						<p>Expert-guided Kaziranga &amp; Manas safaris timed for peak sightings.</p>
					</div>
					<div class="ae-bento-tile">
						<div class="ae-bento-tile__icon">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
						</div>
						<h4>Heritage &amp; Culture</h4>
						<p>Sattriya traditions in Majuli, Ahom monuments, and vibrant Bihu festivals.</p>
					</div>
					<div class="ae-bento-tile">
						<div class="ae-bento-tile__icon">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 3l4 8 5-5 5 15H2L8 3z"/></svg>
						</div>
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

	<!-- 7. Why Choose Us (Bento Spotlight + 2x2 Guarantees) -->
	<section class="ae-trust-showcase">
		<div class="ae-container">
			<div class="ae-section-head">
				<span class="ae-eyebrow">WHY ASSAM EXPLORER</span>
				<h2 class="ae-section-title">Travel With Confidence &amp; Local Backing</h2>
				<p class="ae-section-sub">Backed by our Guwahati operations desk, verified stays, and transparent pricing across Assam &amp; the Seven Sisters.</p>
			</div>

			<div class="ae-why-bento">
				<div class="ae-why-bento__spotlight" style="background-image: linear-gradient(180deg, rgba(15, 23, 42, 0.15) 0%, rgba(15, 23, 42, 0.88) 100%), url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/brahmaputra.jpg' ); ?>');">
					<span class="ae-why-bento__rating">&#9733; 4.9 / 5 Verified Guest Rating</span>
					<div class="ae-why-bento__review">
						<div class="ae-review-highlight__stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
						<p class="ae-review-highlight__quote">&ldquo;Assam Explorer turned our 7-day Kaziranga &amp; Majuli trip into the smoothest family vacation we&rsquo;ve ever taken. Every safari permit, ferry, and tea-bungalow stay was spot on.&rdquo;</p>
						<div class="ae-review-highlight__author">
							<strong>Ananya &amp; Rohit Sharma</strong>
							<span>Bengaluru &bull; 7-Day Assam Heritage &amp; Wildlife Tour</span>
						</div>
					</div>
				</div>

				<div class="ae-why-bento__card">
					<div class="ae-why-bento__top">
						<span class="ae-why-bento__icon" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12"/><path d="M6 8h12"/><path d="m6 13 8.5 8"/><path d="M6 13h3"/><path d="M9 13c6.667 0 6.667-10 0-10"/></svg>
						</span>
						<span class="ae-why-bento__num">01</span>
					</div>
					<h3>Zero Hidden Costs</h3>
					<p>Clear, itemized quotes before you book — every permit, toll, and stay is listed upfront.</p>
				</div>

				<div class="ae-why-bento__card">
					<div class="ae-why-bento__top">
						<span class="ae-why-bento__icon" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
						</span>
						<span class="ae-why-bento__num">02</span>
					</div>
					<h3>24/7 WhatsApp Support</h3>
					<p>Instant local help from our Guwahati desk throughout your journey across the Northeast.</p>
				</div>

				<div class="ae-why-bento__card">
					<div class="ae-why-bento__top">
						<span class="ae-why-bento__icon" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/></svg>
						</span>
						<span class="ae-why-bento__num">03</span>
					</div>
					<h3>Permit &amp; Safari Desk</h3>
					<p>Inner Line Permits (ILP) and Kaziranga/Pobitora jeep safari slots handled end-to-end.</p>
				</div>

				<div class="ae-why-bento__card">
					<div class="ae-why-bento__top">
						<span class="ae-why-bento__icon" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						</span>
						<span class="ae-why-bento__num">04</span>
					</div>
					<h3>Vetted Stays &amp; Cabs</h3>
					<p>Personally inspected tea bungalows, eco-lodges, and hill-experienced local drivers.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 8. Full-Width Sticky CTA Banner (Same as Homepage) -->
	<section class="ae-cta-banner ae-cta-full" aria-labelledby="ae-cta-heading" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.88) 0%, rgba(30, 41, 59, 0.78) 100%), url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/jorhat.jpg' ); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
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

	<!-- 9. FAQ Accordion (Same as Homepage) -->
	<section class="ae-section ae-section-light ae-faq" aria-labelledby="ae-faq-heading">
		<div class="ae-container">
			<div class="ae-section-head">
				<span class="ae-eyebrow">TRAVEL HELP</span>
				<h2 id="ae-faq-heading" class="ae-section-title">Frequently Asked Questions</h2>
				<p class="ae-section-sub">Quick answers to common questions about Assam Explorer, custom packages, permits, and verified stays.</p>
			</div>

			<div class="ae-faq-grid">
				<div class="ae-faq-list">
					<div class="ae-faq-item active">
						<button type="button" class="ae-faq-question active" aria-expanded="true">
							<span>What is Assam Explorer?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer active">
							<p>Assam Explorer is a Guwahati-based travel platform and tour specialist dedicated to helping travelers discover destinations, attractions, verified hotels, and custom tour packages across Assam and North East India.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>Do you offer customized Assam &amp; Northeast tour packages?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>Yes, we craft flexible and affordable itineraries covering Kaziranga, Majuli, Guwahati, Meghalaya, and Arunachal Pradesh for families, couples, and groups.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>Can I book verified hotels and cabs through Assam Explorer?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>Yes, you can book verified hotels, eco-resorts, tea bungalows, and experienced local drivers with transparent pricing and 24/7 support.</p>
						</div>
					</div>

					<div class="ae-faq-item">
						<button type="button" class="ae-faq-question" aria-expanded="false">
							<span>Do you assist with Inner Line Permits (ILP) and safari bookings?</span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer">
							<p>Yes, our local team handles Kaziranga jeep/elephant safari bookings as well as Inner Line Permits (ILP) required for Arunachal Pradesh, Nagaland, and Mizoram.</p>
						</div>
					</div>
				</div>

				<div class="ae-faq-media">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/about.jpg' ); ?>" alt="Scenic Assam travel landscape" loading="lazy">
				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
