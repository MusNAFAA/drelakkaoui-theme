<?php
/**
 * Une vidéo de cas clinique.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="container page-simple" style="max-width:980px">
		<nav class="fil" style="padding-block-start:0;margin-block-end:24px" aria-label="<?php echo 'ar' === drk_lang() ? 'مسار التصفح' : 'Fil d’Ariane'; ?>">
			<a href="<?php echo esc_url( drk_home_url( drk_lang() ) ); ?>"><?php drk_e( 'home' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'cas_clinique' ) ); ?>"><?php drk_e( 'videos' ); ?></a>
		</nav>
		<?php if ( drk_meta( get_the_ID(), 'theme' ) ) : ?>
			<span style="color:var(--marine);font-weight:500"><?php echo esc_html( drk_meta( get_the_ID(), 'theme' ) ); ?></span>
		<?php endif; ?>
		<h1><?php the_title(); ?></h1>
		<?php drk_youtube( drk_meta( get_the_ID(), 'youtube' ), get_the_title() ); ?>
		<?php if ( trim( get_the_content() ) ) : ?>
			<div class="contenu" style="margin-block-start:28px"><?php the_content(); ?></div>
		<?php endif; ?>
		<p class="avertissement"><?php drk_e( 'disclaimer' ); ?></p>
	</div>
	<?php
endwhile;

get_footer();
