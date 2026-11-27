<?php
/**
 * En-tête.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
$drk_other = drk_other_lang();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#1A5080">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenu"><?php drk_e( 'skip' ); ?></a>

<header class="site-header">
	<div class="container site-header__inner">
		<a class="site-logo" href="<?php echo esc_url( drk_home_url( drk_lang() ) ); ?>">
			<img class="logo-full" src="<?php echo drk_img( 'logo.png' ); ?>" alt="<?php echo esc_attr( drk_t( 'logo_alt' ) ); ?>" width="975" height="149">
			<img class="logo-mobile" src="<?php echo drk_img( 'logo-mobile.png' ); ?>" alt="<?php echo esc_attr( drk_t( 'logo_alt' ) ); ?>" width="360" height="100">
		</a>

		<nav class="main-nav" id="menu-principal" aria-label="<?php echo esc_attr( drk_t( 'nav_label' ) ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'principal',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'drk_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<a class="lang-switch" href="<?php echo esc_url( drk_switch_url() ); ?>" lang="<?php echo esc_attr( $drk_other ); ?>" hreflang="<?php echo esc_attr( $drk_other ); ?>"><?php drk_e( 'lang_name', $drk_other ); ?></a>
			<a class="btn btn--plein btn--petit" href="<?php echo esc_attr( drk_tel_href() ); ?>"><?php drk_e( 'call' ); ?></a>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-principal">
				<span class="sr-only"><?php drk_e( 'menu' ); ?></span>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0F2A44" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
			</button>
		</div>
	</div>
</header>

<main id="contenu">
