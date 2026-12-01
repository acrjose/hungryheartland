<?php
/**
 * "Site setup" screen: Appearance > Site setup.
 *
 * Activating a theme does not create pages or content. This screen creates
 * the starting categories, pages and the unpublished draft article, using
 * the theme's page-layout patterns.
 *
 * SAFE TO RUN AGAIN: every item is matched by its URL slug. Anything that
 * already exists (published, draft, private or scheduled) is left untouched.
 * Nothing is ever overwritten or deleted.
 *
 * Content created here is stored in the WordPress database, so it stays if
 * the theme is ever changed.
 *
 * @package HungryHeartlandCA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pages created by setup.
 *
 * @return array<string, array{title:string, status:string, template:string, pattern:string, note:string}>
 */
function hhca_setup_pages() {
	return array(
		'home'        => array(
			'title'    => __( 'Home', 'hungry-heartland-ca' ),
			'status'   => 'publish',
			'template' => 'page-designed',
			'pattern'  => 'page-home',
			'note'     => __( 'Set as the homepage.', 'hungry-heartland-ca' ),
		),
		'our-stories' => array(
			'title'    => __( 'Our Stories', 'hungry-heartland-ca' ),
			'status'   => 'publish',
			'template' => '',
			'pattern'  => '',
			'note'     => __( 'Set as the posts page; it lists every published story automatically.', 'hungry-heartland-ca' ),
		),
		'watch'       => array(
			'title'    => __( 'Watch', 'hungry-heartland-ca' ),
			'status'   => 'publish',
			'template' => 'page-designed',
			'pattern'  => 'page-watch',
			'note'     => '',
		),
		'listen'      => array(
			'title'    => __( 'Listen', 'hungry-heartland-ca' ),
			'status'   => 'publish',
			'template' => 'page-designed',
			'pattern'  => 'page-listen',
			'note'     => '',
		),
		'gallery'     => array(
			'title'    => __( 'Gallery', 'hungry-heartland-ca' ),
			'status'   => 'publish',
			'template' => 'page-designed',
			'pattern'  => 'page-gallery',
			'note'     => '',
		),
		'our-team'    => array(
			'title'    => __( 'Our Team', 'hungry-heartland-ca' ),
			'status'   => 'publish',
			'template' => 'page-designed',
			'pattern'  => 'page-team',
			'note'     => __( 'Includes the 2026–2027 and 2025–2026 teams.', 'hungry-heartland-ca' ),
		),
		'about'       => array(
			'title'    => __( 'About', 'hungry-heartland-ca' ),
			'status'   => 'publish',
			'template' => 'page-designed',
			'pattern'  => 'page-about',
			'note'     => '',
		),
		'resources'   => array(
			'title'    => __( 'Resources', 'hungry-heartland-ca' ),
			'status'   => 'publish',
			'template' => 'page-designed',
			'pattern'  => 'page-resources',
			'note'     => __( 'Unverified listings start as hidden "Draft" sections for editorial review.', 'hungry-heartland-ca' ),
		),
	);
}

/**
 * Posts created by setup (always as drafts).
 *
 * @return array<string, array{title:string, pattern:string, note:string}>
 */
function hhca_setup_posts() {
	return array(
		'food-insecurity-in-californias-central-valley' => array(
			'title'   => __( 'Food Insecurity in California\'s Central Valley', 'hungry-heartland-ca' ),
			'pattern' => 'article-draft-overview',
			'note'    => __( 'Unpublished draft outline for the editorial team. No author or date is confirmed.', 'hungry-heartland-ca' ),
		),
	);
}

/**
 * Pattern content by short slug.
 *
 * @param string $slug Pattern slug without the theme prefix.
 * @return string
 */
function hhca_pattern_content( $slug ) {
	if ( '' === $slug ) {
		return '';
	}
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'hungry-heartland-ca/' . $slug );
	return ( $pattern && ! empty( $pattern['content'] ) ) ? $pattern['content'] : '';
}

/**
 * Find an existing post/page by slug in any status except trash.
 *
 * @param string $slug      Slug.
 * @param string $post_type Post type.
 * @return WP_Post|null
 */
function hhca_find_by_slug( $slug, $post_type ) {
	$found = get_posts(
		array(
			'name'             => $slug,
			'post_type'        => $post_type,
			'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'numberposts'      => 1,
			'suppress_filters' => true,
		)
	);
	return $found ? $found[0] : null;
}

