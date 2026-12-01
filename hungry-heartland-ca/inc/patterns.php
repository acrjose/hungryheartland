<?php
/**
 * Pattern categories. Patterns themselves live in /patterns and are
 * registered automatically by WordPress from their file headers.
 *
 * In the editor: click "+" (Block Inserter) > Patterns > "Hungry Heartland …".
 *
 * @package HungryHeartlandCA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register pattern categories with names students can recognise.
 */
function hhca_register_pattern_categories() {
	$categories = array(
		'hhca-heroes'     => array(
			__( 'Hungry Heartland: Heroes & page headers', 'hungry-heartland-ca' ),
			__( 'Large photo or video openings and page title sections.', 'hungry-heartland-ca' ),
		),
		'hhca-stories'    => array(
			__( 'Hungry Heartland: Stories & articles', 'hungry-heartland-ca' ),
			__( 'Story lists, featured stories, pull quotes, statistics and article tools.', 'hungry-heartland-ca' ),
		),
		'hhca-multimedia' => array(
			__( 'Hungry Heartland: Video, audio & photography', 'hungry-heartland-ca' ),
			__( 'Documentaries, interviews, audio stories and photo galleries.', 'hungry-heartland-ca' ),
		),
		'hhca-team'       => array(
			__( 'Hungry Heartland: Team', 'hungry-heartland-ca' ),
			__( 'Team members and academic-year team sections.', 'hungry-heartland-ca' ),
		),
		'hhca-resources'  => array(
			__( 'Hungry Heartland: Resources & partners', 'hungry-heartland-ca' ),
			__( 'Resource listings, partner organizations and media coverage.', 'hungry-heartland-ca' ),
		),
		'hhca-sections'   => array(
			__( 'Hungry Heartland: Page sections', 'hungry-heartland-ca' ),
			__( 'Mission, calls to action, social media and section headings.', 'hungry-heartland-ca' ),
		),
		'hhca-pages'      => array(
			__( 'Hungry Heartland: Full page layouts', 'hungry-heartland-ca' ),
			__( 'Complete starting layouts for the main pages of the site.', 'hungry-heartland-ca' ),
		),
	);

	foreach ( $categories as $slug => $labels ) {
		register_block_pattern_category(
			$slug,
			array(
				'label'       => $labels[0],
				'description' => $labels[1],
			)
		);
	}
}
add_action( 'init', 'hhca_register_pattern_categories', 9 );
