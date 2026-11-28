<?php
/**
 * Supports du thème, menus, ressources.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_image_size( 'drk-portrait', 920, 1150, true );
		register_nav_menus(
			array(
				'principal' => 'Menu principal',
				'pied'      => 'Menu du pied de page',
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'drk-fonts', 'https://fonts.googleapis.com/css2?family=Readex+Pro:wght@300;400;500;600;700&display=swap', array(), null );
		wp_enqueue_style( 'drk-style', get_stylesheet_uri(), array( 'drk-fonts' ), DRK_VERSION );
		wp_enqueue_script( 'drk-site', DRK_URI . '/assets/js/site.js', array(), DRK_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		// Le thème n'utilise pas les blocs côté visiteur : on retire leur CSS.
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	},
	20
);

/** Préconnexion aux polices. */
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
		}
		return $urls;
	},
	10,
	2
);

/** Pas d'emojis WordPress (scripts inutiles). */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/** Menu de repli si aucun menu n'est assigné : ancres de la page d'accueil. */
function drk_fallback_menu(): void {
	$home  = drk_home_url( drk_lang() );
	$items = 'ar' === drk_lang()
		? array( '#soins' => 'الأمراض', '#examens' => 'الفحوصات', '#videos' => 'الفيديوهات', '#docteur' => 'الطبيب', '#rdv' => 'اتصل بنا' )
		: array( '#soins' => 'Soins', '#examens' => 'Examens', '#videos' => 'Vidéos', '#docteur' => 'Le Docteur', '#rdv' => 'Contact' );
	echo '<ul>';
	foreach ( $items as $anchor => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $home . $anchor ), esc_html( $label ) );
	}
	echo '</ul>';
}

/** Données structurées schema.org (Physician) dans l'en-tête. */
add_action(
	'wp_head',
	function () {
		if ( ! is_front_page() ) {
			return;
		}
		$data = array(
			'@context'  => 'https://schema.org',
			'@type'     => 'Physician',
			'name'      => 'Dr Amine El Akkaoui',
			'medicalSpecialty' => 'Gastroenterologic',
			'telephone' => drk_tel_href() ? str_replace( 'tel:', '', drk_tel_href() ) : '',
			'url'       => home_url( '/' ),
			'image'     => DRK_URI . '/assets/img/logo.png',
			'address'   => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => drk_opt( 'address', true, 'fr' ),
				'addressLocality' => 'Rabat',
				'addressCountry'  => 'MA',
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
);

/**
 * Mesure d'audience Google (Analytics) — uniquement si une balise est renseignée
 * dans Personnaliser › Cabinet, et jamais pour les comptes qui éditent le site.
 */
add_action(
	'wp_head',
	function () {
		$id = strtoupper( trim( drk_opt( 'google_tag' ) ) );
		if ( ! preg_match( '/^(GTM|GT|G)-[A-Z0-9]{4,20}$/', $id ) || current_user_can( 'edit_posts' ) ) {
			return;
		}
		$src = str_starts_with( $id, 'G-' )
			? 'https://www.googletagmanager.com/gtag/js?id=' . $id
			: 'https://www.googletagmanager.com/gtm.js?id=' . $id;
		printf( '<script async src="%s"></script>' . "\n", esc_url( $src ) );
		echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());";
		if ( str_starts_with( $id, 'G-' ) ) {
			printf( "gtag('config','%s');", esc_js( $id ) );
		}
		echo "</script>\n";
	},
	1
);
