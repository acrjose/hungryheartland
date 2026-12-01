<?php
/**
 * Front-end rendering helpers for core blocks.
 *
 * Every feature here is switched on by a CSS class or block style that
 * editors can see in the block sidebar, so behaviour is never hidden in code:
 *
 *   is-style-hh-draft     Group style "Draft – hidden from visitors".
 *   hh-hide-if-empty      Query Loop is removed when it has no posts.
 *   hh-dek                Post Excerpt shows only when a manual excerpt exists.
 *   hh-with-caption       Featured Image shows its Media Library caption/credit.
 *   hh-related-stories    Query Loop shows stories from the same category.
 *   hh-team-years         Group becomes accessible academic-year tabs.
 *   hh-video-hero         Cover gets an accessible pause/play control.
 *
 * @package HungryHeartlandCA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Does a parsed block carry a given class name?
 *
 * @param array  $block Parsed block.
 * @param string $class Class to look for.
 * @return bool
 */
function hhca_block_has_class( $block, $class ) {
	if ( empty( $block['attrs']['className'] ) || ! is_string( $block['attrs']['className'] ) ) {
		return false;
	}
	return in_array( $class, preg_split( '/\s+/', trim( $block['attrs']['className'] ) ), true );
}

/**
 * Is the current visitor someone who edits content (contributor and above)?
 *
 * @return bool
 */
function hhca_viewer_is_editor() {
	return is_user_logged_in() && current_user_can( 'edit_posts' );
}

/**
 * Editors-only notice markup.
 *
 * @param string $message Plain-text message.
 * @return string
 */
function hhca_editor_notice( $message ) {
	return sprintf(
		'<div class="hh-editor-notice" role="note"><span class="hh-editor-notice__label">%1$s</span> %2$s</div>',
		esc_html__( 'Only logged-in editors see this:', 'hungry-heartland-ca' ),
		esc_html( $message )
	);
}

/**
 * Site Logo: show the official logo shipped with the theme when no Site Logo
 * has been chosen yet. As soon as an editor picks one (Appearance > Editor >
 * Header > Site Logo, or Settings), that image is used instead.
 *
 * @param string $content Rendered block HTML (empty when no logo is set).
 * @param array  $block   Parsed block.
 * @return string
 */
function hhca_render_site_logo( $content, $block ) {
	if ( '' !== trim( $content ) ) {
		return $content;
	}
	$width = ! empty( $block['attrs']['width'] ) ? (int) $block['attrs']['width'] : 210;
	return '<div class="wp-block-site-logo">' . hhca_logo_html( 'color', array( 'width' => $width ) ) . '</div>';
}
add_filter( 'render_block_core/site-logo', 'hhca_render_site_logo', 10, 2 );

/**
 * Primary menu: show the logo at the top of the mobile (overlay) menu.
 * Hidden by CSS everywhere except while the overlay is open, and it follows
 * the Site Logo chosen in the editor.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function hhca_render_primary_navigation( $content, $block ) {
	if ( ! hhca_block_has_class( $block, 'hh-primary-nav' ) ) {
		return $content;
	}
	$logo = '<div class="hh-nav-logo">' . hhca_logo_html(
		'color',
		array(
			'width'   => 220,
			'loading' => 'lazy',
			'class'   => 'hh-nav-logo__img',
		)
	) . '</div>';

	return preg_replace_callback(
		'/<div class="wp-block-navigation__responsive-container-content"[^>]*>/',
		static function ( $m ) use ( $logo ) {
			return $m[0] . $logo;
		},
		$content,
		1
	);
}
add_filter( 'render_block_core/navigation', 'hhca_render_primary_navigation', 10, 2 );

/**
 * YouTube embeds use YouTube's privacy-enhanced mode (youtube-nocookie.com):
 * no tracking cookies are set until a visitor presses play. Videos never
 * autoplay.
 *
 * @param string $html oEmbed HTML.
 * @param string $url  Embedded URL.
 * @return string
 */
function hhca_youtube_privacy_mode( $html, $url ) {
	if ( false !== strpos( $html, 'youtube.com/embed/' ) ) {
		$html = str_replace( array( 'https://www.youtube.com/embed/', 'http://www.youtube.com/embed/' ), 'https://www.youtube-nocookie.com/embed/', $html );
		$html = str_replace( 'autoplay=1', 'autoplay=0', $html );
	}
	return $html;
}
add_filter( 'embed_oembed_html', 'hhca_youtube_privacy_mode', 10, 2 );

