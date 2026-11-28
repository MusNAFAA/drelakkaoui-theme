<?php
/**
 * Page d'accueil (une par langue via Polylang).
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
get_header();

$drk_lang  = drk_lang();
$drk_other = drk_other_lang();
$drk_page  = (int) get_queried_object_id();
$drk_twin  = $drk_page ? drk_translation( $drk_page, $drk_other ) : null;

$drk_defaults = array(
	'fr' => array(
		'titre' => 'Gastro-entérologie et endoscopie digestive à Rabat',
		'texte' => 'Diagnostic et traitement des maladies de l’estomac, de l’intestin, du foie, du pancréas et des voies biliaires, par le Dr Amine El Akkaoui.',
		'nom'   => 'Dr Amine El Akkaoui',
	),
	'ar' => array(
		'titre' => 'أمراض الجهاز الهضمي والتنظير الداخلي بالرباط',
		'texte' => 'تشخيص وعلاج أمراض المعدة والأمعاء والكبد والبنكرياس والقنوات الصفراوية، مع الدكتور أمين العقاوي.',
		'nom'   => 'الدكتور أمين العقاوي',
	),
);

/** Texte du héros pour une langue, depuis la page d'accueil de cette langue. */
$drk_hero = function ( string $lang, ?int $page_id ) use ( $drk_defaults ): array {
	$titre = $page_id ? drk_meta( $page_id, 'hero_titre' ) : '';
	$texte = $page_id ? drk_meta( $page_id, 'hero_texte' ) : '';
	return array(
		'titre' => $titre ?: $drk_defaults[ $lang ]['titre'],
		'texte' => $texte ?: $drk_defaults[ $lang ]['texte'],
	);
};
$drk_h1 = $drk_hero( $drk_lang, $drk_page );
$drk_h2 = $drk_hero( $drk_other, $drk_twin );
?>

