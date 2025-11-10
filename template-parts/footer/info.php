<?php
/**
 * Template part for displaying the footer info
 *
 * @package misho_ivy
 */

namespace WP_Rig\WP_Rig;

?>

<div class="site-info">
	<?php print( esc_html__( 'Powered by ', 'misho-ivy' ) ); ?>
	<a target="_blank" href="<?php echo esc_url( __( 'https://wordpress.org/', 'misho-ivy' ) ); ?>">
		<?php print( esc_html__( 'WordPress', 'misho-ivy' ) ); ?></a><span class="sep">. </span>
	<?php
		print( esc_html__( 'Theme ', 'misho-ivy' ) );

		$theme_name = wp_get_theme()->get( 'Name' );
	?>
	<a target="_blank" href="<?php echo esc_url( __( 'https://mishostudio.com/downloads/ivy-wordpress-theme/', 'misho-ivy' ) ); ?>">
		<?php print( esc_html__( $theme_name ) ); ?></a>
	<?php print( esc_html__( ' by ', 'misho-ivy' ) ); ?>
	<a target="_blank" href="<?php echo esc_url( __( 'https://mishostudio.com/', 'misho-ivy' ) ); ?>">
		<?php print( esc_html__( 'Misho Studio' ) ); ?></a>.
</div><!-- .site-info -->
