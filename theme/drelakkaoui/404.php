<?php
/**
 * Page introuvable.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container page-simple" style="text-align:center;padding-block:96px">
	<img src="<?php echo drk_img( 'stomach-mark.png' ); ?>" alt="" width="68" height="72" style="margin:0 auto 24px">
	<h1><?php drk_e( 'not_found' ); ?></h1>
	<p style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-block-start:24px">
		<a class="btn btn--plein" href="<?php echo esc_url( drk_home_url( drk_lang() ) ); ?>"><?php drk_e( 'back_home' ); ?></a>
		<a class="btn btn--ligne" href="<?php echo esc_attr( drk_tel_href() ); ?>"><?php drk_e( 'call' ); ?></a>
	</p>
</div>
<?php
get_footer();
