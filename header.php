<?php
/**
 * The header for Assam Explorer theme.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'ae_primary_menu_fallback' ) ) {
	/**
	 * Fallback navigation menu when no primary menu is assigned.
	 */
	function ae_primary_menu_fallback() {
		$items = array(
			'Home'           => home_url( '/' ),
			'About Us'       => home_url( '/about-us/' ),
			'Destinations'   => home_url( '/destinations/' ),
			'Top Attraction' => home_url( '/top-attraction/' ),
			'Nearby Hotels'  => home_url( '/nearby-hotels/' ),
			'Nearby Areas'   => home_url( '/nearby-areas/' ),
			'Tour Packages'  => home_url( '/tour-packages/' ),
			'Contact Us'     => home_url( '/contact-us/' ),
		);

		echo '<ul class="ae-nav-menu">';
		foreach ( $items as $label => $url ) {
			echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
	}
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'assam-explorer' ); ?></a>

<div class="ae-topbar">
	<div class="ae-container ae-topbar-inner">
		<div class="ae-topbar-left" style="display: flex; align-items: center; gap: 18px; flex-wrap: wrap;">
			<span class="ae-topbar-item" style="display: inline-flex; align-items: center; gap: 6px;">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
					<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"/>
				</svg>
				<span><?php esc_html_e( 'Guwahati, Assam, India', 'assam-explorer' ); ?></span>
			</span>
			<a href="tel:+919127825344" class="ae-topbar-item" style="display: inline-flex; align-items: center; gap: 6px; color: inherit; text-decoration: none;">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
					<path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.24 1.01l-2.21 2.2z"/>
				</svg>
				<span>+91 9127825344</span>
			</a>
		</div>
		<div class="ae-topbar-right">
			<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ae-topbar-item" style="display: inline-flex; align-items: center; gap: 6px; color: inherit; text-decoration: none;">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
					<path d="M12 1a9 9 0 0 0-9 9v7c0 1.66 1.34 3 3 3h3v-8H5v-2a7 7 0 0 1 14 0v2h-4v8h3c1.66 0 3-1.34 3-3v-7a9 9 0 0 0-9-9z"/>
				</svg>
				<span><?php esc_html_e( 'Help | 24/7 Support', 'assam-explorer' ); ?></span>
			</a>
		</div>
	</div>
</div>

<header class="ae-header" id="masthead">
	<div class="ae-container ae-navbar">
		<div class="ae-brand">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ae-site-logo-link" rel="home">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="ae-site-logo" style="max-height: 52px; width: auto;">
				</a>
				<?php
			}
			?>
		</div>

		<nav id="ae-primary-nav" class="ae-nav-wrap" aria-label="<?php esc_attr_e( 'Primary Navigation', 'assam-explorer' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'ae-nav-menu',
					'fallback_cb'    => 'ae_primary_menu_fallback',
				)
			);
			?>
			<div class="ae-mobile-drawer-cta">
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ae-btn ae-btn-primary">
					<?php esc_html_e( 'Plan Your Trip', 'assam-explorer' ); ?>
				</a>
			</div>
		</nav>

		<div class="ae-header-actions">
			<div class="ae-header-cta">
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ae-btn ae-btn-primary">
					<?php esc_html_e( 'Plan Your Trip', 'assam-explorer' ); ?>
				</a>
			</div>

			<button
				type="button"
				class="ae-mobile-toggle"
				aria-controls="ae-primary-nav"
				aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Toggle navigation', 'assam-explorer' ); ?>"
			>
				<span class="ae-hamburger-line"></span>
				<span class="ae-hamburger-line"></span>
				<span class="ae-hamburger-line"></span>
			</button>
		</div>
	</div>
</header>
