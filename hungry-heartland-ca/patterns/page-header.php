<?php
/**
 * Title: Page header (title and introduction)
 * Slug: hungry-heartland-ca/page-header
 * Categories: hhca-heroes
 * Keywords: title, header, intro, page heading
 * Description: A simple page opening: small label, large title and an introduction. Use at the top of pages that use the "Designed page" template.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Page header"},"align":"full","className":"hh-page-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-page-header" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-hh-kicker"} -->
<p class="is-style-hh-kicker">Section label</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">Page title</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<p class="has-large-font-size" style="margin-top:var(--wp--preset--spacing--30)">A short introduction to this page.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
