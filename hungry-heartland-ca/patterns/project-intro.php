<?php
/**
 * Title: Project introduction and sister project
 * Slug: hungry-heartland-ca/project-intro
 * Categories: hhca-sections, hhca-resources
 * Keywords: about, introduction, kansas state, sister project, hungry heartland, partner
 * Description: Short project introduction beside a card linking to the Hungry Heartland sister project at Kansas State University.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Project introduction"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:paragraph {"className":"is-style-hh-kicker"} -->
<p class="is-style-hh-kicker">About the project</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size">Reporting on hunger in one of the world's most productive farm regions</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">Our California project focuses on the Central San Joaquin Valley, examining the contradiction between agricultural abundance and limited access to nutritious, affordable food.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Through multimedia journalism, documentary filmmaking, photography and research, students explore the experiences of individuals and communities navigating food insecurity. Our reporting highlights challenges and community responses without assigning blame.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-hh-text-link"} -->
<div class="wp-block-button is-style-hh-text-link"><a class="wp-block-button__link wp-element-button" href="<?php echo hhca_url( 'about' ); ?>">Read more about Hungry Heartland California</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:42%"><?php hhca_pattern_markup( 'partner-kansas-state' ); ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
