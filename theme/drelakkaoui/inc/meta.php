<?php
/**
 * Champs personnalisés : déclaration (REST incluse) et boîtes d'édition.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

/** Définition des champs par type de contenu. type: text | textarea | select | checkbox | posts */
function drk_fields(): array {
	return array(
		'examen'       => array(
			'groupe'     => array( 'label' => 'Groupe', 'type' => 'select', 'options' => array( 'explorer' => 'Explorer et diagnostiquer', 'traiter' => 'Traiter sans chirurgie' ) ),
			'anesthesie' => array( 'label' => 'Anesthésie', 'type' => 'text' ),
			'biopsies'   => array( 'label' => 'Biopsies', 'type' => 'text' ),
			'duree'      => array( 'label' => 'Durée', 'type' => 'text' ),
			'detecte'    => array( 'label' => 'Ce qu’il permet de détecter (une ligne par élément)', 'type' => 'textarea' ),
			'avant'      => array( 'label' => 'Avant l’examen', 'type' => 'textarea' ),
			'jour'       => array( 'label' => 'Le jour de l’examen', 'type' => 'textarea' ),
			'apres'      => array( 'label' => 'Après l’examen', 'type' => 'textarea' ),
			'video'      => array( 'label' => 'Vidéo YouTube liée (URL)', 'type' => 'text' ),
			'video_titre' => array( 'label' => 'Titre de la vidéo liée', 'type' => 'text' ),
			'lies'       => array( 'label' => 'Examens liés', 'type' => 'posts', 'post_type' => 'examen' ),
		),
		'cas_clinique' => array(
			'youtube' => array( 'label' => 'URL YouTube', 'type' => 'text' ),
			'theme'   => array( 'label' => 'Thème (ex. Voies biliaires)', 'type' => 'text' ),
			'une'     => array( 'label' => 'Mettre à la une sur l’accueil', 'type' => 'checkbox' ),
		),
		'page'         => array(
			'hero_titre' => array( 'label' => 'Accueil — titre principal', 'type' => 'text' ),
			'hero_texte' => array( 'label' => 'Accueil — texte d’introduction', 'type' => 'textarea' ),
			'bio'        => array( 'label' => 'Accueil — biographie du Docteur', 'type' => 'textarea' ),
			'parcours'   => array( 'label' => 'Accueil — parcours (une ligne par étape : Année | Texte)', 'type' => 'textarea' ),
			'media'      => array( 'label' => 'Accueil — mention média (ex. passage radio)', 'type' => 'text' ),
			'media_2'    => array( 'label' => 'Accueil — mention média dans l’autre langue', 'type' => 'text' ),
			'galerie'    => array( 'label' => 'Accueil — photos du cabinet (une ligne par photo : ID de l’image | légende ; la première est mise en grand)', 'type' => 'textarea' ),
		),
	);
}

/** Déclaration des métas (exposées à l'API REST pour les éditeurs). */
add_action(
	'init',
	function () {
		foreach ( drk_fields() as $type => $fields ) {
			foreach ( $fields as $key => $f ) {
				register_post_meta(
					$type,
					"_drk_{$key}",
					array(
						'type'              => 'string',
						'single'            => true,
						'show_in_rest'      => true,
						'sanitize_callback' => 'textarea' === $f['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field',
						'auth_callback'     => function () {
							return current_user_can( 'edit_posts' );
						},
					)
				);
			}
		}
	}
);

/** Boîtes d'édition. */
add_action(
	'add_meta_boxes',
	function () {
		foreach ( array_keys( drk_fields() ) as $type ) {
			add_meta_box( 'drk_fields', 'Contenu du site', 'drk_render_box', $type, 'normal', 'high' );
		}
	}
);

function drk_render_box( WP_Post $post ): void {
	$fields = drk_fields()[ $post->post_type ] ?? array();
	wp_nonce_field( 'drk_save', 'drk_nonce' );
	if ( 'page' === $post->post_type ) {
		echo '<p style="color:#555">Ces champs ne servent que sur la page d’accueil (dans chaque langue).</p>';
	}
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $fields as $key => $f ) {
		$id  = "drk_{$key}";
		$val = get_post_meta( $post->ID, "_drk_{$key}", true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . '</label></th><td>';
		switch ( $f['type'] ) {
			case 'textarea':
				printf( '<textarea id="%1$s" name="%1$s" rows="4" class="large-text">%2$s</textarea>', esc_attr( $id ), esc_textarea( $val ) );
				break;
			case 'select':
				printf( '<select id="%1$s" name="%1$s">', esc_attr( $id ) );
				foreach ( $f['options'] as $ok => $ol ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $ok ), selected( $val, $ok, false ), esc_html( $ol ) );
				}
				echo '</select>';
				break;
			case 'checkbox':
				printf( '<input type="checkbox" id="%1$s" name="%1$s" value="1" %2$s>', esc_attr( $id ), checked( $val, '1', false ) );
				break;
			case 'posts':
				$selected = array_filter( array_map( 'intval', explode( ',', (string) $val ) ) );
				$args     = array( 'post_type' => $f['post_type'], 'posts_per_page' => -1, 'post__not_in' => array( $post->ID ), 'orderby' => 'title', 'order' => 'ASC' );
				if ( function_exists( 'pll_get_post_language' ) && pll_get_post_language( $post->ID ) ) {
					$args['lang'] = pll_get_post_language( $post->ID );
				}
				foreach ( get_posts( $args ) as $p ) {
					printf(
						'<label style="display:block;margin:2px 0"><input type="checkbox" name="%1$s[]" value="%2$d" %3$s> %4$s</label>',
						esc_attr( $id ),
						(int) $p->ID,
						checked( in_array( $p->ID, $selected, true ), true, false ),
						esc_html( get_the_title( $p ) )
					);
				}
				break;
			default:
				printf( '<input type="text" id="%1$s" name="%1$s" value="%2$s" class="regular-text" style="width:100%%">', esc_attr( $id ), esc_attr( $val ) );
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action(
	'save_post',
	function ( int $post_id, WP_Post $post ) {
		if ( ! isset( $_POST['drk_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['drk_nonce'] ), 'drk_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( drk_fields()[ $post->post_type ] ?? array() as $key => $f ) {
			$name = "drk_{$key}";
			switch ( $f['type'] ) {
				case 'checkbox':
					$v = isset( $_POST[ $name ] ) ? '1' : '';
					break;
				case 'posts':
					$v = isset( $_POST[ $name ] ) ? implode( ',', array_map( 'intval', (array) wp_unslash( $_POST[ $name ] ) ) ) : '';
					break;
				case 'textarea':
					$v = isset( $_POST[ $name ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $name ] ) ) : '';
					break;
				default:
					$v = isset( $_POST[ $name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $name ] ) ) : '';
			}
			update_post_meta( $post_id, "_drk_{$key}", $v );
		}
	},
	10,
	2
);