/**
 * Official brand images that Site setup adds to the Media Library, so they
 * can be reused (Replace > Media Library) and survive a theme change.
 *
 * @return array<string, array{path:string, title:string, alt:string}>
 */
function hhca_brand_media_definitions() {
	return array(
		'logo-color' => array(
			'path'  => 'assets/brand/hhca-logo-color-1200.png',
			'title' => 'Hungry Heartland California logo (full color, for light backgrounds)',
			'alt'   => 'Hungry Heartland California',
		),
		'logo-white' => array(
			'path'  => 'assets/brand/hhca-logo-white-1200.png',
			'title' => 'Hungry Heartland California logo (white lettering, for dark backgrounds and photographs)',
			'alt'   => 'Hungry Heartland California',
		),
		'site-icon'  => array(
			'path'  => 'assets/brand/hhca-site-icon-512.png',
			'title' => 'Hungry Heartland California site icon (favicon)',
			'alt'   => 'Hungry Heartland California emblem',
		),
		'hero-orchard' => array(
			'path'  => 'assets/images/hero/hero-orchard-2400.jpg',
			'title' => 'Orange orchard hero photograph (stock image, Adobe Stock)',
			'alt'   => 'Rows of orange trees heavy with ripe oranges, with a grassy path between the rows and hills in the distance',
		),
	);
}

/**
 * Find a brand image already in the Media Library (by hidden marker).
 *
 * @param string $key Key from hhca_brand_media_definitions().
 * @return int Attachment ID, or 0.
 */
function hhca_find_brand_attachment( $key ) {
	$found = get_posts(
		array(
			'post_type'        => 'attachment',
			'post_status'      => 'inherit',
			'numberposts'      => 1,
			'fields'           => 'ids',
			'meta_key'         => '_hhca_brand_asset', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'       => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'suppress_filters' => true,
		)
	);
	return $found ? (int) $found[0] : 0;
}

/**
 * Add the official logos and site icon to the Media Library if they are not
 * there yet. Never creates a second copy.
 *
 * @param string[] $log Log lines (by reference).
 * @return array<string,int> Attachment IDs by key.
 */
function hhca_import_brand_media( &$log ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$ids = array();
	foreach ( hhca_brand_media_definitions() as $key => $def ) {
		$existing = hhca_find_brand_attachment( $key );
		if ( $existing ) {
			$ids[ $key ] = $existing;
			continue;
		}
		$path = get_theme_file_path( $def['path'] );
		if ( ! file_exists( $path ) ) {
			continue;
		}
		$file = basename( $def['path'] );
		$tmp  = wp_tempnam( $file );
		if ( ! $tmp || ! copy( $path, $tmp ) ) {
			continue;
		}
		$id = media_handle_sideload(
			array(
				'name'     => $file,
				'tmp_name' => $tmp,
			),
			0,
			$def['title']
		);
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			$log[] = $id->get_error_message();
			continue;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', $def['alt'] );
		update_post_meta( $id, '_hhca_brand_asset', $key );
		$ids[ $key ] = (int) $id;
		/* translators: %s: image title. */
		$log[] = sprintf( __( 'Added to the Media Library: %s', 'hungry-heartland-ca' ), $def['title'] );
	}
	return $ids;
}

/**
 * Use the Media Library copy of the white logo in new page content (so the
 * hero logo is a normal, replaceable Media Library image).
 *
 * @param string             $content Block markup.
 * @param array<string, int> $ids     Attachment IDs from hhca_import_brand_media().
 * @return string
 */
