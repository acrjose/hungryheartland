<?php
/**
 * Block styles: extra looks for core blocks, chosen in the editor sidebar
 * under Block > Styles. Their CSS lives in assets/css/theme.css.
 *
 * @package HungryHeartlandCA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register block styles.
 */
function hhca_register_block_styles() {
	$styles = array(
		'core/group'     => array(
			// Hides a section from the public while editors keep working on it.
			'hh-draft'        => __( 'Draft – hidden from visitors', 'hungry-heartland-ca' ),
			// Marks the academic year that opens first on the Our Team page.
			'hh-current-year' => __( 'Current academic year (opens first)', 'hungry-heartland-ca' ),
			'hh-panel'        => __( 'Cream panel', 'hungry-heartland-ca' ),
		),
		'core/paragraph' => array(
			'hh-kicker' => __( 'Kicker (small label above a headline)', 'hungry-heartland-ca' ),
			'hh-dek'    => __( 'Subtitle / standfirst', 'hungry-heartland-ca' ),
			'hh-credit' => __( 'Photo or video credit', 'hungry-heartland-ca' ),
			'hh-note'   => __( 'Editor\'s note / correction', 'hungry-heartland-ca' ),
		),
		'core/heading'   => array(
			'hh-section-title' => __( 'Section title with rule', 'hungry-heartland-ca' ),
		),
		'core/image'     => array(
			'hh-portrait' => __( 'Team portrait', 'hungry-heartland-ca' ),
		),
		'core/embed'     => array(
			'hh-vertical' => __( 'Vertical video (phone format)', 'hungry-heartland-ca' ),
		),
		'core/video'     => array(
			'hh-vertical' => __( 'Vertical video (phone format)', 'hungry-heartland-ca' ),
		),
		'core/list'      => array(
			'hh-sources' => __( 'Sources and references', 'hungry-heartland-ca' ),
		),
		'core/button'    => array(
			'hh-text-link' => __( 'Text link with arrow', 'hungry-heartland-ca' ),
		),
	);

	foreach ( $styles as $block => $block_styles ) {
		foreach ( $block_styles as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'hhca_register_block_styles' );
