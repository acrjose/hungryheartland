<?php
/**
 * Theme supports, stylesheets and scripts.
 *
 * @package HungryHeartlandCA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme supports.
 * Block themes already receive post thumbnails, responsive embeds, HTML5
 * markup, feed links and editor styles automatically.
 */
function hhca_theme_supports() {
	load_theme_textdomain( 'hungry-heartland-ca', get_template_directory() . '/languages' );

	// Post formats let a story appear automatically on the Watch (video),
	// Listen (audio) and Gallery (gallery) pages. "Link" is used for
	// external media coverage. Set it in the post sidebar under "Format".
	add_theme_support( 'post-formats', array( 'video', 'audio', 'gallery', 'link' ) );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Front-end styles are also loaded inside the block editor so editors
	// see what visitors will see.
	add_editor_style( 'assets/css/theme.css' );
}
add_action( 'after_setup_theme', 'hhca_theme_supports' );

/**
 * Front-end stylesheet and (registered, not yet loaded) scripts.
 * The two scripts are only loaded on pages that actually use them;
 * see inc/render-filters.php.
 */
function hhca_enqueue_assets() {
	wp_enqueue_style(
		'hhca-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		HHCA_VERSION
	);

	wp_register_script(
		'hhca-team-years',
		get_theme_file_uri( 'assets/js/team-years.js' ),
		array(),
		HHCA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_register_script(
		'hhca-video-hero',
		get_theme_file_uri( 'assets/js/video-hero.js' ),
		array(),
		HHCA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_register_script(
		'hhca-logo-motion',
		get_theme_file_uri( 'assets/js/logo-motion.js' ),
		array(),
		HHCA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'hhca-logo-motion',
		'hhcaLogoMotion',
		array(
			'label'  => __( 'Hungry Heartland California logo animation', 'hungry-heartland-ca' ),
			'replay' => __( 'Replay logo animation', 'hungry-heartland-ca' ),
			'play'   => __( 'Play logo animation', 'hungry-heartland-ca' ),
		)
	);

	wp_localize_script(
		'hhca-video-hero',
		'hhcaVideoHero',
		array(
			'pause' => __( 'Pause background video', 'hungry-heartland-ca' ),
			'play'  => __( 'Play background video', 'hungry-heartland-ca' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'hhca_enqueue_assets' );

/**
 * Preload the main text font to reduce layout shift on first visit.
 */
function hhca_preload_fonts() {
	foreach ( array( 'nunito-sans/nunito-sans-latin-normal.woff2', 'newsreader/newsreader-latin-normal.woff2' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
add_action( 'wp_head', 'hhca_preload_fonts', 1 );

/**
 * Favicon fallback. When an editor has chosen a Site Icon (Settings >
 * General, or the Site Logo block's "Use as site icon"), WordPress prints
 * its own icon tags. Until then, use the official emblem shipped with the
 * theme so the browser tab is never blank.
 */
function hhca_favicon_fallback() {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" href="%1$s" sizes="32x32" type="image/png">' . "\n" .
		'<link rel="icon" href="%2$s" sizes="48x48">' . "\n" .
		'<link rel="apple-touch-icon" href="%3$s">' . "\n",
		hhca_brand( 'favicon-32.png' ),
		hhca_brand( 'favicon.ico' ),
		hhca_brand( 'apple-touch-icon.png' )
	);
}
add_action( 'wp_head', 'hhca_favicon_fallback', 99 );

/**
 * Story-card excerpts: short and clean.
 *
 * @return int
 */
function hhca_excerpt_length() {
	return 32;
}
add_filter( 'excerpt_length', 'hhca_excerpt_length' );

/**
 * Replace the default "[...]" after automatic excerpts.
 *
 * @return string
 */
function hhca_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'hhca_excerpt_more' );
