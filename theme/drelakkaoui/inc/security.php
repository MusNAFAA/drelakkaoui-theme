<?php
/**
 * Durcissement : le site précédent a été compromis pendant des années.
 * Ces réglages réduisent la surface d'attaque côté WordPress.
 * (Le blocage du PHP dans /uploads et DISALLOW_FILE_EDIT sont posés côté serveur.)
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

// XML-RPC : inutile ici, vecteur classique de force brute.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'pings_open', '__return_false', 20 );

// Ne pas annoncer la version de WordPress.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

// Commentaires désactivés partout (site de cabinet médical).
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit-comments.php' );
	}
);
add_action(
	'init',
	function () {
		foreach ( get_post_types() as $t ) {
			if ( post_type_supports( $t, 'comments' ) ) {
				remove_post_type_support( $t, 'comments' );
				remove_post_type_support( $t, 'trackbacks' );
			}
		}
	},
	100
);

// Pas d'énumération des comptes : archives auteur et /wp/v2/users publics fermés.
add_action(
	'template_redirect',
	function () {
		if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

// Message d'erreur de connexion neutre.
add_filter( 'login_errors', fn() => 'Identifiants incorrects.' );

// En-têtes de sécurité.
add_action(
	'send_headers',
	function () {
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
	}
);

// Pas de modification de fichiers depuis l'administration, même si wp-config l'oublie.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