function hhca_localize_brand_images( $content, $ids ) {
	// White logo (Image block).
	$logo_id  = ! empty( $ids['logo-white'] ) ? (int) $ids['logo-white'] : 0;
	$logo_url = $logo_id ? wp_get_attachment_url( $logo_id ) : '';
	if ( $logo_url ) {
		$theme_url = hhca_brand( 'hhca-logo-white-1200.png' );
		$content   = str_replace(
			'<!-- wp:image {"width":"380px","height":"auto","sizeSlug":"full","metadata"',
			'<!-- wp:image {"id":' . $logo_id . ',"width":"380px","height":"auto","sizeSlug":"full","metadata"',
			$content
		);
		$content   = str_replace(
			'<img src="' . $theme_url . '" alt="Hungry Heartland California" style="width:380px;height:auto"/>',
			'<img src="' . esc_url( $logo_url ) . '" alt="Hungry Heartland California" class="wp-image-' . $logo_id . '" style="width:380px;height:auto"/>',
			$content
		);
	}

	// Hero photograph (Cover block): use the Media Library copy.
	$hero_id  = ! empty( $ids['hero-orchard'] ) ? (int) $ids['hero-orchard'] : 0;
	$hero_url = $hero_id ? wp_get_attachment_url( $hero_id ) : '';
	if ( $hero_url ) {
		$theme_hero = hhca_image( 'hero/hero-orchard-2400.jpg' );
		$content    = str_replace(
			'<!-- wp:cover {"url":"' . $theme_hero . '",',
			'<!-- wp:cover {"url":"' . esc_url( $hero_url ) . '","id":' . $hero_id . ',',
			$content
		);
		$content    = str_replace(
			'<img class="wp-block-cover__image-background" alt="" src="' . $theme_hero . '"',
			'<img class="wp-block-cover__image-background wp-image-' . $hero_id . '" alt="" src="' . esc_url( $hero_url ) . '"',
			$content
		);
	}

	return $content;
}

/**
 * Describe what setup would do, without changing anything.
 *
 * @return array<int, array{type:string, label:string, exists:bool, note:string}>
 */
function hhca_setup_status() {
	$rows = array();

	foreach ( hhca_reporting_categories() as $slug => $category ) {
		$rows[] = array(
			'type'   => __( 'Category', 'hungry-heartland-ca' ),
			'label'  => $category['name'],
			'exists' => (bool) term_exists( $slug, 'category' ),
			'note'   => $category['description'],
		);
	}

	foreach ( hhca_setup_pages() as $slug => $page ) {
		$rows[] = array(
			'type'   => __( 'Page', 'hungry-heartland-ca' ),
			'label'  => $page['title'] . ' (/' . $slug . '/)',
			'exists' => (bool) hhca_find_by_slug( $slug, 'page' ),
			'note'   => $page['note'],
		);
	}

	foreach ( hhca_setup_posts() as $slug => $post ) {
		$rows[] = array(
			'type'   => __( 'Draft post', 'hungry-heartland-ca' ),
			'label'  => $post['title'],
			'exists' => (bool) hhca_find_by_slug( $slug, 'post' ),
			'note'   => $post['note'],
		);
	}

	$brand_ready = true;
	foreach ( array_keys( hhca_brand_media_definitions() ) as $brand_key ) {
		$brand_ready = $brand_ready && hhca_find_brand_attachment( $brand_key );
	}
	$rows[] = array(
		'type'   => __( 'Branding', 'hungry-heartland-ca' ),
		'label'  => __( 'Official logos, site icon and hero photograph in the Media Library', 'hungry-heartland-ca' ),
		'exists' => (bool) $brand_ready,
		'note'   => __( 'Copies of the official logos and the orchard hero photograph so they can be reused and replaced from the Media Library.', 'hungry-heartland-ca' ),
	);
	$rows[] = array(
		'type'   => __( 'Branding', 'hungry-heartland-ca' ),
		'label'  => __( 'Site Logo (header and mobile menu)', 'hungry-heartland-ca' ),
		'exists' => has_custom_logo(),
		'note'   => __( 'Only set if no Site Logo has been chosen. Change it any time in the Site Editor.', 'hungry-heartland-ca' ),
	);
	$rows[] = array(
		'type'   => __( 'Branding', 'hungry-heartland-ca' ),
		'label'  => __( 'Site Icon (browser tab favicon)', 'hungry-heartland-ca' ),
		'exists' => has_site_icon(),
		'note'   => __( 'Only set if no Site Icon has been chosen. Change it in Settings > General.', 'hungry-heartland-ca' ),
	);

	$rows[] = array(
		'type'   => __( 'Setting', 'hungry-heartland-ca' ),
		'label'  => __( 'Homepage and posts page (Settings > Reading)', 'hungry-heartland-ca' ),
		'exists' => 'page' === get_option( 'show_on_front' ),
		'note'   => __( 'Only changed if the site still shows "Your latest posts" on the homepage.', 'hungry-heartland-ca' ),
	);

	return $rows;
}

/**
 * Run setup. Creates only what is missing. Returns a log of actions.
 *
 * Can also be called from WP-CLI:  wp eval 'print_r( hhca_run_site_setup() );'
 *
 * @return string[]
 */