/**
 * Group blocks: draft sections and script loading.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function hhca_render_group( $content, $block ) {
	if ( hhca_block_has_class( $block, 'is-style-hh-draft' ) && ! hhca_viewer_is_editor() ) {
		return ''; // Normally already skipped by hhca_skip_draft_sections().
	}

	if ( hhca_block_has_class( $block, 'hh-team-years' ) ) {
		wp_enqueue_script( 'hhca-team-years' );
	}

	if ( hhca_block_has_class( $block, 'hh-logo-motion' ) ) {
		wp_enqueue_script( 'hhca-logo-motion' );
	}

	// "Browse by topic": hide until at least one category has published
	// stories (core's Categories block otherwise prints "No categories").
	if ( hhca_block_has_class( $block, 'hh-category-filter' ) && ! preg_match( '/cat-item-\d+/', $content ) ) {
		return '';
	}

	// A whole section (heading, spacing and story list) disappears when
	// none of the story lists inside it found any posts.
	if ( hhca_block_has_class( $block, 'hh-hide-if-empty' ) ) {
		return hhca_hide_if_no_posts( $content, $block );
	}

	return $content;
}

/**
 * Remove rendered HTML that contains no story list items. Editors see a
 * short explanation instead, so they know why a section is not visible.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function hhca_hide_if_no_posts( $content, $block ) {
	if ( false !== strpos( $content, 'wp-block-post-template' ) ) {
		return $content;
	}

	if ( ! hhca_viewer_is_editor() ) {
		return '';
	}

	// Avoid showing two notices for a section and the list inside it.
	if ( false !== strpos( $content, 'hh-editor-notice' ) ) {
		return $content;
	}

	$name = ! empty( $block['attrs']['metadata']['name'] ) ? $block['attrs']['metadata']['name'] : __( 'This story list', 'hungry-heartland-ca' );

	return hhca_editor_notice(
		sprintf(
			/* translators: %s: section name. */
			__( '"%s" is hidden from visitors because there are no matching published posts yet. It will appear automatically once there are.', 'hungry-heartland-ca' ),
			$name
		)
	);
}
add_filter( 'render_block_core/group', 'hhca_render_group', 10, 2 );

/**
 * Skip draft sections entirely for visitors, before anything inside them is
 * rendered (so their images, embeds and scripts never load either).
 *
 * @param string|null $pre    Short-circuit value.
 * @param array       $parsed Parsed block.
 * @return string|null
 */
function hhca_skip_draft_sections( $pre, $parsed ) {
	if ( null === $pre
		&& isset( $parsed['blockName'] ) && 'core/group' === $parsed['blockName']
		&& hhca_block_has_class( $parsed, 'is-style-hh-draft' )
		&& ! hhca_viewer_is_editor()
	) {
		return '';
	}
	return $pre;
}
// Priority 20: core's _wp_add_block_level_preset_styles() runs at 10 and
// always returns null, which would undo an earlier short-circuit.
add_filter( 'pre_render_block', 'hhca_skip_draft_sections', 20, 2 );

/**
 * Cover blocks: load the video-hero control script when needed.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function hhca_render_cover( $content, $block, $instance = null ) {
	if ( hhca_block_has_class( $block, 'hh-video-hero' ) ) {
		wp_enqueue_script( 'hhca-video-hero' );
	}

	// Feature-story header: show the featured image's caption (photo credit).
	if ( hhca_block_has_class( $block, 'hh-feature-header' ) ) {
		$post_id = ( $instance instanceof WP_Block && isset( $instance->context['postId'] ) ) ? $instance->context['postId'] : get_the_ID();
		$thumb   = $post_id ? get_post_thumbnail_id( $post_id ) : 0;
		$caption = $thumb ? wp_get_attachment_caption( $thumb ) : '';
		$end     = strrpos( $content, '</div>' );
		if ( $caption && false !== $end ) {
			$credit  = '<p class="hh-hero__credit">' . wp_kses_post( $caption ) . '</p>';
			$content = substr_replace( $content, $credit, $end, 0 );
		}
	}

	return $content;
}
add_filter( 'render_block_core/cover', 'hhca_render_cover', 10, 3 );

/**
 * Query Loop blocks: hide empty story lists from visitors.
 *
 * Core's Post Template block returns an empty string when there are no
 * posts, so if its wrapper is missing the list is empty.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function hhca_render_query( $content, $block ) {
	if ( hhca_block_has_class( $block, 'hh-related-stories' ) ) {
		remove_filter( 'query_loop_block_query_vars', 'hhca_related_query_vars' );
	}

	if ( ! hhca_block_has_class( $block, 'hh-hide-if-empty' ) ) {
		return $content;
	}

	return hhca_hide_if_no_posts( $content, $block );
}
add_filter( 'render_block_core/query', 'hhca_render_query', 10, 2 );

/**
 * Related stories: before a Query Loop with the class "hh-related-stories"
 * renders, limit it to the current story's categories.
 *
 * @param string|null $pre    Short-circuit value.
 * @param array       $parsed Parsed block.
 * @return string|null
 */
