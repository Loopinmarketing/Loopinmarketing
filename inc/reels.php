<?php
/**
 * "Reels" menu in WordPress: paste an Instagram link and the reel shows in the
 * "Fresh From Loopin" section on the Home page. The newest 4 are shown.
 *
 * The cover picture is copied from Instagram when the reel is saved. If Instagram
 * does not give it, a cover can be uploaded by hand.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const LOOPIN_REELS_SHOWN = 4;

/**
 * Register the Reels list. Reels have no page of their own.
 */
function loopin_register_reels() {
	register_post_type(
		'loopin_reel',
		array(
			'labels'          => array(
				'name'                  => __( 'Reels', 'loopin' ),
				'singular_name'         => __( 'Reel', 'loopin' ),
				'menu_name'             => __( 'Reels', 'loopin' ),
				'all_items'             => __( 'All Reels', 'loopin' ),
				'add_new'               => __( 'Add Reel', 'loopin' ),
				'add_new_item'          => __( 'Add Reel', 'loopin' ),
				'edit_item'             => __( 'Edit Reel', 'loopin' ),
				'search_items'          => __( 'Search Reels', 'loopin' ),
				'not_found'             => __( 'No reels yet.', 'loopin' ),
				'not_found_in_trash'    => __( 'No reels in the bin.', 'loopin' ),
				'featured_image'        => __( 'Cover image (added automatically)', 'loopin' ),
				'set_featured_image'    => __( 'Choose a cover image', 'loopin' ),
				'remove_featured_image' => __( 'Remove cover image', 'loopin' ),
				'use_featured_image'    => __( 'Use as cover image', 'loopin' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => false,
			'menu_position'   => 7,
			'menu_icon'       => 'dashicons-instagram',
			'supports'        => array( 'title', 'thumbnail' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'loopin_register_reels' );

/**
 * Clean Instagram address from a pasted link, or '' if it is not a reel or post.
 *
 * @param string $link Pasted link.
 * @return string
 */
function loopin_reel_url( $link ) {
	$pattern = '~^(?:https?://)?(?:www\.|m\.)?instagram\.com/(?:[A-Za-z0-9._]+/)?(reels?|p|tv)/([A-Za-z0-9_-]{5,})/?(?:[?#].*)?$~i';
	if ( ! preg_match( $pattern, trim( $link ), $match ) || preg_match( '~instagram\.com/share/~i', $link ) ) {
		return '';
	}
	$kind = 'p' === strtolower( $match[1] ) ? 'p' : 'reel';
	return 'https://www.instagram.com/' . $kind . '/' . $match[2] . '/';
}

/**
 * What still stops a reel from showing on the website ('' = nothing).
 *
 * @param int $post_id Reel ID.
 * @return string
 */
function loopin_reel_problem( $post_id ) {
	$link = (string) get_post_meta( $post_id, '_loopin_reel_link', true );
	if ( '' === $link ) {
		return __( 'Paste the Instagram link.', 'loopin' );
	}
	if ( ! loopin_reel_url( $link ) ) {
		return __( 'This is not a reel link. Open the reel on instagram.com in a browser and copy the address. It looks like https://www.instagram.com/reel/ABC123/', 'loopin' );
	}
	if ( ! get_the_post_thumbnail_url( $post_id ) ) {
		return __( 'Instagram did not give the cover picture. Press Update to try again, or choose a cover image yourself.', 'loopin' );
	}
	return '';
}

/**
 * The reels on the Home page: newest first, the same reel only once.
 *
 * @return WP_Post[]
 */
function loopin_live_reels() {
	$posts = get_posts(
		array(
			'post_type'   => 'loopin_reel',
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => array(
				'date' => 'DESC',
				'ID'   => 'DESC',
			),
		)
	);
	$live  = array();
	foreach ( $posts as $post ) {
		$url = loopin_reel_url( (string) get_post_meta( $post->ID, '_loopin_reel_link', true ) );
		if ( ! isset( $live[ $url ] ) && ! loopin_reel_problem( $post->ID ) ) {
			$live[ $url ] = $post;
		}
		if ( count( $live ) === LOOPIN_REELS_SHOWN ) {
			break;
		}
	}
	return array_values( $live );
}

/* ---------- Cover picture ---------- */

/**
 * Address of a reel's cover picture on Instagram, or ''.
 *
 * @param string $url Clean reel address.
 * @return string
 */
function loopin_reel_cover_source( $url ) {
	// The embed page has the full-size cover; the reel page has a small one.
	$pages = array(
		$url . 'embed/' => '~<img[^>]*\bclass="[^"]*EmbeddedMediaImage[^>]*\ssrc="([^"]+)"~',
		$url            => '~property="og:image"\s+content="([^"]+)"~',
	);
	foreach ( $pages as $page => $pattern ) {
		$html = wp_remote_retrieve_body(
			wp_safe_remote_get(
				$page,
				array(
					'timeout'    => 10,
					'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
				)
			)
		);
		if ( preg_match( $pattern, $html, $match ) ) {
			$image = html_entity_decode( $match[1], ENT_QUOTES );
			$host  = (string) wp_parse_url( $image, PHP_URL_HOST );
			if ( preg_match( '~(^|\.)(cdninstagram\.com|fbcdn\.net)$~', $host ) ) {
				return $image;
			}
		}
	}
	return '';
}

/**
 * Copy the cover from Instagram into the Media Library as a 540 x 960 WebP.
 *
 * @param int    $post_id Reel ID.
 * @param string $url     Clean reel address.
 * @return bool
 */
function loopin_reel_add_cover( $post_id, $url ) {
	$source = loopin_reel_cover_source( $url );
	if ( ! $source ) {
		return false;
	}
	$response = wp_safe_remote_get(
		$source,
		array(
			'timeout'             => 10,
			'limit_response_size' => 8 * MB_IN_BYTES,
		)
	);
	$data     = wp_remote_retrieve_body( $response );
	if ( 200 !== wp_remote_retrieve_response_code( $response ) || ! $data ) {
		return false;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$temp = wp_tempnam( 'loopin-reel' );
	file_put_contents( $temp, $data ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$editor = wp_get_image_editor( $temp );
	if ( is_wp_error( $editor ) ) {
		wp_delete_file( $temp );
		return false;
	}
	$editor->resize( 540, 960, true ); // A smaller picture keeps its own size.

	$folder = wp_upload_dir();
	$name   = wp_unique_filename( $folder['path'], 'reel-' . strtolower( basename( $url ) ) . '.webp' );
	$saved  = $editor->save( $folder['path'] . '/' . $name, 'image/webp' );
	wp_delete_file( $temp );
	if ( is_wp_error( $saved ) ) {
		return false;
	}

	$title = get_the_title( $post_id );
	$cover = wp_insert_attachment(
		array(
			'post_mime_type' => $saved['mime-type'],
			'post_title'     => ( $title ? $title : __( 'Reel', 'loopin' ) ) . ' (cover)',
			'post_status'    => 'inherit',
		),
		$saved['path'],
		$post_id
	);
	if ( ! $cover ) {
		return false;
	}
	wp_update_attachment_metadata( $cover, wp_generate_attachment_metadata( $cover, $saved['path'] ) );
	set_post_thumbnail( $post_id, $cover );
	update_post_meta( $post_id, '_loopin_reel_auto_cover', $cover );
	return true;
}

/* ---------- The form in WordPress ---------- */

/**
 * Grey hint text inside the title box.
 *
 * @param string  $text Default hint.
 * @param WP_Post $post Post being edited.
 * @return string
 */
function loopin_reel_title_hint( $text, $post ) {
	return 'loopin_reel' === $post->post_type ? __( 'Short title, e.g. ChatGPT Ads: Truth Revealed (not shown on the page)', 'loopin' ) : $text;
}
add_filter( 'enter_title_here', 'loopin_reel_title_hint', 10, 2 );

/**
 * Add the "Instagram link" box.
 */
function loopin_reel_box() {
	add_meta_box( 'loopin-reel-box', __( 'Instagram link', 'loopin' ), 'loopin_reel_box_html', 'loopin_reel', 'normal', 'high' );
}
add_action( 'add_meta_boxes_loopin_reel', 'loopin_reel_box' );

/**
 * Print the "Instagram link" box.
 *
 * @param WP_Post $post Reel being edited.
 */
function loopin_reel_box_html( $post ) {
	$link = (string) get_post_meta( $post->ID, '_loopin_reel_link', true );
	wp_nonce_field( 'loopin_reel_save', 'loopin_reel_nonce' );
	?>
	<p><label for="loopin-reel-link"><?php esc_html_e( 'Paste the link of the reel:', 'loopin' ); ?></label></p>
	<p><input type="text" inputmode="url" class="large-text" name="loopin_reel_link" id="loopin-reel-link" value="<?php echo esc_attr( $link ); ?>" placeholder="https://www.instagram.com/reel/ABC123/"></p>
	<p class="description">
		<?php
		/* translators: %d: number of reels shown. */
		echo esc_html( sprintf( __( 'Press Publish and the cover picture is added automatically (it can take a few seconds). The Home page shows the newest %d reels. The reel must be public on Instagram.', 'loopin' ), LOOPIN_REELS_SHOWN ) );
		?>
	</p>
	<?php
}

/**
 * Save the link and get the cover.
 *
 * @param int $post_id Reel ID.
 */
function loopin_reel_save( $post_id ) {
	if ( ! isset( $_POST['loopin_reel_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['loopin_reel_nonce'] ), 'loopin_reel_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$link = isset( $_POST['loopin_reel_link'] ) ? sanitize_text_field( wp_unslash( $_POST['loopin_reel_link'] ) ) : '';
	$url  = loopin_reel_url( $link );
	$old  = loopin_reel_url( (string) get_post_meta( $post_id, '_loopin_reel_link', true ) );
	update_post_meta( $post_id, '_loopin_reel_link', $url ? $url : $link );

	if ( ! $url || 'trash' === get_post_status( $post_id ) ) {
		return;
	}
	// A new link needs a new cover, unless the cover was chosen by hand.
	$cover = (int) get_post_thumbnail_id( $post_id );
	if ( $cover && $url !== $old && (int) get_post_meta( $post_id, '_loopin_reel_auto_cover', true ) === $cover ) {
		delete_post_thumbnail( $post_id );
		$cover = 0;
	}
	if ( ! $cover ) {
		loopin_reel_add_cover( $post_id, $url );
	}
}
add_action( 'save_post_loopin_reel', 'loopin_reel_save' );

/**
 * Tell the person editing when a reel cannot show on the website yet.
 */
function loopin_reel_notice() {
	$screen = get_current_screen();
	$post   = get_post();
	if ( ! $screen || 'post' !== $screen->base || 'loopin_reel' !== $screen->post_type || ! $post || 'auto-draft' === $post->post_status ) {
		return;
	}
	$problem = loopin_reel_problem( $post->ID );
	if ( $problem ) {
		echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'This reel is not on the website yet.', 'loopin' ) . '</strong> ' . esc_html( $problem ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'loopin_reel_notice' );

/**
 * Messages after saving: link to the Home page.
 *
 * @param array $messages Default messages.
 * @return array
 */
function loopin_reel_messages( $messages ) {
	$link = ' <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank">' . esc_html__( 'Open the Home page', 'loopin' ) . '</a>';

	$messages['loopin_reel'] = array(
		0  => '',
		1  => __( 'Reel updated.', 'loopin' ) . $link,
		4  => __( 'Reel updated.', 'loopin' ) . $link,
		6  => __( 'Reel published.', 'loopin' ) . $link,
		7  => __( 'Reel saved.', 'loopin' ),
		8  => __( 'Reel submitted.', 'loopin' ),
		9  => __( 'Reel scheduled.', 'loopin' ),
		10 => __( 'Draft saved. Press Publish to show it on the website.', 'loopin' ),
	);
	return $messages;
}
add_filter( 'post_updated_messages', 'loopin_reel_messages' );

/**
 * Columns in the Reels list.
 *
 * @param array $columns Default columns.
 * @return array
 */
function loopin_reel_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'loopin_cover' => __( 'Cover', 'loopin' ),
		'title'        => __( 'Reel', 'loopin' ),
		'loopin_link'  => __( 'Instagram', 'loopin' ),
		'loopin_live'  => __( 'On the website', 'loopin' ),
		'date'         => __( 'Date', 'loopin' ),
	);
}
add_filter( 'manage_loopin_reel_posts_columns', 'loopin_reel_columns' );

/**
 * Fill the columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Reel ID.
 */
function loopin_reel_column( $column, $post_id ) {
	if ( 'loopin_cover' === $column ) {
		echo get_the_post_thumbnail( $post_id, array( 45, 80 ) );
	} elseif ( 'loopin_link' === $column ) {
		$url = loopin_reel_url( (string) get_post_meta( $post_id, '_loopin_reel_link', true ) );
		if ( $url ) {
			echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Open reel', 'loopin' ) . '</a>';
		}
	} elseif ( 'loopin_live' === $column ) {
		$problem = loopin_reel_problem( $post_id );
		if ( $problem ) {
			echo esc_html( __( 'No.', 'loopin' ) . ' ' . $problem );
		} elseif ( 'publish' !== get_post_status( $post_id ) ) {
			esc_html_e( 'No, not published', 'loopin' );
		} elseif ( in_array( $post_id, wp_list_pluck( loopin_live_reels(), 'ID' ), true ) ) {
			esc_html_e( 'Yes', 'loopin' );
		} else {
			esc_html_e( 'No, newer reels are shown. To bring it back, change its date to today.', 'loopin' );
		}
	}
}
add_action( 'manage_loopin_reel_posts_custom_column', 'loopin_reel_column', 10, 2 );

/* ---------- The Home page ---------- */

/**
 * Clear the saved copy of the Home page when a reel changes.
 *
 * @param int $post_id Post that changed.
 */
function loopin_reel_refresh_page( $post_id ) {
	if ( 'loopin_reel' === get_post_type( $post_id ) ) {
		do_action( 'litespeed_purge_post', (int) get_option( 'page_on_front' ) );
	}
}
add_action( 'save_post_loopin_reel', 'loopin_reel_refresh_page', 99 );
add_action( 'trashed_post', 'loopin_reel_refresh_page' );
add_action( 'untrashed_post', 'loopin_reel_refresh_page' );
add_action( 'before_delete_post', 'loopin_reel_refresh_page' );
