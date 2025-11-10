<?php
/**
 * Template part for displaying a pagination
 *
 * @package misho_ivy
 */

namespace WP_Rig\WP_Rig;

the_posts_pagination(
	[
		'mid_size'           => 2,
		'prev_text'          => _x( 'Previous', 'previous set of search results', 'misho-ivy' ),
		'next_text'          => _x( 'Next', 'next set of search results', 'misho-ivy' ),
		'screen_reader_text' => __( 'Page navigation', 'misho-ivy' ),
	]
);
