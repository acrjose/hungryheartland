<?php
/**
 * Title: Section heading with link
 * Slug: hungry-heartland-ca/section-heading
 * Categories: hhca-sections
 * Keywords: heading, title, section, label, rule
 * Description: Small uppercase section title with a rule, and an optional "See all" link on the right.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"align":"wide","className":"hh-section-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide hh-section-head"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Section title</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="<?php echo hhca_url( 'our-stories' ); ?>">See all →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
