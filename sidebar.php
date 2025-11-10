<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package misho_ivy
 */

namespace WP_Rig\WP_Rig;

if ( ! misho_ivy()->is_primary_sidebar_active() ) {
	return;
}

misho_ivy()->print_styles( 'misho-ivy-sidebar', 'misho-ivy-widgets' );

?>
<aside id="secondary" class="primary-sidebar widget-area">
	<div class="sticky-container">
		<?php misho_ivy()->display_primary_sidebar(); ?>
	</div>
</aside><!-- #secondary -->
