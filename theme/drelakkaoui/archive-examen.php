<?php
/**
 * Liste des examens.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
get_header();

$drk_groups = array( 'explorer' => array(), 'traiter' => array() );
while ( have_posts() ) {
	the_post();
	$drk_g                  = drk_meta( get_the_ID(), 'groupe' ) === 'traiter' ? 'traiter' : 'explorer';
	$drk_groups[ $drk_g ][] = get_post();
}
?>
<div class="container section">
	<div class="bloc-sombre">
		<div class="bloc-sombre__tete">
			<h1 class="section-title"><?php drk_e( 'examens' ); ?></h1>
			<p><?php drk_e( 'examens_intro' ); ?></p>
		</div>
		<div class="examens-cols">
			<?php foreach ( $drk_groups as $drk_key => $drk_list ) : ?>
				<?php if ( ! $drk_list ) { continue; } ?>
				<div>
					<h2 style="font-size:18px;font-weight:500;color:var(--ciel-texte);margin-block-end:8px"><?php drk_e( $drk_key ); ?></h2>
					<?php foreach ( $drk_list as $drk_p ) : ?>
						<a class="examen-lien" href="<?php echo esc_url( get_permalink( $drk_p ) ); ?>">
							<span class="examen-lien__titre"><?php echo esc_html( get_the_title( $drk_p ) ); ?></span>
							<span class="examen-lien__desc"><?php echo esc_html( get_the_excerpt( $drk_p ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php
get_footer();
