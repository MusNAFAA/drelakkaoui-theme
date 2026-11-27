<?php
/**
 * Fiche examen.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$drk_id      = get_the_ID();
	$drk_groupe  = drk_meta( $drk_id, 'groupe' ) === 'traiter' ? 'traiter' : 'explorer';
	$drk_resume  = array_filter(
		array(
			'anesthesie' => drk_meta( $drk_id, 'anesthesie' ),
			'biopsies'   => drk_meta( $drk_id, 'biopsies' ),
			'duree'      => drk_meta( $drk_id, 'duree' ),
		)
	);
	$drk_detecte = drk_lines( drk_meta( $drk_id, 'detecte' ) );
	$drk_etapes  = array_filter(
		array(
			'avant' => drk_meta( $drk_id, 'avant' ),
			'jour'  => drk_meta( $drk_id, 'jour' ),
			'apres' => drk_meta( $drk_id, 'apres' ),
		)
	);
	$drk_video   = drk_meta( $drk_id, 'video' );
	$drk_lies    = array_filter( array_map( 'intval', explode( ',', drk_meta( $drk_id, 'lies' ) ) ) );
	?>
	<div class="container">
		<nav class="fil" aria-label="<?php echo 'ar' === drk_lang() ? 'مسار التصفح' : 'Fil d’Ariane'; ?>">
			<a href="<?php echo esc_url( drk_home_url( drk_lang() ) ); ?>"><?php drk_e( 'home' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'examen' ) ); ?>"><?php drk_e( 'all_exams' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php the_title(); ?></span>
		</nav>

		<div class="fiche-tete">
			<div>
				<span class="fiche-tete__groupe"><?php drk_e( $drk_groupe ); ?></span>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="fiche-tete__resume"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
			<aside class="fiche-resume">
				<?php if ( $drk_resume ) : ?>
					<dl>
						<?php foreach ( $drk_resume as $drk_k => $drk_v ) : ?>
							<div><dt><?php drk_e( $drk_k ); ?></dt><dd><?php echo esc_html( $drk_v ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
				<a class="btn btn--blanc" href="<?php echo esc_attr( drk_tel_href() ); ?>"><?php drk_e( 'call' ); ?></a>
			</aside>
		</div>

		<div class="fiche-corps">
			<div style="display:flex;flex-direction:column;gap:24px">
				<?php if ( trim( get_the_content() ) ) : ?>
					<section class="carte">
						<h2><?php drk_e( 'what_is' ); ?></h2>
						<div class="contenu"><?php the_content(); ?></div>
					</section>
				<?php endif; ?>

				<?php if ( $drk_detecte ) : ?>
					<section class="carte">
						<h2><?php drk_e( 'detects' ); ?></h2>
						<ul class="detecte">
							<?php foreach ( $drk_detecte as $drk_d ) : ?>
								<li><?php echo esc_html( $drk_d ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

				<?php if ( $drk_etapes ) : ?>
					<section class="carte">
						<h2><?php drk_e( 'parcours' ); ?></h2>
						<ol class="etapes">
							<?php $drk_n = 0; foreach ( $drk_etapes as $drk_k => $drk_txt ) : $drk_n++; ?>
								<li><strong><?php echo esc_html( $drk_n . '. ' . drk_t( $drk_k ) ); ?></strong><span><?php echo nl2br( esc_html( $drk_txt ) ); ?></span></li>
							<?php endforeach; ?>
						</ol>
					</section>
				<?php endif; ?>
			</div>

			<div style="display:flex;flex-direction:column;gap:24px">
				<?php if ( $drk_video ) : ?>
					<section class="carte" style="padding:0;overflow:hidden;gap:0">
						<?php drk_youtube( $drk_video, drk_meta( $drk_id, 'video_titre' ) ?: get_the_title() ); ?>
						<div style="padding:20px 22px;display:flex;flex-direction:column;gap:6px">
							<span style="font-size:13px;color:var(--marine);font-weight:500"><?php drk_e( 'video_cas' ); ?></span>
							<span style="font-size:19px;font-weight:500;line-height:1.3"><?php echo esc_html( drk_meta( $drk_id, 'video_titre' ) ?: get_the_title() ); ?></span>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $drk_lies ) : ?>
					<section class="carte lies" style="gap:4px">
						<h2 style="font-size:18px;font-weight:500;margin-block-end:8px"><?php drk_e( 'lies' ); ?></h2>
						<?php foreach ( $drk_lies as $drk_l ) : ?>
							<?php if ( 'publish' === get_post_status( $drk_l ) ) : ?>
								<a href="<?php echo esc_url( get_permalink( $drk_l ) ); ?>"><?php echo esc_html( get_the_title( $drk_l ) ); ?></a>
							<?php endif; ?>
						<?php endforeach; ?>
					</section>
				<?php endif; ?>
			</div>
		</div>

		<div class="cta-bande">
			<div style="display:flex;flex-direction:column;gap:8px">
				<span class="cta-bande__titre"><?php drk_e( 'question' ); ?></span>
				<span style="color:#DCEBF7"><?php drk_e( 'question_sub' ); ?></span>
			</div>
			<a class="btn btn--blanc" href="<?php echo esc_attr( drk_tel_href() ); ?>"><span class="ltr"><?php echo esc_html( drk_phone() ); ?></span></a>
		</div>
		<p class="avertissement"><?php drk_e( 'disclaimer' ); ?> <?php drk_e( 'urgence' ); ?> <span class="ltr"><?php echo esc_html( drk_opt( 'urgence' ) ); ?></span>.</p>
	</div>
	<?php
endwhile;

get_footer();
