<?php
/**
 * Pont Polylang ↔ API REST (Polylang gratuit n'expose pas la langue dans l'API).
 * Champs ajoutés aux pages, spécialités, examens et cas cliniques :
 *  - drk_langue        : 'fr' | 'ar'
 *  - drk_traduction_de : ID du contenu dont celui-ci est la traduction
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	function () {
		if ( ! function_exists( 'pll_set_post_language' ) ) {
			return;
		}
		$types = array( 'page', 'specialite', 'examen', 'cas_clinique' );

		register_rest_field(
			$types,
			'drk_langue',
			array(
				'get_callback'    => fn( $post ) => pll_get_post_language( $post['id'], 'slug' ) ?: null,
				'update_callback' => function ( $value, WP_Post $post ) {
					if ( ! current_user_can( 'edit_post', $post->ID ) || ! in_array( $value, pll_languages_list( array( 'fields' => 'slug' ) ), true ) ) {
						return new WP_Error( 'drk_langue', 'Langue invalide.', array( 'status' => 400 ) );
					}
					pll_set_post_language( $post->ID, $value );
					return true;
				},
				'schema'          => array( 'type' => array( 'string', 'null' ) ),
			)
		);

		register_rest_field(
			$types,
			'drk_traduction_de',
			array(
				'get_callback'    => function ( $post ) {
					return function_exists( 'pll_get_post_translations' ) ? pll_get_post_translations( $post['id'] ) : array();
				},
				'update_callback' => function ( $value, WP_Post $post ) {
					$source = (int) $value;
					if ( ! $source || ! current_user_can( 'edit_post', $post->ID ) || ! current_user_can( 'edit_post', $source ) ) {
						return new WP_Error( 'drk_traduction', 'Traduction invalide.', array( 'status' => 400 ) );
					}
					$translations = pll_get_post_translations( $source );
					$src_lang     = pll_get_post_language( $source, 'slug' );
					$my_lang      = pll_get_post_language( $post->ID, 'slug' );
					if ( ! $src_lang || ! $my_lang || $src_lang === $my_lang ) {
						return new WP_Error( 'drk_traduction', 'Définir d’abord deux langues différentes.', array( 'status' => 400 ) );
					}
					$translations[ $src_lang ] = $source;
					$translations[ $my_lang ]  = $post->ID;
					pll_save_post_translations( $translations );
					return true;
				},
				'schema'          => array( 'type' => array( 'integer', 'object', 'array', 'null' ) ),
			)
		);
	}
);
