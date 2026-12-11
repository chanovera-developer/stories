<?php
/**
 * Author profile fields for local avatars and social links.
 *
 * @package Stories
 * @subpackage Inc
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Social networks supported in author profiles.
 *
 * @return array Network keys and labels.
 */
function stories_get_author_social_networks() {
	return array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'x'         => 'X',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'threads'   => 'Threads',
		'website'   => __( 'Sitio web', 'stories' ),
		'other'     => __( 'Otra', 'stories' ),
	);
}

/**
 * Render author avatar and social profile fields.
 *
 * @param WP_User $user User being edited.
 */
function stories_render_author_profile_fields( $user ) {
	$avatar_id = absint( get_user_meta( $user->ID, '_stories_avatar_id', true ) );
	$avatar    = $avatar_id ? wp_get_attachment_image( $avatar_id, 'thumbnail', false, array( 'class' => 'stories-author-avatar-preview' ) ) : '';
	$socials   = get_user_meta( $user->ID, '_stories_social_links', true );
	$socials   = is_array( $socials ) ? $socials : array();

	if ( empty( $socials ) ) {
		$socials[] = array(
			'network' => '',
			'url'     => '',
		);
	}
	?>
	<h2><?php esc_html_e( 'Perfil de autor de Stories', 'stories' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="stories-author-avatar-id"><?php esc_html_e( 'Avatar local', 'stories' ); ?></label></th>
			<td>
				<div class="stories-author-avatar-preview-wrap" <?php echo $avatar ? '' : 'hidden'; ?>>
					<?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<input type="hidden" id="stories-author-avatar-id" name="stories_author_avatar_id" value="<?php echo esc_attr( $avatar_id ); ?>">
				<button type="button" class="button stories-author-avatar-select"><?php echo $avatar ? esc_html__( 'Cambiar avatar', 'stories' ) : esc_html__( 'Seleccionar avatar', 'stories' ); ?></button>
				<button type="button" class="button stories-author-avatar-remove" <?php echo $avatar ? '' : 'hidden'; ?>><?php esc_html_e( 'Quitar avatar', 'stories' ); ?></button>
				<p class="description"><?php esc_html_e( 'Selecciona una imagen de la biblioteca de medios. Si no eliges una, se usará el avatar predeterminado.', 'stories' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Redes sociales', 'stories' ); ?></th>
			<td>
				<div class="stories-author-socials">
					<?php foreach ( $socials as $index => $social ) : ?>
						<?php stories_render_author_social_row( $index, $social ); ?>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button stories-author-social-add"><?php esc_html_e( 'Añadir red social', 'stories' ); ?></button>
				<p class="description"><?php esc_html_e( 'Añade las redes y enlaces que quieras mostrar junto al autor.', 'stories' ); ?></p>
			</td>
		</tr>
	</table>
	<?php wp_nonce_field( 'stories_author_profile_' . $user->ID, 'stories_author_profile_nonce' ); ?>
	<template id="stories-author-social-row-template">
		<?php stories_render_author_social_row( '__INDEX__', array() ); ?>
	</template>
	<?php
}
add_action( 'show_user_profile', 'stories_render_author_profile_fields' );
add_action( 'edit_user_profile', 'stories_render_author_profile_fields' );

/**
 * Render a single social network field row.
 *
 * @param int|string $index Row index.
 * @param array      $social Social network and URL.
 */
function stories_render_author_social_row( $index, $social ) {
	$social   = is_array( $social ) ? $social : array();
	$networks = stories_get_author_social_networks();
	$network  = isset( $social['network'] ) && is_string( $social['network'] ) ? sanitize_key( $social['network'] ) : '';
	$url      = isset( $social['url'] ) && is_string( $social['url'] ) ? $social['url'] : '';
	?>
	<div class="stories-author-social-row" style="display:flex;gap:8px;margin-bottom:8px;align-items:center;">
		<label class="screen-reader-text" for="stories-author-social-network-<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Red social', 'stories' ); ?></label>
		<select id="stories-author-social-network-<?php echo esc_attr( $index ); ?>" name="stories_author_socials[<?php echo esc_attr( $index ); ?>][network]">
			<option value=""><?php esc_html_e( 'Selecciona una red', 'stories' ); ?></option>
			<?php foreach ( $networks as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $network, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<label class="screen-reader-text" for="stories-author-social-url-<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Enlace de la red social', 'stories' ); ?></label>
		<input type="url" class="regular-text" id="stories-author-social-url-<?php echo esc_attr( $index ); ?>" name="stories_author_socials[<?php echo esc_attr( $index ); ?>][url]" value="<?php echo esc_attr( $url ); ?>" placeholder="https://">
		<button type="button" class="button stories-author-social-remove"><?php esc_html_e( 'Quitar', 'stories' ); ?></button>
	</div>
	<?php
}

/**
 * Save author profile fields.
 *
 * @param int $user_id User ID.
 */
function stories_save_author_profile_fields( $user_id ) {
	if (
		! isset( $_POST['stories_author_profile_nonce'] )
		|| ! is_string( $_POST['stories_author_profile_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['stories_author_profile_nonce'] ) ), 'stories_author_profile_' . $user_id )
		|| ! current_user_can( 'edit_user', $user_id )
	) {
		return;
	}

	$avatar_id = isset( $_POST['stories_author_avatar_id'] ) ? absint( $_POST['stories_author_avatar_id'] ) : 0;
	if ( $avatar_id && wp_attachment_is_image( $avatar_id ) && current_user_can( 'edit_post', $avatar_id ) ) {
		update_user_meta( $user_id, '_stories_avatar_id', $avatar_id );
	} else {
		delete_user_meta( $user_id, '_stories_avatar_id' );
	}

	$networks  = stories_get_author_social_networks();
	$submitted = isset( $_POST['stories_author_socials'] ) && is_array( $_POST['stories_author_socials'] )
		? wp_unslash( $_POST['stories_author_socials'] )
		: array();
	$socials   = array();

	foreach ( $submitted as $social ) {
		if ( ! is_array( $social ) ) {
			continue;
		}

		$network = isset( $social['network'] ) && is_string( $social['network'] ) ? sanitize_key( $social['network'] ) : '';
		$url     = isset( $social['url'] ) && is_string( $social['url'] ) ? esc_url_raw( $social['url'], array( 'http', 'https' ) ) : '';

		if ( isset( $networks[ $network ] ) && $url && wp_parse_url( $url, PHP_URL_HOST ) ) {
			$socials[] = array(
				'network' => $network,
				'url'     => $url,
			);
		}
	}

	if ( $socials ) {
		update_user_meta( $user_id, '_stories_social_links', $socials );
	} else {
		delete_user_meta( $user_id, '_stories_social_links' );
	}
}
add_action( 'personal_options_update', 'stories_save_author_profile_fields' );
add_action( 'edit_user_profile_update', 'stories_save_author_profile_fields' );

/**
 * Use a locally uploaded author image instead of Gravatar when available.
 *
 * @param array           $args        Avatar arguments.
 * @param int|string|object $id_or_email User ID, email, or comment.
 * @return array Avatar arguments.
 */
function stories_filter_author_avatar_data( $args, $id_or_email ) {
	$user_id = isset( $args['user_id'] ) ? absint( $args['user_id'] ) : 0;

	if ( ! $user_id ) {
		if ( $id_or_email instanceof WP_User ) {
			$user_id = $id_or_email->ID;
		} elseif ( is_numeric( $id_or_email ) ) {
			$user_id = absint( $id_or_email );
		} elseif ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
			$user = get_user_by( 'email', $id_or_email );
			$user_id = $user ? $user->ID : 0;
		} elseif ( is_object( $id_or_email ) && isset( $id_or_email->user_id ) ) {
			$user_id = absint( $id_or_email->user_id );
		}
	}

	if ( ! $user_id ) {
		return $args;
	}

	$avatar_id  = absint( get_user_meta( $user_id, '_stories_avatar_id', true ) );
	$avatar_url = $avatar_id ? wp_get_attachment_image_url( $avatar_id, 'thumbnail' ) : false;

	if ( $avatar_url ) {
		$args['url']          = $avatar_url;
		$args['found_avatar'] = true;
	}

	return $args;
}
add_filter( 'get_avatar_data', 'stories_filter_author_avatar_data', 10, 2 );

/**
 * Load the media picker on user profile screens only.
 *
 * @param string $hook Current admin screen hook.
 */
function stories_enqueue_author_profile_assets( $hook ) {
	if ( ! in_array( $hook, array( 'profile.php', 'user-edit.php' ), true ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'stories-author-profile',
		STORIES_URI . '/assets/js/author-profile.js',
		array( 'jquery' ),
		stories_get_asset_version( '/assets/js/author-profile.js' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'stories_enqueue_author_profile_assets' );
