<?php
/**
 * Toutes les vidéos de cas cliniques.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container section">
	<h1 class="section-title"><?php drk_e( 'videos' ); ?></h1>
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(340px,100%),1fr));gap:40px 32px">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="video-<?php the_ID(); ?>" style="display:flex;flex-direction:column;gap:14px">
				<?php drk_youtube( drk_meta( get_the_ID(), 'youtube' ), get_the_title() ); ?>
				<?php if ( drk_meta( get_the_ID(), 'theme' ) ) : ?>
					<span style="font-size:14px;color:var(--marine);font-weight:500"><?php echo esc_html( drk_meta( get_the_ID(), 'theme' ) ); ?></span>
				<?php endif; ?>
				<h2 style="font-size:20px;font-weight:500;line-height:1.35"><?php the_title(); ?></h2>
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="contenu" style="color:var(--texte)"><?php the_content(); ?></div>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
	</div>
</div>
<?php
get_footer();
