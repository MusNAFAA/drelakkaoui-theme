<?php
/**
 * Gabarit de repli.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container page-simple">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article style="margin-block-end:48px">
				<h2 style="font-size:28px"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="contenu"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php drk_e( 'not_found' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
