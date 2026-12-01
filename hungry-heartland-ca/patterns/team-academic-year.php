<?php
/**
 * Title: Academic year team
 * Slug: hungry-heartland-ca/team-academic-year
 * Categories: hhca-team
 * Keywords: team, academic year, year, cohort, class, students, leadership, tab
 * Description: One academic year's team: project leadership and student team. On the Our Team page, insert it INSIDE "Team by academic year" — each year becomes a tab. Change the heading to the new year (e.g. 2027–2028).
 *
 * @package HungryHeartlandCA
 */

$hhca_card = static function ( $name ) {
	return '<!-- wp:group {"metadata":{"name":' . wp_json_encode( 'Team member: ' . $name ) . '},"className":"hh-team-member","layout":{"type":"default"}} -->
<div class="wp-block-group hh-team-member"><!-- wp:heading {"level":4,"className":"hh-team-member__name"} -->
<h4 class="wp-block-heading hh-team-member__name">' . esc_html( $name ) . '</h4>
<!-- /wp:heading --></div>
<!-- /wp:group -->';
};
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Academic year (change the heading to the year)"},"className":"hh-team-year","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<section class="wp-block-group hh-team-year"><!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-hh-kicker hh-team-year__status"} -->
<p class="is-style-hh-kicker hh-team-year__status">Current Team</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"hh-team-year__heading"} -->
<h2 class="wp-block-heading hh-team-year__heading">2027–2028</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Project leadership"},"className":"hh-team-leadership","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-team-leadership"><!-- wp:heading {"level":3,"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h3 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Project leadership</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"hh-team-grid","layout":{"type":"grid","minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group hh-team-grid"><?php echo $hhca_card( 'Leader name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Student team (drag members to reorder)"},"className":"hh-team-students","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-team-students"><!-- wp:heading {"level":3,"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h3 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Student team</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"hh-team-grid","layout":{"type":"grid","minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group hh-team-grid"><?php echo $hhca_card( 'Student name' ) . "\n\n" . $hhca_card( 'Student name' ) . "\n\n" . $hhca_card( 'Student name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
