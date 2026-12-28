<?php
/**
 * "Videos" menu in WordPress: add a video like a blog post and it shows on the
 * Videos page (/videos/) under its category, newest first.
 *
 * Each video has a title, an MP4 file, a category and an optional cover image.
 * Without a cover, a picture from 1 second into the video is shown instead.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The categories, in the order they show on the page: key => name.
 *
 * @return array<string, string>
 */
function loopin_video_categories() {
	return array(
		'creative-content'  => __( 'Creative Content', 'loopin' ),
		'personal-branding' => __( 'Personal Branding', 'loopin' ),
		'models'            => __( 'Models', 'loopin' ),
		'product-showcase'  => __( 'Product Showcase', 'loopin' ),
		'ai-videos'         => __( 'AI Videos', 'loopin' ),
	);
}

/**
 * Register the Videos list. Videos have no page of their own.
 */
function loopin_register_videos() {
	register_post_type(
		'loopin_video',
		array(
			'labels'          => array(
				'name'                  => __( 'Videos', 'loopin' ),
				'singular_name'         => __( 'Video', 'loopin' ),
				'menu_name'             => __( 'Videos', 'loopin' ),
				'all_items'             => __( 'All Videos', 'loopin' ),
				'add_new'               => __( 'Add Video', 'loopin' ),
				'add_new_item'          => __( 'Add Video', 'loopin' ),
				'edit_item'             => __( 'Edit Video', 'loopin' ),
				'search_items'          => __( 'Search Videos', 'loopin' ),
				'not_found'             => __( 'No videos yet.', 'loopin' ),
				'not_found_in_trash'    => __( 'No videos in the bin.', 'loopin' ),
				'featured_image'        => __( 'Cover image (optional)', 'loopin' ),
				'set_featured_image'    => __( 'Choose a cover image', 'loopin' ),
				'remove_featured_image' => __( 'Remove cover image', 'loopin' ),
				'use_featured_image'    => __( 'Use as cover image', 'loopin' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => false,
			'menu_position'   => 6,
			'menu_icon'       => 'dashicons-video-alt3',
			'supports'        => array( 'title', 'thumbnail' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'loopin_register_videos' );

/**
 * What still stops a video from showing on the website ('' = nothing).
 *
 * @param int $post_id Video ID.
 * @return string
 */
function loopin_video_problem( $post_id ) {
	$file = (int) get_post_meta( $post_id, '_loopin_video_file', true );
	if ( ! $file || ! wp_get_attachment_url( $file ) ) {
		return __( 'Choose a video file.', 'loopin' );
	}
	if ( 'video/mp4' !== get_post_mime_type( $file ) ) {
		return __( 'This file is not an MP4. Please export the video as MP4 (H.264) and choose it again.', 'loopin' );
	}
	if ( ! isset( loopin_video_categories()[ get_post_meta( $post_id, '_loopin_video_category', true ) ] ) ) {
		return __( 'Choose a category.', 'loopin' );
	}
	return '';
}

/* ---------- The form in WordPress ---------- */

/**
 * Grey hint text inside the title box.
 *
 * @param string  $text Default hint.
 * @param WP_Post $post Post being edited.
 * @return string
 */
function loopin_video_title_hint( $text, $post ) {
	return 'loopin_video' === $post->post_type ? __( 'Video name, e.g. Coat Union: New Stock (not shown on the page)', 'loopin' ) : $text;
}
add_filter( 'enter_title_here', 'loopin_video_title_hint', 10, 2 );

/**
 * Add the "Video and category" box.
 */
function loopin_video_box() {
	add_meta_box( 'loopin-video-box', __( 'Video and category', 'loopin' ), 'loopin_video_box_html', 'loopin_video', 'normal', 'high' );
}
add_action( 'add_meta_boxes_loopin_video', 'loopin_video_box' );

/**
 * Print the "Video and category" box.
 *
 * @param WP_Post $post Video being edited.
 */
function loopin_video_box_html( $post ) {
	$file     = (int) get_post_meta( $post->ID, '_loopin_video_file', true );
	$url      = $file ? (string) wp_get_attachment_url( $file ) : '';
	$category = get_post_meta( $post->ID, '_loopin_video_category', true );
	wp_nonce_field( 'loopin_video_save', 'loopin_video_nonce' );
	?>
	<h3><?php esc_html_e( '1. Video file', 'loopin' ); ?></h3>
	<input type="hidden" name="loopin_video_file" id="loopin-video-file" value="<?php echo esc_attr( $file ? $file : '' ); ?>">
	<video id="loopin-video-preview" controls preload="metadata" src="<?php echo esc_url( $url ); ?>" style="max-width:200px;border-radius:8px;background:#000;<?php echo $url ? '' : 'display:none;'; ?>"></video>
	<p><button type="button" class="button button-primary" id="loopin-video-choose"><?php esc_html_e( 'Choose or upload video', 'loopin' ); ?></button></p>
	<p id="loopin-video-message" role="status" style="color:#b32d2e;font-weight:600;"></p>
	<p class="description"><?php esc_html_e( 'Tall MP4 video (9:16), best at 720 x 1280 and under 15 MB. Big files start slowly on phones.', 'loopin' ); ?></p>

	<h3><?php esc_html_e( '2. Category', 'loopin' ); ?></h3>
	<fieldset>
		<legend class="screen-reader-text"><?php esc_html_e( 'Category', 'loopin' ); ?></legend>
		<?php foreach ( loopin_video_categories() as $key => $name ) : ?>
			<p><label><input type="radio" name="loopin_video_category" value="<?php echo esc_attr( $key ); ?>" <?php checked( $category, $key ); ?>> <?php echo esc_html( $name ); ?></label></p>
		<?php endforeach; ?>
	</fieldset>
	<?php
}

/**
 * Media window for the "Choose or upload video" button.
 *
 * @param string $hook Current admin screen.
 */
function loopin_video_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'loopin_video' !== get_current_screen()->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'loopin-video-admin', get_theme_file_uri( 'assets/js/video-admin.js' ), array( 'media-editor' ), LOOPIN_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'loopin_video_admin_assets' );

/**
 * Save the file and category.
 *
 * @param int $post_id Video ID.
 */
function loopin_video_save( $post_id ) {
	if ( ! isset( $_POST['loopin_video_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['loopin_video_nonce'] ), 'loopin_video_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$file     = isset( $_POST['loopin_video_file'] ) ? absint( $_POST['loopin_video_file'] ) : 0;
	$category = isset( $_POST['loopin_video_category'] ) ? sanitize_key( $_POST['loopin_video_category'] ) : '';

	update_post_meta( $post_id, '_loopin_video_file', $file );
	update_post_meta( $post_id, '_loopin_video_category', isset( loopin_video_categories()[ $category ] ) ? $category : '' );
}
add_action( 'save_post_loopin_video', 'loopin_video_save' );

/**
 * Tell the person editing when a video cannot show on the website yet.
 */
function loopin_video_notice() {
	$screen = get_current_screen();
	$post   = get_post();
	if ( ! $screen || 'post' !== $screen->base || 'loopin_video' !== $screen->post_type || ! $post || 'auto-draft' === $post->post_status ) {
		return;
	}
	$problem = loopin_video_problem( $post->ID );
	if ( $problem ) {
		echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'This video is not on the website yet.', 'loopin' ) . '</strong> ' . esc_html( $problem ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'loopin_video_notice' );

/**
 * Messages after saving: link to the Videos page.
 *
 * @param array $messages Default messages.
 * @return array
 */
function loopin_video_messages( $messages ) {
	$link = ' <a href="' . esc_url( home_url( '/videos/' ) ) . '" target="_blank">' . esc_html__( 'Open the Videos page', 'loopin' ) . '</a>';

	$messages['loopin_video'] = array(
		0  => '',
		1  => __( 'Video updated.', 'loopin' ) . $link,
		4  => __( 'Video updated.', 'loopin' ) . $link,
		6  => __( 'Video published.', 'loopin' ) . $link,
		7  => __( 'Video saved.', 'loopin' ),
		8  => __( 'Video submitted.', 'loopin' ),
		9  => __( 'Video scheduled.', 'loopin' ),
		10 => __( 'Draft saved. Press Publish to show it on the website.', 'loopin' ),
	);
	return $messages;
}
add_filter( 'post_updated_messages', 'loopin_video_messages' );

/**
 * Columns in the Videos list.
 *
 * @param array $columns Default columns.
 * @return array
 */
function loopin_video_columns( $columns ) {
	return array(
		'cb'              => $columns['cb'],
		'loopin_cover'    => __( 'Cover', 'loopin' ),
		'title'           => __( 'Video', 'loopin' ),
		'loopin_category' => __( 'Category', 'loopin' ),
		'loopin_live'     => __( 'On the website', 'loopin' ),
		'date'            => __( 'Date', 'loopin' ),
	);
}
add_filter( 'manage_loopin_video_posts_columns', 'loopin_video_columns' );

/**
 * Fill the columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Video ID.
 */
function loopin_video_column( $column, $post_id ) {
	if ( 'loopin_cover' === $column ) {
		echo get_the_post_thumbnail( $post_id, array( 45, 80 ) );
	} elseif ( 'loopin_category' === $column ) {
		$categories = loopin_video_categories();
		$key        = get_post_meta( $post_id, '_loopin_video_category', true );
		echo esc_html( isset( $categories[ $key ] ) ? $categories[ $key ] : '' );
	} elseif ( 'loopin_live' === $column ) {
		$problem = loopin_video_problem( $post_id );
		if ( $problem ) {
			echo esc_html( __( 'No.', 'loopin' ) . ' ' . $problem );
		} else {
			echo esc_html( 'publish' === get_post_status( $post_id ) ? __( 'Yes', 'loopin' ) : __( 'No, not published', 'loopin' ) );
		}
	}
}
add_action( 'manage_loopin_video_posts_custom_column', 'loopin_video_column', 10, 2 );

/* ---------- The page ---------- */

/**
 * Clear the saved copy of the Videos page when a video changes, so visitors
 * see the change straight away.
 *
 * @param int $post_id Post that changed.
 */
function loopin_video_refresh_page( $post_id ) {
	if ( 'loopin_video' !== get_post_type( $post_id ) ) {
		return;
	}
	$page = get_page_by_path( 'videos' );
	if ( $page ) {
		do_action( 'litespeed_purge_post', $page->ID );
	}
}
add_action( 'save_post_loopin_video', 'loopin_video_refresh_page', 99 );
add_action( 'trashed_post', 'loopin_video_refresh_page' );
add_action( 'untrashed_post', 'loopin_video_refresh_page' );
add_action( 'before_delete_post', 'loopin_video_refresh_page' );

/**
 * All category rows with their videos. Categories without videos are left out.
 * Titles are not printed under the videos (client's choice); screen readers still get them.
 *
 * @return string
 */
function loopin_videos_html() {
	$rows  = array_fill_keys( array_keys( loopin_video_categories() ), array() );
	$posts = get_posts(
		array(
			'post_type'   => 'loopin_video',
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => array(
				'date' => 'DESC',
				'ID'   => 'DESC',
			),
		)
	);
	foreach ( $posts as $post ) {
		if ( ! loopin_video_problem( $post->ID ) ) {
			$rows[ get_post_meta( $post->ID, '_loopin_video_category', true ) ][] = $post;
		}
	}

	$number = 0;
	ob_start();
	foreach ( loopin_video_categories() as $key => $name ) :
		if ( ! $rows[ $key ] ) {
			continue;
		}
		++$number;
		?>
	<section class="loopin-works__row" aria-labelledby="<?php echo esc_attr( 'videos-' . $key ); ?>">
		<div class="loopin-works__head">
			<span class="loopin-works__number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $number ) ); ?></span>
			<h2 class="loopin-works__title" id="<?php echo esc_attr( 'videos-' . $key ); ?>"><?php echo esc_html( $name ); ?></h2>
		</div>
		<div class="loopin-works__videos">
		<?php
		foreach ( $rows[ $key ] as $post ) :
			$url   = wp_get_attachment_url( (int) get_post_meta( $post->ID, '_loopin_video_file', true ) );
			$cover = get_the_post_thumbnail_url( $post, 'full' );
			$title = $post->post_title;
			?>
			<figure class="loopin-work">
				<div class="loopin-work__frame">
					<?php if ( $cover ) : ?>
					<video class="loopin-work__video" controls playsinline preload="none" width="720" height="1280" data-no-lazy="1" poster="<?php echo esc_url( $cover ); ?>" src="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $title ); ?>"></video>
					<?php else : ?>
					<video class="loopin-work__video" controls playsinline preload="metadata" width="720" height="1280" data-no-lazy="1" src="<?php echo esc_url( $url . '#t=1' ); ?>" aria-label="<?php echo esc_attr( $title ); ?>"></video>
					<?php endif; ?>
				</div>
			</figure>
		<?php endforeach; ?>
		</div>
	</section>
		<?php
	endforeach;
	return ob_get_clean();
}
