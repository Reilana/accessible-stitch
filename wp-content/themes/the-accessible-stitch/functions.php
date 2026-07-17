<?php
/**
 * The Accessible Stitch child theme.
 *
 * Adds a meta description to the head. The front page gets a hand-written
 * description; other pages and posts get one generated from their excerpt.
 */

add_action(
	'wp_head',
	function () {
		$description = '';

		if ( is_front_page() ) {
			$description = 'Crochet and needlework guides for people who are blind or have low vision. Tools, techniques, and workarounds that work by ear and by hand.';
		} elseif ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post ) {
				$description = wp_strip_all_tags( get_the_excerpt( $post ), true );
				$description = wp_html_excerpt( $description, 155, '…' );
			}
		}

		if ( '' !== $description ) {
			printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
		}
	},
	5
);
