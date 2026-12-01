<?php
/**
 * Title: Audio stories (posts with the Audio format)
 * Slug: hungry-heartland-ca/audio-stories
 * Categories: hhca-multimedia
 * Keywords: audio, listen, podcast, radio, interviews, query, format
 * Description: Fills itself with every published post whose Format is "Audio" (set in the post sidebar). Publishing an audio post adds it here automatically.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:query {"queryId":112,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"format":["audio"]},"metadata":{"name":"Audio stories (posts with Format: Audio)"},"align":"wide","className":"hh-story-list"} -->
<div class="wp-block-query alignwide hh-story-list"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Audio reporting from our team</h2>
<!-- /wp:heading -->

<!-- wp:post-template {"style":{"spacing":{"blockGap":"1.25rem"}}} -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40","top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","sizeSlug":"medium_large"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"72%","className":"hh-story-card"} -->
<div class="wp-block-column hh-story-card" style="flex-basis:72%"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":36} /-->

<!-- wp:group {"className":"hh-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group hh-meta"><!-- wp:post-author-name /-->

<!-- wp:post-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Radio reporting, audio interviews and audio documentaries will appear here as they are published.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
