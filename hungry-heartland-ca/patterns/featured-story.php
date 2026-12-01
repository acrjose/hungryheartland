<?php
/**
 * Title: Featured story (sticky post)
 * Slug: hungry-heartland-ca/featured-story
 * Categories: hhca-stories, featured
 * Keywords: featured, sticky, lead, top story, highlight
 * Description: Shows the most recent post marked "Sticky" (in the post sidebar: Status > Stick to the top of the blog). Change the featured story without touching this page. Hidden from visitors when no post is sticky.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Featured story (choose with the Sticky checkbox on a post)"},"align":"full","className":"hh-hide-if-empty","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-hide-if-empty" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:query {"queryId":101,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"only","inherit":false},"align":"wide","className":"hh-featured-story"} -->
<div class="wp-block-query alignwide hh-featured-story"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Featured reporting</h2>
<!-- /wp:heading -->

<!-- wp:post-template -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"full"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%","className":"hh-story-card"} -->
<div class="wp-block-column is-vertically-aligned-center hh-story-card" style="flex-basis:40%"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":40} /-->

<!-- wp:group {"className":"hh-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group hh-meta"><!-- wp:post-author-name /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->

<!-- wp:read-more {"content":"Read Story","className":"hh-read-more"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
