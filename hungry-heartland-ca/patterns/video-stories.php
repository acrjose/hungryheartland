<?php
/**
 * Title: Video stories (posts with the Video format)
 * Slug: hungry-heartland-ca/video-stories
 * Categories: hhca-multimedia
 * Keywords: video, watch, documentary, interviews, query, format
 * Description: Fills itself with every published post whose Format is "Video" (set in the post sidebar). Publishing a video post adds it here automatically.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:query {"queryId":111,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"format":["video"]},"metadata":{"name":"Video stories (posts with Format: Video)"},"align":"wide","className":"hh-story-grid"} -->
<div class="wp-block-query alignwide hh-story-grid"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Video reporting from our team</h2>
<!-- /wp:heading -->

<!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"hh-story-card","layout":{"type":"default"}} -->
<div class="wp-block-group hh-story-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","sizeSlug":"large"} /-->

<!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->

<!-- wp:group {"className":"hh-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group hh-meta"><!-- wp:post-author-name /-->

<!-- wp:post-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Documentaries, interviews and video reporting will appear here as they are published. In the meantime, follow <a href="https://www.instagram.com/hungryheartlandca/">@hungryheartlandca</a> on Instagram.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
