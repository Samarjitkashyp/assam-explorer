<?php
/**
 * The footer for Assam Explorer theme.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<footer class="ae-footer" id="colophon">
	<div class="ae-container">
		<div class="ae-footer-grid">
			<!-- Column 1: Brand Summary, Socials & Google Maps -->
			<div class="ae-footer-col ae-footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ae-footer-logo-link" rel="home" style="display:inline-block;background:#ffffff;padding:8px 14px;border-radius:10px;margin-bottom:1.1rem;">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" style="max-height:42px;width:auto;display:block;">
				</a>
				<p class="ae-footer-desc">
					<?php esc_html_e( 'Your trusted travel companion to explore Assam’s wildlife sanctuaries, ancient temples, lush tea gardens, and vibrant cultural heritage.', 'assam-explorer' ); ?>
				</p>
				<div class="ae-footer-socials">
					<a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Facebook', 'assam-explorer' ); ?>" class="ae-footer-social-link">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
						</svg>
					</a>
					<a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Instagram', 'assam-explorer' ); ?>" class="ae-footer-social-link">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/>
						</svg>
					</a>
					<a href="https://wa.me/919127825344" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'WhatsApp', 'assam-explorer' ); ?>" class="ae-footer-social-link">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2m5.82 14.01c-.25.7-1.44 1.34-2 1.42-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.02-1.3-4.99-4.34-5.14-4.54-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.52.28-.3.61-.38.81-.38.2 0 .41.01.58.01.19 0 .44-.07.69.52.25.6.85 2.08.93 2.23.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.32-.13.62.18.3.79 1.31 1.7 2.12 1.17 1.04 2.15 1.36 2.45 1.51.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.23.58.35.08.13.08.73-.17 1.43z"/>
						</svg>
					</a>
				</div>
				<a href="https://maps.google.com/?q=Guwahati,Assam,India" target="_blank" rel="noopener noreferrer" class="ae-maps-link">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
						<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
						<circle cx="12" cy="10" r="3"/>
					</svg>
					<span><?php esc_html_e( 'View on Google Maps', 'assam-explorer' ); ?></span>
				</a>
			</div>

			<!-- Column 2: Quick Links -->
			<div class="ae-footer-col">
				<h3 class="ae-footer-heading"><?php esc_html_e( 'Quick Links', 'assam-explorer' ); ?></h3>
				<ul class="ae-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>"><?php esc_html_e( 'Destinations', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>"><?php esc_html_e( 'Tour Packages', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/nearby-hotels/' ) ); ?>"><?php esc_html_e( 'Nearby Hotels', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'assam-explorer' ); ?></a></li>
				</ul>
			</div>

			<!-- Column 3: Popular Destinations -->
			<div class="ae-footer-col">
				<h3 class="ae-footer-heading"><?php esc_html_e( 'Popular Destinations', 'assam-explorer' ); ?></h3>
				<ul class="ae-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/destinations/kaziranga-national-park/' ) ); ?>"><?php esc_html_e( 'Kaziranga National Park', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/destinations/majuli-island/' ) ); ?>"><?php esc_html_e( 'Majuli Island', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/destinations/kamakhya-temple/' ) ); ?>"><?php esc_html_e( 'Kamakhya Temple', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/destinations/manas-national-park/' ) ); ?>"><?php esc_html_e( 'Manas National Park', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/destinations/sivasagar/' ) ); ?>"><?php esc_html_e( 'Sivasagar Heritage', 'assam-explorer' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/destinations/haflong/' ) ); ?>"><?php esc_html_e( 'Haflong Hill Station', 'assam-explorer' ); ?></a></li>
				</ul>
			</div>

			<!-- Column 4: Contact Info & Newsletter -->
			<div class="ae-footer-col">
				<h3 class="ae-footer-heading"><?php esc_html_e( 'Contact Info', 'assam-explorer' ); ?></h3>
				<ul class="ae-footer-contact">
					<li>
						<a href="tel:+919127825344">+91 9127825344</a>
					</li>
					<li>
						<a href="mailto:info@assamexplorer.com">info@assamexplorer.com</a>
					</li>
				</ul>

				<div class="ae-newsletter">
					<h4 class="ae-newsletter-title"><?php esc_html_e( 'Subscribe to Newsletter', 'assam-explorer' ); ?></h4>
					<form class="ae-newsletter-form" action="#" method="post">
						<label for="ae-newsletter-email" class="screen-reader-text"><?php esc_html_e( 'Email Address', 'assam-explorer' ); ?></label>
						<input
							type="email"
							id="ae-newsletter-email"
							name="email"
							placeholder="<?php esc_attr_e( 'Enter your email', 'assam-explorer' ); ?>"
							required
						>
						<button type="submit" class="ae-newsletter-btn"><?php esc_html_e( 'Subscribe', 'assam-explorer' ); ?></button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="ae-footer-bottom">
		<div class="ae-container ae-footer-bottom-inner">
			<p class="ae-copyright">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'assam-explorer' ); ?>
			</p>
			<p class="ae-credit">
				<?php esc_html_e( 'Designed &amp; Developed by', 'assam-explorer' ); ?>
				<a href="https://digihiveassam.com/" target="_blank" rel="noopener noreferrer">Digihive Assam</a>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
