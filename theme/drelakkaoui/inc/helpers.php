<?php
/**
 * Fonctions utilitaires.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

/**
 * Réglage du cabinet (Personnaliser > Cabinet).
 * Les réglages bilingues existent en deux clés : {cle}_fr et {cle}_ar.
 */
function drk_opt( string $key, bool $bilingual = false, ?string $lang = null ): string {
	if ( $bilingual ) {
		$lang = $lang ?? drk_lang();
		$val  = get_theme_mod( "drk_{$key}_{$lang}", '' );
		if ( '' === $val && 'ar' === $lang ) {
			$val = get_theme_mod( "drk_{$key}_fr", '' ); // repli sur le français
		}
		return (string) $val;
	}
	return (string) get_theme_mod( "drk_{$key}", '' );
}

/** Téléphone au format affiché, ex. « 05 37 29 43 29 ». */
function drk_phone(): string {
	return drk_opt( 'phone' ) ?: '05 37 29 43 29';
}

/** Lien tel: international à partir du numéro marocain. */
function drk_tel_href( ?string $number = null ): string {
	$digits = preg_replace( '/\D+/', '', $number ?? drk_phone() );
	if ( str_starts_with( $digits, '00212' ) ) {
		$digits = substr( $digits, 5 );
	} elseif ( str_starts_with( $digits, '212' ) ) {
		$digits = substr( $digits, 3 );
	} elseif ( str_starts_with( $digits, '0' ) ) {
		$digits = substr( $digits, 1 );
	}
	return 'tel:+212' . $digits;
}

/** Lien WhatsApp (vide si non configuré). */
function drk_whatsapp_href(): string {
	$n = preg_replace( '/\D+/', '', drk_opt( 'whatsapp' ) );
	if ( '' === $n ) {
		return '';
	}
	if ( str_starts_with( $n, '0' ) ) {
		$n = '212' . substr( $n, 1 );
	}
	return 'https://wa.me/' . $n;
}

/** Valeur de méta (chaîne). */
function drk_meta( int $post_id, string $key ): string {
	return (string) get_post_meta( $post_id, "_drk_{$key}", true );
}

/** Lignes non vides d'un champ texte multi-lignes. */
function drk_lines( string $text ): array {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $text ) ) ) );
}

/** Extrait l'identifiant d'une URL YouTube (ou renvoie l'identifiant tel quel). */
function drk_youtube_id( string $url ): string {
	$url = trim( $url );
	if ( preg_match( '~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return $m[1];
	}
	return preg_match( '~^[A-Za-z0-9_-]{11}$~', $url ) ? $url : '';
}

/**
 * Lecteur YouTube léger : vignette + bouton, l'iframe (youtube-nocookie) n'est chargée qu'au clic.
 */
function drk_youtube( string $url, string $title ): void {
	$id = drk_youtube_id( $url );
	if ( ! $id ) {
		return;
	}
	printf(
		'<button type="button" class="yt" data-yt="%1$s" aria-label="%2$s : %3$s"><img src="https://i.ytimg.com/vi/%1$s/hqdefault.jpg" alt="" loading="lazy" width="480" height="360"><span class="yt__btn" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="#1A5080"><path d="M8 5v14l11-7z"/></svg></span></button>',
		esc_attr( $id ),
		esc_attr( drk_t( 'play' ) ),
		esc_attr( $title )
	);
}

/** Identifiant d'un contenu dans une autre langue (Polylang), sinon null. */
function drk_translation( int $post_id, string $lang ): ?int {
	if ( function_exists( 'pll_get_post' ) ) {
		$t = pll_get_post( $post_id, $lang );
		return $t ? (int) $t : null;
	}
	return null;
}

/** URL de la page d'accueil dans une langue. */
function drk_home_url( string $lang ): string {
	if ( function_exists( 'pll_home_url' ) ) {
		return pll_home_url( $lang );
	}
	return home_url( '/' );
}

/** URL de la page courante dans l'autre langue (repli : accueil). */
function drk_switch_url(): string {
	$other = drk_other_lang();
	if ( function_exists( 'pll_the_languages' ) ) {
		$langs = pll_the_languages( array( 'raw' => 1, 'hide_if_no_translation' => 0 ) );
		if ( is_array( $langs ) && isset( $langs[ $other ]['url'] ) ) {
			return $langs[ $other ]['url'];
		}
	}
	return drk_home_url( $other );
}

/** Image du thème. */
function drk_img( string $file ): string {
	return esc_url( DRK_URI . '/assets/img/' . $file );
}

/** Requête d'un type de contenu dans la langue courante, ordonné. */
function drk_query( string $type, array $args = array() ): WP_Query {
	$defaults = array(
		'post_type'      => $type,
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'no_found_rows'  => true,
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$defaults['lang'] = drk_lang();
	}
	return new WP_Query( array_merge( $defaults, $args ) );
}

/** Icône lecture. */
function drk_play_icon( int $size = 14 ): string {
	return sprintf( '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="#1A5080" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>', $size );
}

/**
 * Texte multi-lignes échappé, avec les plages horaires / numéros isolés en gauche→droite
 * (évite « 16:30 – 8:30 » en arabe).
 */
function drk_text_bidi( string $text ): string {
	$html = esc_html( $text );
	$html = preg_replace( '/(\d[\d:h.\s]*(?:\s*[–-]\s*\d[\d:h.]*)?)/u', '<span class="ltr">$1</span>', $html );
	return nl2br( $html );
}
