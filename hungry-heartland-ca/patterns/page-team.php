<?php
/**
 * Title: Our Team page
 * Slug: hungry-heartland-ca/page-team
 * Categories: hhca-pages, hhca-team
 * Keywords: team, our team, meet our team, academic year, staff, students
 * Post Types: page
 * Description: "Meet Our Team" with academic-year tabs. Includes the confirmed 2026–2027 and 2025–2026 teams in their official display order.
 *
 * @package HungryHeartlandCA
 */

/*
 * Confirmed names and display order. Do not alphabetize.
 * Portraits, roles and biographies are added later in the page editor.
 */
$hhca_leadership = array( 'Cheryl Gardner' );

$hhca_years = array(
	array(
		'label'   => '2026–2027',
		'anchor'  => 'team-2026-2027',
		'status'  => 'Current Team',
		'current' => true,
		'members' => array(
			'Erandy Guerrero',
			'Rosita Gomez',
			'Elizabeth Frankland',
			'Nilzae Neri-Udave',
			'Thomas Behn',
			'Lilit Melgar',
			'Janely Chavarin',
			'Mayra Mejia',
			'Jose Severiano',
		),
	),
	array(
		'label'   => '2025–2026',
		'anchor'  => 'team-2025-2026',
		'status'  => 'Previous Team',
		'current' => false,
		'members' => array(
			'Erandy Guerrero',
			'Jerry Hawker',
			'Macario Cordova',
			'Rosita Gomez',
			'Marvin Rodriguez',
			'Alexis Padgett',
		),
	),
);

$hhca_card = static function ( $name ) {
	return '<!-- wp:group {"metadata":{"name":' . wp_json_encode( 'Team member: ' . $name ) . '},"className":"hh-team-member","layout":{"type":"default"}} -->
<div class="wp-block-group hh-team-member"><!-- wp:heading {"level":4,"className":"hh-team-member__name"} -->
<h4 class="wp-block-heading hh-team-member__name">' . esc_html( $name ) . '</h4>
<!-- /wp:heading --></div>
<!-- /wp:group -->';
};

$hhca_cards = static function ( $names ) use ( $hhca_card ) {
	return implode( "\n\n", array_map( $hhca_card, $names ) );
};
?>
<!-- wp:group {"metadata":{"name":"Page header"},"align":"full","className":"hh-page-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-page-header" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-hh-kicker"} -->
<p class="is-style-hh-kicker">Our Team</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">Meet Our Team</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<p class="has-large-font-size" style="margin-top:var(--wp--preset--spacing--30)">Meet the student journalists, producers and faculty behind Hungry Heartland California, past and present.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Team section (expand to see each academic year)"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"Team by academic year (each Group inside is one year/tab)"},"align":"wide","className":"hh-team-years","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide hh-team-years"><?php foreach ( $hhca_years as $hhca_i => $hhca_year ) : ?><?php echo 0 === $hhca_i ? '' : "\n\n"; ?><!-- wp:group {"tagName":"section","metadata":{"name":<?php echo wp_json_encode( 'Academic year ' . $hhca_year['label'] ); ?>},"className":"hh-team-year<?php echo $hhca_year['current'] ? ' is-style-hh-current-year' : ''; ?>","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"},"anchor":"<?php echo esc_attr( $hhca_year['anchor'] ); ?>"} -->
<section id="<?php echo esc_attr( $hhca_year['anchor'] ); ?>" class="wp-block-group hh-team-year<?php echo $hhca_year['current'] ? ' is-style-hh-current-year' : ''; ?>"><!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-hh-kicker hh-team-year__status"} -->
<p class="is-style-hh-kicker hh-team-year__status"><?php echo esc_html( $hhca_year['status'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"hh-team-year__heading"} -->
<h2 class="wp-block-heading hh-team-year__heading"><?php echo esc_html( $hhca_year['label'] ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Project leadership"},"className":"hh-team-leadership","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-team-leadership"><!-- wp:heading {"level":3,"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h3 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Project leadership</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"hh-team-grid","layout":{"type":"grid","minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group hh-team-grid"><?php echo $hhca_cards( $hhca_leadership ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Student team (drag members to reorder)"},"className":"hh-team-students","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-team-students"><!-- wp:heading {"level":3,"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h3 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Student team</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"hh-team-grid","layout":{"type":"grid","minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group hh-team-grid"><?php echo $hhca_cards( $hhca_year['members'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Editor help: managing this page (hidden from visitors)"},"className":"is-style-hh-draft","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"soft-cream","fontSize":"small","fontFamily":"brand-sans","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hh-draft has-soft-cream-background-color has-background has-brand-sans-font-family has-small-font-size" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">How to manage this page</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li><strong>Add a new academic year:</strong> open List View (the icon with three lines at the top left), select "Team by academic year", click the + inside it and choose Patterns › Hungry Heartland: Team › Academic year team. Drag the new year to the top and change its heading (for example 2027–2028).</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Change the current year:</strong> select the new year's section, open Styles in the right sidebar and choose "Current academic year (opens first)". Select last year's section and choose "Default". Change last year's small label from "Current Team" to "Previous Team".</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Reorder members:</strong> drag a member in List View, or select the member card and use the up/down arrows in the toolbar. The order on the page is exactly the order shown in List View.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Add a portrait or biography:</strong> insert "Team member with portrait and biography" next to the name-only card, fill it in, then delete the old card. Upload portraits through the Media Library with alternative text such as "Portrait of Full Name".</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Never delete previous years.</strong> They are the project's history. Do not add email addresses to team cards.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