function hhca_run_site_setup() {
	$log    = array();
	$author = get_current_user_id();
	if ( ! $author ) {
		$admins = get_users(
			array(
				'role'   => 'administrator',
				'number' => 1,
				'fields' => 'ID',
			)
		);
		$author = $admins ? (int) $admins[0] : 1;
	}

	// 0. Branding: logos in the Media Library, Site Logo and Site Icon
	// (only when none has been chosen yet).
	$brand_ids = hhca_import_brand_media( $log );
	if ( ! has_custom_logo() && ! empty( $brand_ids['logo-color'] ) ) {
		set_theme_mod( 'custom_logo', $brand_ids['logo-color'] );
		$log[] = __( 'Set the Site Logo to the official full-color logo.', 'hungry-heartland-ca' );
	} else {
		$log[] = __( 'Kept the existing Site Logo.', 'hungry-heartland-ca' );
	}
	if ( ! has_site_icon() && ! empty( $brand_ids['site-icon'] ) ) {
		update_option( 'site_icon', $brand_ids['site-icon'] );
		$log[] = __( 'Set the Site Icon (favicon) to the official emblem.', 'hungry-heartland-ca' );
	} else {
		$log[] = __( 'Kept the existing Site Icon.', 'hungry-heartland-ca' );
	}

	// 1. Reporting categories.
	foreach ( hhca_reporting_categories() as $slug => $category ) {
		if ( term_exists( $slug, 'category' ) ) {
			/* translators: %s: category name. */
			$log[] = sprintf( __( 'Kept existing category: %s', 'hungry-heartland-ca' ), $category['name'] );
			continue;
		}
		$result = wp_insert_term(
			$category['name'],
			'category',
			array(
				'slug'        => $slug,
				'description' => $category['description'],
			)
		);
		/* translators: %s: category name. */
		$log[] = is_wp_error( $result ) ? $result->get_error_message() : sprintf( __( 'Created category: %s', 'hungry-heartland-ca' ), $category['name'] );
	}

	// 2. Pages.
	$page_ids = array();
	foreach ( hhca_setup_pages() as $slug => $page ) {
		$existing = hhca_find_by_slug( $slug, 'page' );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			/* translators: %s: page title. */
			$log[] = sprintf( __( 'Kept existing page: %s', 'hungry-heartland-ca' ), get_the_title( $existing ) );
			continue;
		}
		$args = array(
			'post_type'    => 'page',
			'post_name'    => $slug,
			'post_title'   => $page['title'],
			'post_status'  => $page['status'],
			'post_content' => hhca_localize_brand_images( hhca_pattern_content( $page['pattern'] ), $brand_ids ),
			'post_author'  => $author,
		);
		if ( $page['template'] ) {
			$args['page_template'] = $page['template'];
		}
		$id = wp_insert_post( wp_slash( $args ), true );
		if ( is_wp_error( $id ) ) {
			$log[] = $id->get_error_message();
			continue;
		}
		$page_ids[ $slug ] = $id;
		/* translators: %s: page title. */
		$log[] = sprintf( __( 'Created page: %s', 'hungry-heartland-ca' ), $page['title'] );
	}

	// 3. Draft posts (never published automatically).
	foreach ( hhca_setup_posts() as $slug => $post ) {
		if ( hhca_find_by_slug( $slug, 'post' ) ) {
			/* translators: %s: post title. */
			$log[] = sprintf( __( 'Kept existing post: %s', 'hungry-heartland-ca' ), $post['title'] );
			continue;
		}
		$id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'post',
					'post_name'    => $slug,
					'post_title'   => $post['title'],
					'post_status'  => 'draft',
					'post_content' => hhca_pattern_content( $post['pattern'] ),
					'post_author'  => $author,
				)
			),
			true
		);
		/* translators: %s: post title. */
		$log[] = is_wp_error( $id ) ? $id->get_error_message() : sprintf( __( 'Created unpublished draft: %s', 'hungry-heartland-ca' ), $post['title'] );
	}

	// 4. Reading settings: only if the site still shows latest posts.
	if ( 'posts' === get_option( 'show_on_front' ) && ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
		if ( ! empty( $page_ids['our-stories'] ) && ! get_option( 'page_for_posts' ) ) {
			update_option( 'page_for_posts', $page_ids['our-stories'] );
		}
		$log[] = __( 'Set the homepage to "Home" and the posts page to "Our Stories".', 'hungry-heartland-ca' );
	} else {
		$log[] = __( 'Kept existing homepage settings.', 'hungry-heartland-ca' );
	}

	// 5. Tagline: only fill it in if it is empty or the WordPress default.
	$tagline = get_option( 'blogdescription' );
	if ( '' === trim( (string) $tagline ) || 'Just another WordPress site' === $tagline ) {
		update_option( 'blogdescription', __( 'Learn. Report. Tell the story.', 'hungry-heartland-ca' ) );
		$log[] = __( 'Set the site tagline.', 'hungry-heartland-ca' );
	}

	return $log;
}

