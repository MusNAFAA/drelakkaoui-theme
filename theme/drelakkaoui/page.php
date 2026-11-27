<?php
/**
 * Page simple (mentions légales, etc.).
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article class="container page-simple">
		<h1><?php the_title(); ?></h1>
		<div class="contenu"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;

get_footer();
