<?php
/**
 * Title: Video hero (with photo fallback)
 * Slug: hungry-heartland-ca/hero-video
 * Categories: hhca-heroes, hhca-multimedia
 * Keywords: hero, video, cover, background, documentary, banner
 * Viewport Width: 1400
 * Description: Full-width muted background video with a still photo fallback and a Pause button. Select the Video block inside and Replace it with a short MP4 (under ~10 MB). The Cover's own image is shown to visitors who prefer reduced motion.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:cover {"url":"<?php echo hhca_image( 'hero/hero-orchard-2400.jpg' ); ?>","dimRatio":60,"overlayColor":"charcoal","isUserOverlayColor":true,"focalPoint":{"x":0.72,"y":0.5},"minHeight":80,"minHeightUnit":"vh","contentPosition":"bottom left","metadata":{"name":"Video hero (the Cover image is the still fallback)"},"align":"full","className":"hh-hero hh-video-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left hh-hero hh-video-hero" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60);min-height:80vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo hhca_image( 'hero/hero-orchard-2400.jpg' ); ?>" style="object-position:72% 50%" data-object-fit="cover" data-object-position="72% 50%"/><span aria-hidden="true" class="wp-block-cover__background has-charcoal-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:video {"metadata":{"name":"Background video (muted, no sound needed)"},"className":"hh-hero-video"} -->
<figure class="wp-block-video hh-hero-video"></figure>
<!-- /wp:video -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-hh-kicker","textColor":"natural-cream"} -->
<p class="is-style-hh-kicker has-natural-cream-color has-text-color">Documentary</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"textColor":"white","fontSize":"display"} -->
<h2 class="wp-block-heading has-white-color has-text-color has-display-font-size">Headline for the video story</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"white","fontSize":"large"} -->
<p class="has-white-color has-text-color has-large-font-size">One or two sentences introducing the documentary.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo hhca_url( 'watch' ); ?>">Watch the documentary</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
