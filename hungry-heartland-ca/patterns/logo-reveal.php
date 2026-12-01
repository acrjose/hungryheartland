<?php
/**
 * Title: Animated logo reveal (optional)
 * Slug: hungry-heartland-ca/logo-reveal
 * Categories: hhca-heroes, hhca-sections
 * Keywords: logo, animation, animated, video, intro, brand, reveal, motion
 * Viewport Width: 1400
 * Description: The official 5-second logo animation on black. Plays once when it scrolls into view, shows the still logo to visitors who prefer reduced motion, and has a Replay button. Optional: not used on any page by default.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Animated logo reveal (5-second brand animation on black)"},"align":"full","className":"hh-logo-motion","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-logo-motion has-white-color has-black-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:video {"metadata":{"name":"Logo animation video (the poster is the still logo)"},"className":"hh-logo-motion__video"} -->
<figure class="wp-block-video hh-logo-motion__video"><video muted poster="<?php echo hhca_brand( 'hhca-logo-reveal-poster.png' ); ?>" src="<?php echo hhca_brand( 'hhca-logo-reveal.mp4' ); ?>" playsinline></video></figure>
<!-- /wp:video --></div>
<!-- /wp:group -->
