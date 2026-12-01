<?php
/**
 * Title: Photography hero
 * Slug: hungry-heartland-ca/hero-photo
 * Categories: hhca-heroes, featured
 * Keywords: hero, cover, photo, orchard, header, banner, home
 * Viewport Width: 1400
 * Description: Full-width photograph with a darkening overlay, optional white logo, headline, introduction and buttons. Replace the photo with the toolbar's Replace button; adjust darkness under Overlay opacity.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:cover {"url":"<?php echo hhca_image( 'hero/hero-orchard-2400.jpg' ); ?>","dimRatio":60,"overlayColor":"charcoal","isUserOverlayColor":true,"focalPoint":{"x":0.72,"y":0.5},"minHeight":86,"minHeightUnit":"vh","contentPosition":"bottom left","metadata":{"name":"Photography hero"},"align":"full","className":"hh-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left hh-hero" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60);min-height:86vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo hhca_image( 'hero/hero-orchard-2400.jpg' ); ?>" style="object-position:72% 50%" data-object-fit="cover" data-object-position="72% 50%"/><span aria-hidden="true" class="wp-block-cover__background has-charcoal-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:image {"width":"380px","height":"auto","sizeSlug":"full","metadata":{"name":"White logo (select it, then Replace to change)"},"className":"hh-hero__logo"} -->
<figure class="wp-block-image size-full is-resized hh-hero__logo"><img src="<?php echo hhca_brand( 'hhca-logo-white-1200.png' ); ?>" alt="Hungry Heartland California" style="width:380px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":1,"textColor":"white","fontSize":"display"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-display-font-size">In the heart of abundance, hunger still exists.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"white","fontSize":"large"} -->
<p class="has-white-color has-text-color has-large-font-size">California's Central Valley is one of the most productive agricultural regions in the world. Yet many of its communities struggle to access affordable, nutritious food.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"natural-cream"} -->
<p class="has-natural-cream-color has-text-color">Hungry Heartland California is a Fresno State student-led journalism and documentary project exploring this contradiction through research, reporting and authentic storytelling.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo hhca_url( 'our-stories' ); ?>">Explore Our Stories</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo hhca_url( 'about' ); ?>">About the project</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"hh-hero__credit","textColor":"white"} -->
<p class="hh-hero__credit has-white-color has-text-color">Image: Adobe Stock</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
