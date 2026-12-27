<?php
/**
 * Editor integration: block styles, pattern category and the hero body class.
 * The CSS for every style lives in style.css, keyed on the .is-style-* class.
 * Patterns live in /patterns and are auto-registered by WordPress.
 */

function hannington_block_styles() {
	$styles = array(
		'core/cover'     => array( 'hero' => 'Hero' ),
		'core/button'    => array( 'orange' => 'Orange', 'light' => 'Light' ),
		'core/heading'   => array( 'statement' => 'Statement' ),
		'core/paragraph' => array( 'lead' => 'Lead', 'big-number' => 'Big number (counts up)' ),
		'core/group'     => array( 'section' => 'Section', 'video-frame' => 'Video frame', 'logos' => 'Logos' ),
		'core/columns'   => array( 'cards' => 'Cards' ),
		'core/list'      => array( 'rows' => 'Rows' ),
	);

	foreach ( $styles as $block => $variants ) {
		foreach ( $variants as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}
}
add_action( 'init', 'hannington_block_styles' );

function hannington_pattern_category() {
	register_block_pattern_category( 'hannington', array(
		'label'       => 'Hannington Digital',
		'description' => 'Ready-made sections that match the site design.',
	) );
}
add_action( 'init', 'hannington_pattern_category' );

/**
 * Lay the header over the first block when it is a full-width Hero cover.
 */
function hannington_hero_body_class( $classes ) {
	if ( ! is_singular() ) {
		return $classes;
	}
	foreach ( parse_blocks( get_queried_object()->post_content ) as $block ) {
		if ( empty( $block['blockName'] ) ) {
			continue; // Whitespace between blocks.
		}
		$class = $block['attrs']['className'] ?? '';
		if ( 'core/cover' === $block['blockName'] && 'full' === ( $block['attrs']['align'] ?? '' ) && str_contains( $class, 'is-style-hero' ) ) {
			$classes[] = 'has-hero';
		}
		break;
	}
	return $classes;
}
add_filter( 'body_class', 'hannington_hero_body_class' );
