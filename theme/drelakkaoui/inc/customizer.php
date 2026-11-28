<?php
/**
 * Personnaliser > Cabinet : coordonnées et informations pratiques (FR / AR).
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( WP_Customize_Manager $c ) {
		$c->add_section( 'drk_cabinet', array( 'title' => 'Cabinet', 'priority' => 30 ) );

		$fields = array(
			'phone'      => array( 'Téléphone (affiché)', 'text', '05 37 29 43 29' ),
			'whatsapp'   => array( 'WhatsApp (numéro, facultatif)', 'text', '' ),
			'email'      => array( 'Email (facultatif)', 'text', '' ),
			'address_fr' => array( 'Adresse — français', 'textarea', '' ),
			'address_ar' => array( 'Adresse — arabe', 'textarea', '' ),
			'hours_fr'   => array( 'Horaires — français (une ligne par plage)', 'textarea', "Lundi au vendredi, 8h30 – 16h30\nSamedi, 9h00 – 13h00" ),
			'hours_ar'   => array( 'Horaires — arabe (une ligne par plage)', 'textarea', "من الاثنين إلى الجمعة، 8:30 – 16:30\nالسبت، 9:00 – 13:00" ),
			'booking_fr' => array( 'Prise de rendez-vous — texte FR (facultatif)', 'text', '' ),
			'booking_ar' => array( 'Prise de rendez-vous — texte AR (facultatif)', 'text', '' ),
			'map'        => array( 'Lien d’intégration Google Maps (URL « src » de l’iframe)', 'url', '' ),
			'facebook'   => array( 'Page Facebook', 'url', 'https://www.facebook.com/drelakkaoui/' ),
			'urgence'    => array( 'Numéro d’urgence', 'text', '141' ),
			'google_tag' => array( 'Balise Google (ex. GTM-XXXXXXX ou G-XXXXXXX) — vide = pas de mesure d’audience', 'text', '' ),
		);

		foreach ( $fields as $key => [ $label, $type, $default ] ) {
			$sanitize = array(
				'url'      => 'esc_url_raw',
				'textarea' => 'sanitize_textarea_field',
			)[ $type ] ?? 'sanitize_text_field';
			$c->add_setting( "drk_{$key}", array( 'default' => $default, 'sanitize_callback' => $sanitize ) );
			$c->add_control( "drk_{$key}", array( 'label' => $label, 'section' => 'drk_cabinet', 'type' => 'url' === $type ? 'url' : $type ) );
		}
	}
);

/** Valeurs par défaut quand rien n'a encore été saisi. */
add_filter(
	'theme_mod_drk_hours_fr',
	fn( $v ) => $v ?: "Lundi au vendredi, 8h30 – 16h30\nSamedi, 9h00 – 13h00"
);
add_filter(
	'theme_mod_drk_hours_ar',
	fn( $v ) => $v ?: "من الاثنين إلى الجمعة، 8:30 – 16:30\nالسبت، 9:00 – 13:00"
);
add_filter( 'theme_mod_drk_urgence', fn( $v ) => $v ?: '141' );
add_filter( 'theme_mod_drk_facebook', fn( $v ) => $v ?: 'https://www.facebook.com/drelakkaoui/' );
