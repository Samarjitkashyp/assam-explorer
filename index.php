<?php
/**
 * The main template file (fallback).
 *
 * @package Assam_Explorer
 */

get_header();
?>

<main id="primary" class="site-main ae-container" style="padding-top: 48px; padding-bottom: 64px;">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom: 40px;">
				<header class="entry-header">
					<?php
					if ( is_singular() ) :
						the_title( '<h1 class="entry-title">', '</h1>' );
					else :
						the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
					endif;
					?>
				</header>

				<div class="entry-content">
					<?php
					if ( is_singular() ) :
						the_content();
					else :
						the_excerpt();
					endif;
					?>
				</div>
			</article>
		<?php endwhile; ?>

		<?php the_posts_navigation(); ?>
	<?php else : ?>
		<section class="no-results not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'assam-explorer' ); ?></h1>
			</header>
			<div class="page-content">
				<p><?php esc_html_e( 'It seems we cannot find what you are looking for.', 'assam-explorer' ); ?></p>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
