<?php
/**
 * Title: Team member with portrait and biography
 * Slug: hungry-heartland-ca/team-member-portrait
 * Categories: hhca-team
 * Keywords: team, member, portrait, photo, bio, biography, role, linkedin
 * Description: Team card with a portrait, name, role, short biography and optional professional links. Upload the portrait into the empty image; links left without a URL stay hidden. Never add personal or university email addresses.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Team member with portrait"},"className":"hh-team-member","layout":{"type":"default"}} -->
<div class="wp-block-group hh-team-member"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","metadata":{"name":"Portrait (upload a photo)"},"className":"is-style-hh-portrait"} -->
<figure class="wp-block-image size-large is-style-hh-portrait"><img alt="" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":4,"className":"hh-team-member__name"} -->
<h4 class="wp-block-heading hh-team-member__name">Full name</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hh-team-member__role"} -->
<p class="hh-team-member__role">Role on the project</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hh-team-member__bio"} -->
<p class="hh-team-member__bio">A short biography written or approved by the team member.</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"charcoal","iconColorValue":"#20241F","size":"has-small-icon-size","className":"is-style-logos-only","metadata":{"name":"Professional links (optional; empty links stay hidden)"}} -->
<ul class="wp-block-social-links has-small-icon-size has-icon-color is-style-logos-only"><!-- wp:social-link {"service":"linkedin","label":"LinkedIn"} /-->

<!-- wp:social-link {"service":"chain","label":"Portfolio"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->
