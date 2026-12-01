<?php
/**
 * Title: Latest stories (lead story and supporting stories)
 * Slug: hungry-heartland-ca/latest-stories
 * Categories: hhca-stories
 * Keywords: latest, recent, news, posts, lead, stories, query
 * Description: Fills itself with the newest published posts: one large lead story beside four supporting stories. Sticky (featured) posts are left out so they are not shown twice. Hidden from visitors until posts exist.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Latest stories (fills automatically)"},"align":"full","className":"hh-hide-if-empty","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-hide-if-empty" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"hh-section-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide hh-section-head"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Latest stories</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="<?php echo hhca_url( 'our-stories' ); ?>">All stories →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:query {"queryId":102,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"metadata":{"name":"Lead story (newest post)"},"className":"hh-lead-story"} -->
<div class="wp-block-query hh-lead-story"><!-- wp:post-template -->
<!-- wp:group {"className":"hh-story-card","layout":{"type":"default"}} -->
<div class="wp-block-group hh-story-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"large"} /-->

<!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":36} /-->

<!-- wp:group {"className":"hh-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group hh-meta"><!-- wp:post-author-name /-->

<!-- wp:post-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:query {"queryId":103,"query":{"perPage":4,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"metadata":{"name":"Supporting stories (next four posts)"},"className":"hh-story-list"} -->
<div class="wp-block-query hh-story-list"><!-- wp:post-template {"style":{"spacing":{"blockGap":"1.25rem"}}} -->
<!-- wp:group {"className":"hh-story-card","layout":{"type":"default"}} -->
<div class="wp-block-group hh-story-card"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:group {"className":"hh-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group hh-meta"><!-- wp:post-author-name /-->

<!-- wp:post-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
