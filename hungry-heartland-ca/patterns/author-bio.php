<?php
/**
 * Title: Reporter biography (contributors without an account)
 * Slug: hungry-heartland-ca/author-bio
 * Categories: hhca-stories
 * Keywords: author, reporter, bio, biography, byline, contributor, photographer
 * Description: A short "About the reporter" box for contributors who do not have their own WordPress account. Reporters with accounts get an automatic bio from Users > Profile > Biographical Info.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"About the reporter"},"className":"hh-author-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-author-box" style="padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"is-style-hh-kicker"} -->
<p class="is-style-hh-kicker">About the reporter</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Reporter's name</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"brand-sans"} -->
<p class="has-brand-sans-font-family has-small-font-size">One or two sentences written or approved by the reporter: their program, interests and role on this story.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
