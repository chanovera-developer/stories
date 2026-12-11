<?php
/**
 * Editable SEO metadata for public content.
 *
 * @package Stories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the custom SEO title for a post.
 *
 * @param int $post_id Post ID. Defaults to the queried post.
 * @return string
 */
function stories_get_seo_title( $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_queried_object_id();
	$title   = $post_id ? get_post_meta( $post_id, '_stories_seo_title', true ) : '';

	return is_string( $title ) ? trim( $title ) : '';
}

/**
 * Get the custom SEO description for a post.
 *
 * @param int $post_id Post ID. Defaults to the queried post.
 * @return string
 */
function stories_get_seo_description( $post_id = 0 ) {
	$post_id     = $post_id ? absint( $post_id ) : get_queried_object_id();
	$description = $post_id ? get_post_meta( $post_id, '_stories_seo_description', true ) : '';

	return is_string( $description ) ? trim( $description ) : '';
}

/**
 * Get the generated SEO title for a post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function stories_get_generated_seo_title( $post_id ) {
	$post = get_post( absint( $post_id ) );
	if ( ! $post ) {
		return '';
	}

	$title      = get_the_title( $post );
	$site_name  = get_bloginfo( 'name', 'display' );
	$separator  = function_exists( 'get_document_title_separator' ) ? get_document_title_separator() : '-';
	$title      = '' !== $site_name ? $title . ' ' . $separator . ' ' . $site_name : $title;

	return (string) apply_filters( 'stories_generated_seo_title', $title, $post->ID );
}

/**
 * Get the generated SEO description for a post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function stories_get_generated_seo_description( $post_id ) {
	$post = get_post( absint( $post_id ) );
	if ( ! $post ) {
		return '';
	}

	$description = $post->post_excerpt;
	if ( '' === trim( $description ) ) {
		$description = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	}

	$description = preg_replace( '/\s+/', ' ', $description );
	$description = wp_trim_words( trim( $description ), 28, '...' );

	return (string) apply_filters( 'stories_generated_seo_description', $description, $post->ID );
}

/**
 * Register the SEO metadata editor for public post types.
 */
function stories_register_seo_metabox() {
	$post_types = get_post_types( array( 'public' => true ), 'names' );
	unset( $post_types['attachment'] );

	foreach ( $post_types as $post_type ) {
		add_meta_box(
			'stories_seo_metadata',
			__( 'SEO / Posicionamiento en buscadores', 'stories' ),
			'stories_render_seo_metabox',
			$post_type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'stories_register_seo_metabox' );

/**
 * Render the editable SEO title and description fields.
 *
 * @param WP_Post $post Current post.
 */
function stories_render_seo_metabox( $post ) {
	wp_nonce_field( 'stories_save_seo_metadata', 'stories_seo_metadata_nonce' );
	$saved_title       = stories_get_seo_title( $post->ID );
	$saved_description = stories_get_seo_description( $post->ID );
	$generated_title   = '' === $saved_title ? stories_get_generated_seo_title( $post->ID ) : '';
	$generated_desc    = '' === $saved_description ? stories_get_generated_seo_description( $post->ID ) : '';
	$seo_title         = '' !== $saved_title ? $saved_title : $generated_title;
	$seo_description   = '' !== $saved_description ? $saved_description : $generated_desc;
	?>
	<p><?php esc_html_e( 'Los campos muestran los valores SEO actuales. Si los dejas sin cambios, Stories seguirá generándolos automáticamente; al modificarlos se guardarán como valores personalizados. Vacía un campo y guarda para volver al valor automático.', 'stories' ); ?></p>
	<p>
		<label for="stories-seo-title"><strong><?php esc_html_e( 'Título SEO / SEO title', 'stories' ); ?></strong></label>
		<input type="text" id="stories-seo-title" name="stories_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" class="widefat" maxlength="120">
		<input type="hidden" name="stories_seo_title_generated" value="<?php echo esc_attr( $generated_title ); ?>">
		<span class="description"><?php esc_html_e( 'Recomendado: aproximadamente 50–60 caracteres.', 'stories' ); ?></span>
	</p>
	<p>
		<label for="stories-seo-description"><strong><?php esc_html_e( 'Descripción SEO / Meta description', 'stories' ); ?></strong></label>
		<textarea id="stories-seo-description" name="stories_seo_description" rows="4" class="widefat" maxlength="300"><?php echo esc_textarea( $seo_description ); ?></textarea>
		<input type="hidden" name="stories_seo_description_generated" value="<?php echo esc_attr( $generated_desc ); ?>">
		<span class="description"><?php esc_html_e( 'Resume el contenido para los resultados de búsqueda; procura usar aproximadamente 150–160 caracteres.', 'stories' ); ?></span>
	</p>
	<?php
}

/**
 * Save SEO metadata from the editor.
 *
 * @param int $post_id Saved post ID.
 */
function stories_save_seo_metadata( $post_id ) {
	if ( ! isset( $_POST['stories_seo_metadata_nonce'] ) || ! is_string( $_POST['stories_seo_metadata_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['stories_seo_metadata_nonce'] ) ), 'stories_save_seo_metadata' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'stories_seo_title'       => array( '_stories_seo_title', 'sanitize_text_field', 'stories_seo_title_generated' ),
		'stories_seo_description' => array( '_stories_seo_description', 'sanitize_textarea_field', 'stories_seo_description_generated' ),
	);

	foreach ( $fields as $field_name => $field_config ) {
		if ( ! isset( $_POST[ $field_name ] ) || ! is_string( $_POST[ $field_name ] ) ) {
			continue;
		}

		$raw_value = wp_unslash( $_POST[ $field_name ] );
		if ( ! is_string( $raw_value ) ) {
			continue;
		}

		$value = call_user_func( $field_config[1], $raw_value );
		$generated_value = '';
		if ( isset( $_POST[ $field_config[2] ] ) && is_string( $_POST[ $field_config[2] ] ) ) {
			$generated_value = call_user_func( $field_config[1], wp_unslash( $_POST[ $field_config[2] ] ) );
		}

		if ( '' === trim( $value ) || ( '' !== trim( $generated_value ) && $value === $generated_value ) ) {
			delete_post_meta( $post_id, $field_config[0] );
		} else {
			update_post_meta( $post_id, $field_config[0], $value );
		}
	}
}
add_action( 'save_post', 'stories_save_seo_metadata' );

/**
 * Use a custom SEO title instead of the generated document title.
 *
 * @param string $title Default document title.
 * @return string
 */
function stories_filter_document_title( $title ) {
	if ( ! is_singular() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || function_exists( 'seopress_init' ) ) {
		return $title;
	}

	$seo_title = stories_get_seo_title( get_queried_object_id() );

	return '' !== $seo_title ? $seo_title : $title;
}
add_filter( 'pre_get_document_title', 'stories_filter_document_title', 20 );
