<?php
/**
 * Title: Beyond the Stories (Instagram and TikTok)
 * Slug: hungry-heartland-ca/social-media
 * Categories: hhca-sections
 * Keywords: instagram, social, follow, tiktok, feed, latest instagram posts, beyond the stories
 * Description: Homepage social section. Instagram first (handle, Follow button, and a live grid of recent posts once the WordPress.com "Latest Instagram Posts" block is connected); TikTok as a secondary link. Until the feed is connected, a clean Instagram card is shown instead — no posts are ever faked.
 *
 * @package HungryHeartlandCA
 */

$hhca_social = hhca_social_accounts();
$hhca_ig     = $hhca_social['instagram'];
$hhca_tt     = $hhca_social['tiktok'];

// On WordPress.com (Jetpack), place the official Latest Instagram Posts block
// ready to connect. Elsewhere (e.g. the local preview) it does not exist, so
// only the fallback card is used.
$hhca_has_feed_block = class_exists( 'WP_Block_Type_Registry' ) && WP_Block_Type_Registry::get_instance()->is_registered( 'jetpack/instagram-gallery' );
?>
<!-- wp:group {"metadata":{"name":"Beyond the Stories (social media)"},"align":"full","className":"hh-social-section","backgroundColor":"soft-cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-social-section has-soft-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:paragraph {"className":"is-style-hh-kicker"} -->
<p class="is-style-hh-kicker">Follow along</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size">Beyond the Stories</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">Follow Hungry Heartland California for student reporting, community stories and behind-the-scenes coverage.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hh-social-handle"} -->
<p class="hh-social-handle"><a href="<?php echo esc_url( $hhca_ig['url'] ); ?>"><?php echo esc_html( $hhca_ig['handle'] ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"hh-button-instagram"} -->
<div class="wp-block-button hh-button-instagram"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $hhca_ig['url'] ); ?>">Follow on Instagram</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-hh-text-link"} -->
<div class="wp-block-button is-style-hh-text-link"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $hhca_tt['url'] ); ?>">Also on TikTok</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%","metadata":{"name":"Instagram feed area"},"className":"hh-social-feed"} -->
<div class="wp-block-column is-vertically-aligned-center hh-social-feed" style="flex-basis:60%"><?php if ( $hhca_has_feed_block ) : ?><!-- wp:jetpack/instagram-gallery {"columns":3,"count":6} /-->

<?php endif; ?><!-- wp:group {"metadata":{"name":"Instagram card (hidden automatically when the live feed shows)"},"className":"hh-instagram-fallback","layout":{"type":"default"}} -->
<div class="wp-block-group hh-instagram-fallback"><!-- wp:social-links {"iconColor":"white","iconColorValue":"#FFFFFF","iconBackgroundColor":"agricultural-green","iconBackgroundColorValue":"#006838","size":"has-huge-icon-size","className":"is-style-default"} -->
<ul class="wp-block-social-links has-huge-icon-size has-icon-color has-icon-background-color is-style-default"><!-- wp:social-link {"url":"<?php echo esc_url( $hhca_ig['url'] ); ?>","service":"instagram","label":"<?php echo esc_attr( $hhca_ig['label'] ); ?>"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size">Latest on Instagram</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Photos, reels and behind-the-scenes moments from our reporting are posted first on Instagram.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hh-instagram-fallback__link"} -->
<p class="hh-instagram-fallback__link"><a href="<?php echo esc_url( $hhca_ig['url'] ); ?>">See the latest posts on <?php echo esc_html( $hhca_ig['handle'] ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Editor help: connect the live Instagram feed (hidden from visitors)"},"className":"is-style-hh-draft","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}},"fontSize":"small","fontFamily":"brand-sans","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-hh-draft has-brand-sans-font-family has-small-font-size" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph -->
<p><strong>Live Instagram feed (WordPress.com):</strong> the Instagram account must be a free <em>professional</em> account (Business or Creator). In this column, add the <strong>Latest Instagram Posts</strong> block above the Instagram card (if it is not already there), click <strong>Connect to Instagram</strong>, log in on Instagram's own window and click <strong>Allow</strong>. Set 6 posts and 3 columns. The card hides itself once photos appear. Never type the Instagram password anywhere else.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
