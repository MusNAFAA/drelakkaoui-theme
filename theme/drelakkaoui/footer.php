<?php
/**
 * Pied de page.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
	<div class="container site-footer__inner">
		<span><?php drk_e( 'footer_line' ); ?></span>
		<nav aria-label="<?php echo esc_attr( drk_t( 'legal' ) ); ?>">
			<?php if ( drk_opt( 'facebook' ) ) : ?>
				<a href="<?php echo esc_url( drk_opt( 'facebook' ) ); ?>" rel="noopener">Facebook</a>
			<?php endif; ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'pied',
					'container'      => false,
					'depth'          => 1,
					'items_wrap'     => '%3$s',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>
</footer>

<div class="barre-mobile">
	<a class="btn btn--blanc" href="<?php echo esc_attr( drk_tel_href() ); ?>"><?php drk_e( 'call_short' ); ?></a>
	<?php if ( drk_whatsapp_href() ) : ?>
		<a class="btn btn--plein" href="<?php echo esc_url( drk_whatsapp_href() ); ?>" rel="noopener">WhatsApp</a>
	<?php else : ?>
		<a class="btn btn--plein" href="<?php echo esc_url( drk_home_url( drk_lang() ) . '#rdv' ); ?>"><?php drk_e( 'rdv' ); ?></a>
	<?php endif; ?>
</div>

<?php wp_footer(); ?>
</body>
</html>
