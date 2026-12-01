<?php
/**
 * Title: Watch page
 * Slug: hungry-heartland-ca/page-watch
 * Categories: hhca-pages, hhca-multimedia
 * Keywords: watch, video, documentary, interviews, tv, page
 * Post Types: page
 * Description: Video page. Video-format posts appear automatically; hidden draft sections hold the featured documentary, short vertical videos and outside TV coverage until they are ready.
 *
 * @package HungryHeartlandCA
 */

?>
<?php hhca_page_header_markup( 'Watch', 'Watch', 'Documentaries, interviews, student reporting and video coverage of food insecurity and food access in California\'s Central San Joaquin Valley.' ); ?>

<?php hhca_draft_open( 'Featured documentary (add the video, then set Styles to Default)' ); ?><?php hhca_pattern_markup( 'documentary-feature' ); ?><?php hhca_draft_close(); ?>

<!-- wp:group {"metadata":{"name":"Video stories"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><?php hhca_pattern_markup( 'video-stories' ); ?></div>
<!-- /wp:group -->

<?php echo hhca_tiktok_watch_sections(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<?php echo hhca_media_coverage_section( array( 'video' ), 'Television and outside coverage', 'Television and outside video coverage (add real links, then set Styles to Default)', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<?php hhca_draft_open( 'Editor help: adding videos (always hidden from visitors)' ); ?><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">How videos get onto this page</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"fontFamily":"brand-sans","fontSize":"small"} -->
<ol class="wp-block-list has-brand-sans-font-family has-small-font-size"><!-- wp:list-item -->
<li><strong>Video stories (automatic):</strong> create a post, paste the YouTube/Vimeo link on its own line (or upload an MP4 into a Video block), set a featured image, and in the post sidebar set <em>Format</em> to <em>Video</em>. When published it appears in "Video reporting" above and in Our Stories.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Featured documentary:</strong> fill in the hidden "Featured documentary" section above, then change its Styles to Default.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>TikTok videos:</strong> open the hidden "Selected TikTok videos" section above, paste each TikTok video link into an empty embed, then change that section's Styles to Default. The official TikTok profile (with a plain link underneath) is always shown.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Vertical videos:</strong> use the "Vertical video (phone format)" style on Embed or Video blocks so phone videos are not cropped.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Accessibility:</strong> turn on captions on YouTube/Vimeo, and add a transcript in a Details block for interviews.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --><?php hhca_draft_close(); ?>
