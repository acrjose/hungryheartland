<?php
/**
 * Title: Story grid (editorial article grid)
 * Slug: hungry-heartland-ca/story-grid
 * Categories: hhca-stories
 * Keywords: grid, stories, posts, articles, query, category
 * Description: A three-column grid of the newest stories. Select the story list and use the sidebar "Filters" to show only one category, tag or author. Hidden from visitors when empty.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Story grid"},"align":"full","className":"hh-hide-if-empty","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-hide-if-empty" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:query {"queryId":104,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"hh-story-grid"} -->
<div class="wp-block-query alignwide hh-story-grid"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">More stories</h2>
<!-- /wp:heading -->

<!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"hh-story-card","layout":{"type":"default"}} -->
<div class="wp-block-group hh-story-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"large"} /-->

<!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->

<!-- wp:group {"className":"hh-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group hh-meta"><!-- wp:post-author-name /-->

<!-- wp:post-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