<section class="hero">
	<div class="container hero__inner">
		<div class="hero__panel">
			<h1 class="hero__title"><?php echo esc_html( $drk_h1['titre'] ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( $drk_h1['texte'] ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--plein" href="<?php echo esc_attr( drk_tel_href() ); ?>"><span class="ltr"><?php echo esc_html( drk_phone() ); ?></span></a>
				<a class="btn btn--ligne" href="#examens"><?php drk_e( 'understand' ); ?></a>
			</div>
		</div>

		<div class="hero__axis" aria-hidden="true">
			<span class="hero__mark"><img src="<?php echo drk_img( 'stomach-mark.png' ); ?>" alt="" width="136" height="143"></span>
		</div>

		<div class="hero__panel hero__panel--second" lang="<?php echo esc_attr( $drk_other ); ?>" dir="<?php echo 'ar' === $drk_other ? 'rtl' : 'ltr'; ?>">
			<p class="hero__title"><?php echo esc_html( $drk_h2['titre'] ); ?></p>
			<p class="hero__lead"><?php echo esc_html( $drk_h2['texte'] ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--ligne" href="<?php echo esc_url( drk_home_url( $drk_other ) ); ?>" hreflang="<?php echo esc_attr( $drk_other ); ?>"><?php drk_e( 'other_version', $drk_other ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="container" aria-label="<?php echo esc_attr( drk_t( 'practical' ) ); ?>">
	<div class="infos">
		<div class="infos__item">
			<span class="infos__label"><?php drk_e( 'hours' ); ?></span>
			<span><?php echo drk_text_bidi( drk_opt( 'hours', true ) ); ?></span>
		</div>
		<div class="infos__item">
			<span class="infos__label"><?php drk_e( 'address' ); ?></span>
			<span><?php echo nl2br( esc_html( drk_opt( 'address', true ) ?: ( 'ar' === $drk_lang ? 'الرباط' : 'Rabat' ) ) ); ?></span>
		</div>
		<div class="infos__item">
			<span class="infos__label"><?php drk_e( 'booking' ); ?></span>
			<span>
				<?php if ( drk_opt( 'booking', true ) ) : ?>
					<?php echo esc_html( drk_opt( 'booking', true ) ); ?>
				<?php else : ?>
					<?php drk_e( 'by_phone' ); ?> <a href="<?php echo esc_attr( drk_tel_href() ); ?>" class="ltr"><?php echo esc_html( drk_phone() ); ?></a>
					<?php if ( drk_whatsapp_href() ) : ?>
						<br><?php drk_e( 'whatsapp' ); ?>
					<?php endif; ?>
				<?php endif; ?>
			</span>
		</div>
	</div>
</section>

<?php $drk_specs = drk_query( 'specialite' ); ?>
<?php if ( $drk_specs->have_posts() ) : ?>
<section class="section container" id="soins">
	<h2 class="section-title"><?php drk_e( 'specialites' ); ?></h2>
	<div class="specialites">
		<?php while ( $drk_specs->have_posts() ) : $drk_specs->the_post(); ?>
			<div class="specialite">
				<h3><?php the_title(); ?></h3>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			</div>
		<?php endwhile; wp_reset_postdata(); ?>
	</div>
</section>
<?php endif; ?>

<?php
$drk_exams  = drk_query( 'examen' );
$drk_groups = array( 'explorer' => array(), 'traiter' => array() );
foreach ( $drk_exams->posts as $drk_p ) {
	$drk_g                  = drk_meta( $drk_p->ID, 'groupe' ) === 'traiter' ? 'traiter' : 'explorer';
	$drk_groups[ $drk_g ][] = $drk_p;
}
?>
<?php if ( $drk_exams->posts ) : ?>
<section class="section container" id="examens">
	<div class="bloc-sombre">
		<div class="bloc-sombre__tete">
			<h2 class="section-title"><?php drk_e( 'examens' ); ?></h2>
			<p><?php drk_e( 'examens_intro' ); ?></p>
		</div>
		<div class="examens-cols">
			<?php foreach ( $drk_groups as $drk_key => $drk_list ) : ?>
				<?php if ( ! $drk_list ) { continue; } ?>
				<div>
					<h3><?php drk_e( $drk_key ); ?></h3>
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
</section>
<?php endif; ?>

<?php
$drk_videos = drk_query( 'cas_clinique' )->posts;
$drk_une    = null;
foreach ( $drk_videos as $drk_i => $drk_v ) {
	if ( '1' === drk_meta( $drk_v->ID, 'une' ) ) {
		$drk_une = $drk_v;
		unset( $drk_videos[ $drk_i ] );
		break;
	}
}
if ( ! $drk_une && $drk_videos ) {
	$drk_une = array_shift( $drk_videos );
}
$drk_page_media   = $drk_page ? drk_meta( $drk_page, 'media' ) : '';
$drk_page_media_2 = $drk_page ? drk_meta( $drk_page, 'media_2' ) : '';
?>
<?php if ( $drk_une ) : ?>
<section class="section container" id="videos">
	<h2 class="section-title"><?php drk_e( 'videos' ); ?></h2>
	<div class="videos">
		<div class="video-une">
			<?php drk_youtube( drk_meta( $drk_une->ID, 'youtube' ), get_the_title( $drk_une ) ); ?>
			<span class="video-une__titre"><?php echo esc_html( get_the_title( $drk_une ) ); ?></span>
		</div>
		<div class="video-liste">
			<?php foreach ( array_slice( array_values( $drk_videos ), 0, 6 ) as $drk_v ) : ?>
				<a class="video-ligne" href="<?php echo esc_url( get_permalink( $drk_v ) ); ?>">
					<span class="pastille-play"><?php echo drk_play_icon(); // phpcs:ignore ?></span>
					<span><?php echo esc_html( get_the_title( $drk_v ) ); ?></span>
				</a>
			<?php endforeach; ?>
			<a style="margin-block-start:20px;font-weight:500" href="<?php echo esc_url( get_post_type_archive_link( 'cas_clinique' ) ); ?>"><?php drk_e( 'all_videos' ); ?></a>
		</div>
	</div>
	<?php if ( $drk_page_media ) : ?>
		<div class="media-mention">
			<span><?php echo esc_html( $drk_page_media ); ?></span>
			<?php if ( $drk_page_media_2 ) : ?>
				<span lang="<?php echo esc_attr( $drk_other ); ?>" dir="<?php echo 'ar' === $drk_other ? 'rtl' : 'ltr'; ?>" style="color:var(--marine)"><?php echo esc_html( $drk_page_media_2 ); ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
<?php endif; ?>

<?php
$drk_bio      = $drk_page ? drk_meta( $drk_page, 'bio' ) : '';
$drk_parcours = $drk_page ? drk_lines( drk_meta( $drk_page, 'parcours' ) ) : array();
?>
<?php if ( $drk_bio || $drk_parcours || has_post_thumbnail( $drk_page ) ) : ?>
<section class="section container" id="docteur">
	<div class="docteur">
		<?php if ( has_post_thumbnail( $drk_page ) ) : ?>
			<div class="docteur__photo">
				<?php echo get_the_post_thumbnail( $drk_page, 'drk-portrait', array( 'alt' => esc_attr( $drk_defaults[ $drk_lang ]['nom'] ) ) ); ?>
			</div>
		<?php endif; ?>
		<div class="docteur__texte">
			<h2 class="section-title" style="margin:0"><?php echo esc_html( $drk_defaults[ $drk_lang ]['nom'] ); ?></h2>
			<?php if ( $drk_bio ) : ?>
				<p><?php echo esc_html( $drk_bio ); ?></p>
			<?php endif; ?>
			<?php if ( $drk_parcours ) : ?>
				<ol class="parcours">
					<?php foreach ( $drk_parcours as $drk_line ) : ?>
						<?php $drk_parts = array_map( 'trim', explode( '|', $drk_line, 2 ) ); ?>
						<li><span><?php echo esc_html( $drk_parts[0] ); ?></span><span><?php echo esc_html( $drk_parts[1] ?? '' ); ?></span></li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
$drk_galerie = array();
foreach ( ( $drk_page ? drk_lines( drk_meta( $drk_page, 'galerie' ) ) : array() ) as $drk_line ) {
	$drk_parts = array_map( 'trim', explode( '|', $drk_line, 2 ) );
	$drk_img   = absint( $drk_parts[0] );
	if ( $drk_img && wp_attachment_is_image( $drk_img ) ) {
		$drk_galerie[] = array( $drk_img, $drk_parts[1] ?? '' );
	}
}
?>
<?php if ( $drk_galerie ) : ?>
<section class="section container" id="cabinet">
	<div class="cabinet__tete">
		<h2 class="section-title" style="margin:0"><?php drk_e( 'cabinet_title' ); ?></h2>
		<p><?php drk_e( 'cabinet_intro' ); ?></p>
	</div>
	<div class="cabinet__grille">
		<?php foreach ( $drk_galerie as $drk_i => $drk_photo ) : ?>
			<figure class="cabinet__photo<?php echo 0 === $drk_i ? ' cabinet__photo--grande' : ''; ?>">
				<?php
				echo wp_get_attachment_image(
					$drk_photo[0],
					0 === $drk_i ? 'large' : 'medium_large',
					false,
					array(
						'alt'     => $drk_photo[1] ? $drk_photo[1] : get_post_meta( $drk_photo[0], '_wp_attachment_image_alt', true ),
						'loading' => 'lazy',
						'sizes'   => 0 === $drk_i ? '(max-width: 860px) 100vw, 66vw' : '(max-width: 860px) 50vw, 33vw',
					)
				);
				?>
				<?php if ( $drk_photo[1] ) : ?>
					<figcaption><?php echo esc_html( $drk_photo[1] ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="section container" id="rdv">
	<span id="contact" class="ancre" aria-hidden="true"></span>
	<div class="rdv">
		<div class="rdv__carte">
			<h2 class="section-title" style="margin:0"><?php drk_e( 'rdv_title' ); ?></h2>
			<a class="rdv__tel ltr" href="<?php echo esc_attr( drk_tel_href() ); ?>"><?php echo esc_html( drk_phone() ); ?></a>
			<div class="rdv__infos">
				<?php if ( drk_opt( 'address', true ) ) : ?>
					<span><?php echo nl2br( esc_html( drk_opt( 'address', true ) ) ); ?></span>
				<?php endif; ?>
				<span><?php echo drk_text_bidi( drk_opt( 'hours', true ) ); ?></span>
				<?php if ( drk_whatsapp_href() ) : ?>
					<a class="btn btn--blanc" style="align-self:flex-start" href="<?php echo esc_url( drk_whatsapp_href() ); ?>" rel="noopener">WhatsApp</a>
				<?php endif; ?>
			</div>
			<p class="rdv__urgence"><?php drk_e( 'urgence' ); ?> <span class="ltr"><?php echo esc_html( drk_opt( 'urgence' ) ); ?></span>.</p>
		</div>
		<div class="rdv__map">
			<?php if ( drk_opt( 'map' ) ) : ?>
				<iframe src="<?php echo esc_url( drk_opt( 'map' ) ); ?>" title="<?php echo esc_attr( drk_t( 'map' ) ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
