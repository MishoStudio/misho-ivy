<?php
/**
 * Template part for displaying the header branding
 *
 * @package misho_ivy
 */

namespace WP_Rig\WP_Rig;

?>

<div class="site-branding">
	<?php
	if ( is_front_page() && is_home() ) {
		if ( has_custom_logo() ) {
			if ( function_exists( 'the_custom_logo' ) ) {
				the_custom_logo();
			}
		} else {
		?>
		<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
		<?php
		}
	} else {
		if ( has_custom_logo() ) {
			if ( function_exists( 'the_custom_logo' ) ) {
				the_custom_logo();
			}
		} else {
		?>
		<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
		<?php
		}
	}
	?>

	<?php
	$misho_ivy_description = get_bloginfo( 'description', 'display' );
	if ( $misho_ivy_description || is_customize_preview() ) {
		?>
		<p class="site-description">
			<?php echo $misho_ivy_description; /* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped */ ?>
		</p>
		<?php
	}
	?>
</div><!-- .site-branding -->