/**
 * Admin menu entry.
 */
function hhca_setup_menu() {
	add_theme_page(
		__( 'Hungry Heartland site setup', 'hungry-heartland-ca' ),
		__( 'Site setup', 'hungry-heartland-ca' ),
		'edit_theme_options',
		'hhca-site-setup',
		'hhca_setup_screen'
	);
}
add_action( 'admin_menu', 'hhca_setup_menu' );

/**
 * Handle the setup form.
 */
function hhca_setup_handle_post() {
	if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'publish_pages' ) ) {
		wp_die( esc_html__( 'You do not have permission to run site setup.', 'hungry-heartland-ca' ) );
	}
	check_admin_referer( 'hhca_run_setup' );

	$log = hhca_run_site_setup();
	set_transient( 'hhca_setup_log_' . get_current_user_id(), $log, 10 * MINUTE_IN_SECONDS );

	wp_safe_redirect( admin_url( 'themes.php?page=hhca-site-setup&done=1' ) );
	exit;
}
add_action( 'admin_post_hhca_run_setup', 'hhca_setup_handle_post' );

/**
 * Render the setup screen.
 */
function hhca_setup_screen() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$log = get_transient( 'hhca_setup_log_' . get_current_user_id() );
	if ( $log ) {
		delete_transient( 'hhca_setup_log_' . get_current_user_id() );
	}
	$rows    = hhca_setup_status();
	$missing = count(
		array_filter(
			$rows,
			static function ( $row ) {
				return ! $row['exists'];
			}
		)
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hungry Heartland California — site setup', 'hungry-heartland-ca' ); ?></h1>
		<p style="max-width:48rem">
			<?php esc_html_e( 'This creates the starting categories, pages and the unpublished draft article. It only creates items that are missing (matched by their URL slug). Existing pages, posts and categories are never changed, so it is safe to run more than once.', 'hungry-heartland-ca' ); ?>
		</p>

		<?php if ( $log ) : ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Setup finished:', 'hungry-heartland-ca' ); ?></strong></p>
				<ul style="list-style:disc;padding-left:1.5rem">
					<?php foreach ( $log as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<table class="widefat striped" style="max-width:60rem">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Type', 'hungry-heartland-ca' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Item', 'hungry-heartland-ca' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Status', 'hungry-heartland-ca' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Notes', 'hungry-heartland-ca' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row['type'] ); ?></td>
						<td><?php echo esc_html( $row['label'] ); ?></td>
						<td><?php echo $row['exists'] ? '&#10003; ' . esc_html__( 'Already set up', 'hungry-heartland-ca' ) : '<strong>' . esc_html__( 'Will be created', 'hungry-heartland-ca' ) . '</strong>'; ?></td>
						<td><?php echo esc_html( $row['note'] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:1.5rem">
			<input type="hidden" name="action" value="hhca_run_setup">
			<?php wp_nonce_field( 'hhca_run_setup' ); ?>
			<?php
			submit_button(
				$missing ? __( 'Create missing items', 'hungry-heartland-ca' ) : __( 'Everything is set up — check again', 'hungry-heartland-ca' ),
				'primary',
				'submit',
				false
			);
			?>
		</form>

		<h2><?php esc_html_e( 'After setup', 'hungry-heartland-ca' ); ?></h2>
		<ol style="max-width:48rem">
			<li><?php esc_html_e( 'Upload the official logo: Appearance > Editor > Patterns > Header, select the logo, then Replace.', 'hungry-heartland-ca' ); ?></li>
			<li><?php esc_html_e( 'Replace the placeholder hero photograph on the Home page (Pages > Home).', 'hungry-heartland-ca' ); ?></li>
			<li><?php esc_html_e( 'Review the Resources page: verified listings can be switched from the "Draft – hidden from visitors" style to "Default".', 'hungry-heartland-ca' ); ?></li>
			<li><?php esc_html_e( 'See the Website Management Guide in the project documentation for everything else.', 'hungry-heartland-ca' ); ?></li>
		</ol>
	</div>
	<?php
}
