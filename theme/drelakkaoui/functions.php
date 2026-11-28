<?php
/**
 * Thème Dr El Akkaoui — point d'entrée.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

define( 'DRK_VERSION', '1.0.0.' . (int) filemtime( __DIR__ . '/style.css' ) ); // change à chaque déploiement : force le rechargement du CSS et du JS
define( 'DRK_DIR', get_template_directory() );
define( 'DRK_URI', get_template_directory_uri() );

require DRK_DIR . '/inc/i18n.php';
require DRK_DIR . '/inc/helpers.php';
require DRK_DIR . '/inc/setup.php';
require DRK_DIR . '/inc/cpt.php';
require DRK_DIR . '/inc/meta.php';
require DRK_DIR . '/inc/customizer.php';
require DRK_DIR . '/inc/security.php';
require DRK_DIR . '/inc/polylang.php';
