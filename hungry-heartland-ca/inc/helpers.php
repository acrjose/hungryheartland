<?php
/**
 * Small helper functions used by patterns.
 *
 * @package HungryHeartlandCA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of a page on this site, e.g. hhca_url( 'our-stories' ).
 * Uses home_url() so links keep working if the site moves to a new domain.
 *
 * @param string $path Path relative to the site root.
 * @return string
 */
function hhca_url( $path = '' ) {
	$path = trim( $path, '/' );
	return esc_url( home_url( '' === $path ? '/' : '/' . $path . '/' ) );
}

/**
 * Link to a category archive by slug, with a safe fallback when the
 * category has not been created yet.
 *
 * @param string $slug Category slug.
 * @return string
 */
function hhca_category_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			return esc_url( $link );
		}
	}
	return hhca_url( 'category/' . $slug );
}

/**
 * URL of an image that ships with the theme (placeholders, icons).
 *
 * @param string $file File name inside assets/images/.
 * @return string
 */
function hhca_image( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . ltrim( $file, '/' ) ) );
}

/**
 * Print the block markup of another theme pattern. Used by the full-page
 * layout patterns so pages created by Site setup contain real, editable
 * blocks (not references to theme files that would vanish with the theme).
 *
 * @param string $slug Pattern slug without the "hungry-heartland-ca/" prefix.
 */
function hhca_pattern_markup( $slug ) {
	echo hhca_get_pattern_markup( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted block markup from the theme's own pattern files.
}

/**
 * Return the block markup of another theme pattern.
 *
 * @param string $slug Pattern slug without the "hungry-heartland-ca/" prefix.
 * @return string
 */
function hhca_get_pattern_markup( $slug ) {
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'hungry-heartland-ca/' . $slug );
	return ( $pattern && ! empty( $pattern['content'] ) ) ? $pattern['content'] : '';
}

/**
 * Print a page header (label, H1 title, introduction) as block markup.
 *
 * @param string $kicker Small label above the title.
 * @param string $title  Page title (the page's only H1).
 * @param string $intro  Introduction paragraph.
 */
function hhca_page_header_markup( $kicker, $title, $intro ) {
	?>
<!-- wp:group {"metadata":{"name":"Page header"},"align":"full","className":"hh-page-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-page-header" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-hh-kicker"} -->
<p class="is-style-hh-kicker"><?php echo esc_html( $kicker ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php echo esc_html( $title ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<p class="has-large-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html( $intro ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
	<?php
}

/**
 * Open a full-width section that uses the "Draft – hidden from visitors"
 * style. Close it with hhca_draft_close().
 *
 * @param string $name Name shown in the editor's List View.
 */
function hhca_draft_open( $name ) {
	echo '<!-- wp:group {"metadata":{"name":' . wp_json_encode( 'Hidden draft: ' . $name ) . '},"align":"full","className":"is-style-hh-draft","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->' . "\n";
	echo '<div class="wp-block-group alignfull is-style-hh-draft" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">';
}

/**
 * Close a section opened with hhca_draft_open().
 */
function hhca_draft_close() {
	echo '</div>' . "\n" . '<!-- /wp:group -->';
}

/**
 * URL of an official brand file shipped with the theme (logos, icon,
 * favicons, logo reveal video). These are the optimized production copies
 * made from the originals in the project's "02 - Media/Branding" folder.
 *
 * @param string $file File name inside assets/brand/.
 * @return string
 */
function hhca_brand( $file ) {
	return esc_url( get_theme_file_uri( 'assets/brand/' . ltrim( $file, '/' ) ) );
}

/**
 * Official logo as an <img> link to the home page. Used as a fallback when
 * no Site Logo has been chosen in the editor, and inside the mobile menu.
 *
 * If the editor has set a Site Logo (Appearance > Editor > Header, or the
 * Customizer), that image is used; otherwise the official color logo shipped
 * with the theme.
 *
 * @param string $variant 'color' (for light backgrounds) or 'white'.
 * @param array  $args    Optional: class, width, link (bool), loading.
 * @return string
 */
function hhca_logo_html( $variant = 'color', $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'   => 'custom-logo',
			'width'   => 0,
			'link'    => true,
			'loading' => 'eager',
		)
	);

	$alt = get_bloginfo( 'name' );
	if ( 'color' === $variant && has_custom_logo() ) {
		$id  = (int) get_theme_mod( 'custom_logo' );
		$src = wp_get_attachment_image_url( $id, 'full' );
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ?: $alt;
	} else {
		$src = hhca_brand( 'hhca-logo-' . ( 'white' === $variant ? 'white' : 'color' ) . '-600.png' );
	}

	$ratio  = 2.97; // Logo artboard aspect ratio (see assets/brand/assets.json).
	$width  = (int) $args['width'];
	$img    = sprintf(
		'<img src="%1$s" alt="%2$s" class="%3$s"%4$s loading="%5$s" decoding="async">',
		esc_url( $src ),
		esc_attr( $alt ),
		esc_attr( $args['class'] ),
		$width ? sprintf( ' width="%d" height="%d"', $width, (int) round( $width / $ratio ) ) : '',
		esc_attr( $args['loading'] )
	);

	if ( ! $args['link'] ) {
		return $img;
	}
	return sprintf( '<a href="%1$s" class="custom-logo-link" rel="home">%2$s</a>', esc_url( home_url( '/' ) ), $img );
}

/**
 * The four reporting categories. Used by the setup screen and by the
 * homepage "Reporting categories" pattern. Editors can rename categories and
 * change their descriptions in Posts > Categories at any time.
 *
 * @return array<string, array{name:string, description:string}>
 */
function hhca_reporting_categories() {
	return array(
		'government-policy'       => array(
			'name'        => __( 'Government & Policy', 'hungry-heartland-ca' ),
			'description' => __( 'Legislation, public assistance programs and government policies shaping food access.', 'hungry-heartland-ca' ),
		),
		'nonprofits-organizations' => array(
			'name'        => __( 'Nonprofits & Organizations', 'hungry-heartland-ca' ),
			'description' => __( 'Nonprofit agencies and programs working to address food insecurity.', 'hungry-heartland-ca' ),
		),
		'community-faith'         => array(
			'name'        => __( 'Community & Faith', 'hungry-heartland-ca' ),
			'description' => __( 'Community gardens, faith-based organizations and local initiatives supporting their communities.', 'hungry-heartland-ca' ),
		),
		'people-personal-stories' => array(
			'name'        => __( 'People & Personal Stories', 'hungry-heartland-ca' ),
			'description' => __( 'Individual experiences, challenges and responses to food insecurity.', 'hungry-heartland-ca' ),
		),
	);
}
