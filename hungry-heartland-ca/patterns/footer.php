<?php
/**
 * Title: Site footer
 * Slug: hungry-heartland-ca/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: Project description, story categories, project pages, social links and sister-project credit.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","className":"hh-site-footer","backgroundColor":"black","textColor":"natural-cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-site-footer has-natural-cream-color has-black-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:image {"width":"300px","height":"auto","sizeSlug":"full","linkDestination":"custom","metadata":{"name":"White logo (select it, then Replace to change)"},"className":"hh-footer-logo"} -->
<figure class="wp-block-image size-full is-resized hh-footer-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo hhca_brand( 'hhca-logo-white-600.png' ); ?>" alt="Hungry Heartland California" style="width:300px;height:auto"/></a></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"textColor":"heartland-tan","style":{"typography":{"fontStyle":"italic","fontSize":"1.25rem"}}} -->
<p class="has-heartland-tan-color has-text-color" style="font-size:1.25rem;font-style:italic"><?php esc_html_e( 'Learn. Report. Tell the story.', 'hungry-heartland-ca' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"brand-sans"} -->
<p class="has-brand-sans-font-family has-small-font-size"><?php esc_html_e( 'A Fresno State student-led journalism and documentary project exploring food insecurity, food access and community responses in California\'s Central San Joaquin Valley.', 'hungry-heartland-ca' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"brand-sans"} -->
<p class="has-brand-sans-font-family has-small-font-size"><?php esc_html_e( 'A sister project of', 'hungry-heartland-ca' ); ?> <a href="https://hungryheartland.com/"><?php esc_html_e( 'Hungry Heartland at Kansas State University', 'hungry-heartland-ca' ); ?></a>.</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"natural-cream","iconColorValue":"#F3EBDD","className":"is-style-logos-only","metadata":{"name":"Social media links (empty links stay hidden)"}} -->
<ul class="wp-block-social-links has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"<?php echo esc_url( hhca_social_accounts()['instagram']['url'] ); ?>","service":"instagram","label":"Hungry Heartland California on Instagram"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( hhca_social_accounts()['tiktok']['url'] ); ?>","service":"tiktok","label":"Hungry Heartland California on TikTok"} /-->

<!-- wp:social-link {"service":"facebook","label":"Facebook"} /-->

<!-- wp:social-link {"service":"youtube","label":"YouTube"} /-->

<!-- wp:social-link {"service":"chain","label":"Substack"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"fontSize":"x-small","fontFamily":"brand-sans","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"}}} -->
<h2 class="wp-block-heading has-brand-sans-font-family has-x-small-font-size" style="font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'Our reporting', 'hungry-heartland-ca' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","metadata":{"name":"Footer: reporting"},"layout":{"type":"flex","orientation":"vertical"},"fontSize":"small","style":{"spacing":{"blockGap":"0.6rem"}}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'All stories', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'our-stories' ); ?>","kind":"custom"} /-->
<?php foreach ( hhca_reporting_categories() as $hhca_slug => $hhca_cat ) : ?>
<!-- wp:navigation-link {"label":"<?php echo esc_attr( $hhca_cat['name'] ); ?>","url":"<?php echo hhca_category_url( $hhca_slug ); ?>","kind":"custom"} /-->
<?php endforeach; ?>
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"fontSize":"x-small","fontFamily":"brand-sans","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"}}} -->
<h2 class="wp-block-heading has-brand-sans-font-family has-x-small-font-size" style="font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'The project', 'hungry-heartland-ca' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","metadata":{"name":"Footer: project"},"layout":{"type":"flex","orientation":"vertical"},"fontSize":"small","style":{"spacing":{"blockGap":"0.6rem"}}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Watch', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'watch' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Listen', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'listen' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Gallery', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'gallery' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Our Team', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'our-team' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'About', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'about' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Resources', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'resources' ); ?>","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"align":"wide","className":"is-style-wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}}} -->
<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--30)"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"wide","className":"hh-footer-small","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide hh-footer-small"><!-- wp:paragraph -->
<p>&copy; <?php esc_html_e( 'Hungry Heartland California', 'hungry-heartland-ca' ); ?> · @hungryheartlandca</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Student journalism from California\'s Central San Joaquin Valley.', 'hungry-heartland-ca' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
