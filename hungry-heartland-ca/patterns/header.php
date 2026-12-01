<?php
/**
 * Title: Site header
 * Slug: hungry-heartland-ca/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Utility bar, logo or site title, primary navigation and search.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"className":"hh-site-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group hh-site-header"><!-- wp:group {"metadata":{"name":"Utility bar"},"align":"full","className":"hh-utility-bar","backgroundColor":"deep-green","textColor":"natural-cream","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-utility-bar has-natural-cream-color has-deep-green-background-color has-text-color has-background"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"0.4rem","bottom":"0.4rem"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="padding-top:0.4rem;padding-bottom:0.4rem"><!-- wp:paragraph {"className":"hh-utility-bar__about"} -->
<p class="hh-utility-bar__about"><?php esc_html_e( 'A Fresno State student-led journalism and documentary project', 'hungry-heartland-ca' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"never","metadata":{"name":"Secondary menu"},"className":"hh-utility-nav","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Resources', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'resources' ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation -->

<!-- wp:social-links {"iconColor":"natural-cream","iconColorValue":"#F3EBDD","size":"has-small-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"0.6rem"}}}} -->
<ul class="wp-block-social-links has-small-icon-size has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"<?php echo esc_url( hhca_social_accounts()['instagram']['url'] ); ?>","service":"instagram","label":"Hungry Heartland California on Instagram"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( hhca_social_accounts()['tiktok']['url'] ); ?>","service":"tiktok","label":"Hungry Heartland California on TikTok"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Masthead"},"align":"wide","className":"hh-masthead","style":{"spacing":{"padding":{"top":"0.9rem","bottom":"0.9rem"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide hh-masthead" style="padding-top:0.9rem;padding-bottom:0.9rem"><!-- wp:group {"metadata":{"name":"Logo (change it in the Site Logo block)"},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":210} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"metadata":{"name":"Primary menu"},"className":"hh-primary-nav","layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"blockGap":"1.35rem"}}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Home', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url(); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Our Stories', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'our-stories' ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Watch', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'watch' ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Listen', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'listen' ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Gallery', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'gallery' ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Our Team', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'our-team' ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'About', 'hungry-heartland-ca' ); ?>","url":"<?php echo hhca_url( 'about' ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'hungry-heartland-ca' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search stories', 'hungry-heartland-ca' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'hungry-heartland-ca' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
