<?php
/**
 * Types de contenu : spécialités, examens, cas cliniques (vidéos).
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'specialite',
			array(
				'labels'       => array(
					'name'          => 'Spécialités',
					'singular_name' => 'Spécialité',
					'add_new_item'  => 'Ajouter une spécialité',
					'edit_item'     => 'Modifier la spécialité',
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-heart',
				'menu_position' => 20,
				'supports'     => array( 'title', 'excerpt', 'page-attributes' ),
			)
		);

		register_post_type(
			'examen',
			array(
				'labels'        => array(
					'name'          => 'Examens',
					'singular_name' => 'Examen',
					'add_new_item'  => 'Ajouter un examen',
					'edit_item'     => 'Modifier l’examen',
					'all_items'     => 'Tous les examens',
				),
				'public'        => true,
				'has_archive'   => 'examens',
				'rewrite'       => array( 'slug' => 'examens', 'with_front' => false ),
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-clipboard',
				'menu_position' => 21,
				'supports'      => array( 'title', 'editor', 'excerpt', 'page-attributes', 'revisions', 'custom-fields' ),
			)
		);

		register_post_type(
			'cas_clinique',
			array(
				'labels'        => array(
					'name'          => 'Cas cliniques',
					'singular_name' => 'Cas clinique',
					'add_new_item'  => 'Ajouter une vidéo',
					'edit_item'     => 'Modifier la vidéo',
					'all_items'     => 'Toutes les vidéos',
				),
				'public'        => true,
				'has_archive'   => 'videos',
				'rewrite'       => array( 'slug' => 'videos', 'with_front' => false ),
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-video-alt3',
				'menu_position' => 22,
				'supports'      => array( 'title', 'editor', 'page-attributes', 'custom-fields' ),
			)
		);
	}
);

/** Rendre ces types traduisibles dans Polylang. */
add_filter(
	'pll_get_post_types',
	function ( $types, $is_settings ) {
		foreach ( array( 'specialite', 'examen', 'cas_clinique' ) as $t ) {
			$types[ $t ] = $t;
		}
		return $types;
	},
	10,
	2
);

/** Archives : tout afficher, dans l'ordre choisi. */
add_action(
	'pre_get_posts',
	function ( WP_Query $q ) {
		if ( ! is_admin() && $q->is_main_query() && ( $q->is_post_type_archive( 'examen' ) || $q->is_post_type_archive( 'cas_clinique' ) ) ) {
			$q->set( 'posts_per_page', -1 );
			$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		}
	}
);

/** Réécritures à jour quand on active le thème. */
add_action( 'after_switch_theme', 'flush_rewrite_rules' );

/** Titres des archives dans la langue du visiteur. */
add_filter(
	'post_type_archive_title',
	function ( $title, $post_type ) {
		return array(
			'examen'       => drk_t( 'examens' ),
			'cas_clinique' => drk_t( 'videos' ),
		)[ $post_type ] ?? $title;
	},
	10,
	2
);
