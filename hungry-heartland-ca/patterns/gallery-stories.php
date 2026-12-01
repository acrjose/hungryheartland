<?php
/**
 * Title: Photo essays (posts with the Gallery format)
 * Slug: hungry-heartland-ca/gallery-stories
 * Categories: hhca-multimedia
 * Keywords: gallery, photo essay, photography, query, format
 * Description: Fills itself with published posts whose Format is "Gallery". Hidden from visitors until there is at least one.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Photo essays (posts with Format: Gallery)"},"align":"full","className":"hh-hide-if-empty","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-hide-if-empty" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:query {"queryId":113,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"format":["gallery"]},"align":"wide","className":"hh-story-grid"} -->
<div class="wp-block-query alignwide hh-story-grid"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Photo essays</h2>
<!-- /wp:heading -->

<!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"hh-story-card","layout":{"type":"default"}} -->
<div class="wp-block-group hh-story-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","sizeSlug":"large"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