function hhca_pre_render_query( $pre, $parsed ) {
	if ( isset( $parsed['blockName'] ) && 'core/query' === $parsed['blockName'] && hhca_block_has_class( $parsed, 'hh-related-stories' ) ) {
		add_filter( 'query_loop_block_query_vars', 'hhca_related_query_vars' );
	}
	return $pre;
}
add_filter( 'pre_render_block', 'hhca_pre_render_query', 10, 2 );

/**
 * Query vars for "related stories".
 *
 * @param array $vars WP_Query arguments.
 * @return array
 */
function hhca_related_query_vars( $vars ) {
	$post_id = is_singular() ? get_queried_object_id() : 0;
	if ( ! $post_id ) {
		return $vars;
	}

	$exclude              = isset( $vars['post__not_in'] ) ? (array) $vars['post__not_in'] : array();
	$exclude[]            = $post_id;
	$vars['post__not_in'] = array_map( 'absint', $exclude );

	$categories = wp_get_post_categories( $post_id );
	if ( ! empty( $categories ) ) {
		$vars['category__in'] = $categories;
	}

	$vars['ignore_sticky_posts'] = true;
	return $vars;
}

/**
 * Post Excerpt used as an article subtitle ("dek"): only show it when the
 * reporter wrote one by hand. Automatic excerpts would repeat the first
 * paragraph of the story.
 *
 * @param string   $content  Rendered block HTML.
 * @param array    $block    Parsed block.
 * @param WP_Block $instance Block instance.
 * @return string
 */
function hhca_render_post_excerpt( $content, $block, $instance = null ) {
	if ( ! hhca_block_has_class( $block, 'hh-dek' ) ) {
		return $content;
	}
	$post_id = ( $instance instanceof WP_Block && isset( $instance->context['postId'] ) ) ? $instance->context['postId'] : get_the_ID();
	return has_excerpt( $post_id ) ? $content : '';
}
add_filter( 'render_block_core/post-excerpt', 'hhca_render_post_excerpt', 10, 3 );

/**
 * Featured image credit: show the image's Media Library caption below the
 * featured image (e.g. "Photo by Jane Doe / Hungry Heartland California").
 *
 * @param string   $content  Rendered block HTML.
 * @param array    $block    Parsed block.
 * @param WP_Block $instance Block instance.
 * @return string
 */
function hhca_render_featured_image( $content, $block, $instance = null ) {
	if ( '' === $content || ! hhca_block_has_class( $block, 'hh-with-caption' ) ) {
		return $content;
	}

	$post_id = ( $instance instanceof WP_Block && isset( $instance->context['postId'] ) ) ? $instance->context['postId'] : get_the_ID();
	$thumb   = get_post_thumbnail_id( $post_id );
	$caption = $thumb ? wp_get_attachment_caption( $thumb ) : '';
	if ( ! $caption ) {
		return $content;
	}

	$position = strrpos( $content, '</figure>' );
	if ( false === $position ) {
		return $content;
	}

	$figcaption = '<figcaption class="wp-element-caption hh-featured-caption">' . wp_kses_post( $caption ) . '</figcaption>';
	return substr_replace( $content, $figcaption, $position, 0 );
}
add_filter( 'render_block_core/post-featured-image', 'hhca_render_featured_image', 10, 3 );
