<?php
/**
 * Stories WP Admin Panel Options
 *
 * Configures the custom theme administration options panel in WordPress admin.
 *
 * @package Stories
 * @subpackage Inc
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme options page in WordPress Admin menu.
 */
function stories_add_admin_menu() {
	add_menu_page(
		__( 'Opciones del tema "Stories"', 'stories' ),
		__( 'Stories', 'stories' ),
		'manage_options',
		'stories_options',
		'stories_render_options_page',
		'dashicons-admin-generic',
		59
	);
}
add_action( 'admin_menu', 'stories_add_admin_menu' );

/**
 * Enqueue Admin Styles for Stories Options page.
 *
 * @param string $hook The current admin page hook.
 */
function stories_admin_options_scripts( $hook ) {
	if ( false === strpos( $hook, 'stories_options' ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );

	wp_enqueue_style(
		'stories-admin-options',
		STORIES_URI . '/assets/css/admin-options.css',
		array( 'wp-color-picker' ),
		STORIES_VERSION . '.' . time()
	);

	wp_enqueue_script(
		'stories-admin-contact-items',
		STORIES_URI . '/assets/js/admin-contact-items.js',
		array(),
		filemtime( STORIES_DIR . '/assets/js/admin-contact-items.js' ),
		true
	);

	wp_add_inline_script(
		'wp-color-picker',
		'jQuery(document).ready(function($){
			$(".stories-custom-color-row .stories-color-picker").wpColorPicker();

			function toggleCustomColors() {
				var selected = $("input[name=\"stories_theme_options[color_scheme]\"]:checked").val() || $("#stories_color_scheme_select").val();
				if (selected === "custom") {
					$(".stories-custom-color-row").closest("tr").show();
				} else {
					$(".stories-custom-color-row").closest("tr").hide();
				}
			}

			$("input[name=\"stories_theme_options[color_scheme]\"], #stories_color_scheme_select").on("change", function() {
				$(".stories-color-scheme-card").removeClass("is-selected");
				$(this).closest(".stories-color-scheme-card").addClass("is-selected");
				toggleCustomColors();
			});

			toggleCustomColors();

			$(document).on("click", ".stories-edit-scheme-btn", function(e) {
				e.preventDefault();
				e.stopPropagation();
				var dialogId = $(this).attr("aria-controls");
				var dialog = document.getElementById(dialogId);
				if (dialog && typeof dialog.showModal === "function") {
					dialog.showModal();
					$(dialog).find(".stories-color-picker").each(function() {
						var colorInput = $(this);
						if (!colorInput.hasClass("wp-color-picker")) {
							colorInput.wpColorPicker({
								change: function(event, ui) {
									colorInput.val(ui.color.toString());
									markColorAsCustomized(colorInput);
								}
							});
						}
					});
				}
			});

			$(document).on("click", ".stories-color-dialog-close", function() {
				var dialog = $(this).closest(".stories-color-dialog")[0];
				if (dialog && dialog.open) {
					dialog.close();
				}
			});

			$(".stories-color-dialog").on("click", function(e) {
				if (e.target === this) {
					this.close();
				}
			});

			function markColorAsCustomized(colorInput) {
				colorInput.attr("name", colorInput.data("option-name"));
				colorInput.closest(".stories-color-edit-controls").find(".stories-color-reset-state").removeAttr("name");
			}

			$(document).on("input change", ".stories-color-edit-item .stories-color-picker", function() {
				markColorAsCustomized($(this));
			});

			$(document).on("click", ".stories-reset-color-btn", function() {
				var button = $(this);
				var controls = button.closest(".stories-color-edit-controls");
				var colorInput = controls.find(".stories-color-picker");
				var resetState = controls.find(".stories-color-reset-state");
				var defaultColor = colorInput.data("default-color");

				colorInput.wpColorPicker("color", defaultColor);
				colorInput.removeAttr("name");
				resetState.attr("name", resetState.data("reset-name")).val("1");
			});

			// Font select live specimen update
			$(document).on("change", ".stories-font-select", function() {
				var select = $(this);
				var targetId = select.data("preview");
				var selectedOpt = select.find("option:selected");
				var fontFamily = selectedOpt.data("font-family") || select.val();
				var fontName = selectedOpt.text().trim();
				var previewBox = $("#" + targetId);

				if (previewBox.length) {
					previewBox.css("font-family", fontFamily);
					previewBox.find(".specimen-name").text(fontName);
				}
			});

			// Media uploader for footer logo & images
			$(document).on("click", ".stories-media-upload-btn", function(e) {
				e.preventDefault();
				var button = $(this);
				var targetId = button.data("target");
				var wrapper = $("#wrapper_" + targetId);
				var input = $("#" + targetId);
				var preview = wrapper.find(".stories-media-preview");
				var removeBtn = wrapper.find(".stories-media-remove-btn");

				var frame = wp.media({
					title: "Seleccionar o subir imagen",
					button: { text: "Usar esta imagen" },
					multiple: false
				});

				frame.on("select", function() {
					var attachment = frame.state().get("selection").first().toJSON();
					input.val(attachment.url);
					preview.find("img").attr("src", attachment.url);
					preview.show();
					removeBtn.show();
					button.text("Cambiar Imagen");
				});

				frame.open();
			});

			$(document).on("click", ".stories-media-remove-btn", function(e) {
				e.preventDefault();
				var button = $(this);
				var targetId = button.data("target");
				var wrapper = $("#wrapper_" + targetId);
				var input = $("#" + targetId);
				var preview = wrapper.find(".stories-media-preview");
				var uploadBtn = wrapper.find(".stories-media-upload-btn");

				input.val("");
				preview.hide().find("img").attr("src", "");
				button.hide();
				uploadBtn.text("Seleccionar Imagen");
			});
		});'
	);
}
add_action( 'admin_enqueue_scripts', 'stories_admin_options_scripts' );

/**
 * Register theme settings using the Settings API.
 */
function stories_settings_init() {
	register_setting(
		'stories_options_group',
		'stories_theme_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'stories_sanitize_theme_options',
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 1: Google Tag Manager
	 * ------------------------------------------------------------------------- */
	add_settings_section(
		'stories_gtm_section',
		__( 'Google Tag Manager', 'stories' ),
		'__return_empty_string',
		'stories_options'
	);

	add_settings_field(
		'gtm_enable',
		__( 'Activar Google Tag Manager', 'stories' ),
		'stories_render_toggle_field',
		'stories_options',
		'stories_gtm_section',
		array(
			'id'          => 'gtm_enable',
			'description' => '',
		)
	);

	add_settings_field(
		'gtm_id',
		__( 'Google Tag Manager ID', 'stories' ),
		'stories_gtm_id_render',
		'stories_options',
		'stories_gtm_section'
	);

	/* -------------------------------------------------------------------------
	 * Section 2: Optimización y Limpieza del <head>
	 * ------------------------------------------------------------------------- */
	add_settings_section(
		'stories_head_cleanup_section',
		__( 'Optimización y Limpieza del HEAD', 'stories' ),
		'__return_empty_string',
		'stories_options'
	);

	add_settings_field(
		'disable_emojis',
		__( 'Desactivar Emojis', 'stories' ),
		'stories_render_toggle_field',
		'stories_options',
		'stories_head_cleanup_section',
		array(
			'id'          => 'disable_emojis',
			'description' => __( 'Elimina scripts y estilos de emojis antiguos para usar emojis nativos del sistema y reducir peticiones JS.', 'stories' ),
		)
	);

	add_settings_field(
		'disable_block_styles',
		__( 'Desactivar CSS de Bloques', 'stories' ),
		'stories_render_toggle_field',
		'stories_options',
		'stories_head_cleanup_section',
		array(
			'id'          => 'disable_block_styles',
			'description' => __( 'Evita cargar la hoja de estilos de Gutenberg (wp-block-library y global-styles) en el frontend.', 'stories' ),
		)
	);

	add_settings_field(
		'clean_meta_tags',
		__( 'Limpiar Meta Tags innecesarios', 'stories' ),
		'stories_render_toggle_field',
		'stories_options',
		'stories_head_cleanup_section',
		array(
			'id'          => 'clean_meta_tags',
			'description' => __( 'Oculta la versión de WordPress (wp_generator), enlaces RSD, Windows Live Writer y shortlinks.', 'stories' ),
		)
	);

	add_settings_field(
		'disable_oembed',
		__( 'Desactivar scripts de oEmbed', 'stories' ),
		'stories_render_toggle_field',
		'stories_options',
		'stories_head_cleanup_section',
		array(
			'id'          => 'disable_oembed',
			'description' => __( 'Desactiva los scripts de incrustación de oEmbed y enlaces de descubrimiento en el head.', 'stories' ),
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 3: Soporte Multilenguaje (i18n)
	 * ------------------------------------------------------------------------- */
	add_settings_section(
		'stories_i18n_section',
		__( 'Soporte Multilenguaje', 'stories' ),
		'__return_empty_string',
		'stories_options'
	);

	add_settings_field(
		'enable_multilingual',
		__( 'Activar Soporte Multilenguaje', 'stories' ),
		'stories_render_toggle_field',
		'stories_options',
		'stories_i18n_section',
		array(
			'id'          => 'enable_multilingual',
			'default'     => 0,
			'description' => __( 'Activa el selector, la clonación y emparejamiento de entradas/páginas, la navegación, las barras laterales y el filtrado de entradas, categorías y etiquetas por idioma. Se mantiene apagado para no alterar sitios monolingües; actívalo en sitios bilingües.', 'stories' ),
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 4: Navigation Menus
	 * ------------------------------------------------------------------------- */
	add_settings_section(
		'stories_navigation_section',
		__( 'Menús de navegación', 'stories' ),
		'__return_empty_string',
		'stories_options'
	);

	add_settings_field(
		'special_menu_page',
		__( 'Menú alternativo en', 'stories' ),
		'stories_render_special_menu_page_field',
		'stories_options',
		'stories_navigation_section'
	);

	/* -------------------------------------------------------------------------
	 * Section 5: Estilos y Apariencia
	 * ------------------------------------------------------------------------- */
	add_settings_section(
		'stories_appearance_section',
		__( 'Estilos y Apariencia', 'stories' ),
		'__return_empty_string',
		'stories_options'
	);

	add_settings_field(
		'enable_is_chromium',
		__( 'Activar clase .is-chromium', 'stories' ),
		'stories_render_toggle_field',
		'stories_options',
		'stories_appearance_section',
		array(
			'id'          => 'enable_is_chromium',
			'default'     => 1,
			'description' => __( 'Activa o desactiva la función en JavaScript que detecta navegadores Chromium y añade la clase .is-chromium al documento.', 'stories' ),
		)
	);

	add_settings_field(
		'color_scheme',
		__( 'Esquema y Paleta de Color', 'stories' ),
		'stories_render_color_scheme_field',
		'stories_options',
		'stories_appearance_section'
	);

	add_settings_field(
		'custom_color_primary',
		__( 'Color Primario Personalizado', 'stories' ),
		'stories_render_color_picker_field',
		'stories_options',
		'stories_appearance_section',
		array(
			'id'          => 'custom_color_primary',
			'default'     => '#8bc34a',
			'description' => __( 'Color principal para botones, bordes activos y elementos destacados.', 'stories' ),
		)
	);

	add_settings_field(
		'custom_color_accent',
		__( 'Color de Acento Personalizado', 'stories' ),
		'stories_render_color_picker_field',
		'stories_options',
		'stories_appearance_section',
		array(
			'id'          => 'custom_color_accent',
			'default'     => '#47b23c',
			'description' => __( 'Color secundario/acento para estados hover y destellos visuales.', 'stories' ),
		)
	);

	add_settings_field(
		'custom_bg_body',
		__( 'Fondo General del Sitio (Body)', 'stories' ),
		'stories_render_color_picker_field',
		'stories_options',
		'stories_appearance_section',
		array(
			'id'          => 'custom_bg_body',
			'default'     => '#f5f7f5',
			'description' => __( 'Color de fondo general para el body/página.', 'stories' ),
		)
	);

	add_settings_field(
		'custom_header_bg',
		__( 'Fondo de Cabecera Personalizado', 'stories' ),
		'stories_render_color_picker_field',
		'stories_options',
		'stories_appearance_section',
		array(
			'id'          => 'custom_header_bg',
			'default'     => '#eaeeea',
			'description' => __( 'Color de fondo para la cabecera principal y barras superiores.', 'stories' ),
		)
	);

	add_settings_field(
		'custom_footer_bg',
		__( 'Fondo de Pie de Página Personalizado', 'stories' ),
		'stories_render_color_picker_field',
		'stories_options',
		'stories_appearance_section',
		array(
			'id'          => 'custom_footer_bg',
			'default'     => '#092327',
			'description' => __( 'Color de fondo para el footer y superposiciones oscuras.', 'stories' ),
		)
	);

	add_settings_field(
		'loop_design',
		__( 'Variante del Tema / Diseño (main*.css)', 'stories' ),
		'stories_render_loop_design_field',
		'stories_options',
		'stories_appearance_section'
	);

	add_settings_field(
		'loop_gap',
		__( 'Espaciado del Loop (Gap)', 'stories' ),
		'stories_render_loop_gap_field',
		'stories_options',
		'stories_appearance_section'
	);

	add_settings_field(
		'pagination_style',
		__( 'Estilo de Paginación', 'stories' ),
		'stories_render_select_field',
		'stories_options',
		'stories_appearance_section',
		array(
			'id'          => 'pagination_style',
			'default'     => 'default',
			'options'     => array(
				'default'   => __( 'Clásico (Tarjetas con línea inferior)', 'stories' ),
				'capsule'   => __( 'Cápsula Flotante (Glassmorphism)', 'stories' ),
				'segmented' => __( 'Control Segmentado (Barra compacta)', 'stories' ),
			),
			'description' => __( 'Selecciona el diseño visual aplicado a la barra de paginación (.navigation.pagination).', 'stories' ),
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 6: Tipografía y Fuentes
	 * ------------------------------------------------------------------------- */
	add_settings_section(
		'stories_typography_section',
		__( 'Tipografía y Fuentes', 'stories' ),
		'stories_render_typography_section_description',
		'stories_options'
	);

	add_settings_field(
		'font_headings',
		__( 'Fuente de Títulos', 'stories' ),
		'stories_render_font_select_field',
		'stories_options',
		'stories_typography_section',
		array(
			'id'          => 'font_headings',
			'default'     => 'manrope',
			'type'        => 'heading',
			'description' => __( 'Selecciona la tipografía para todos los títulos y encabezados (H1-H6, títulos de tarjetas, entradas y cabecera). Escaneada desde assets/fonts.', 'stories' ),
		)
	);

	add_settings_field(
		'font_body',
		__( 'Fuente de Texto General', 'stories' ),
		'stories_render_font_select_field',
		'stories_options',
		'stories_typography_section',
		array(
			'id'          => 'font_body',
			'default'     => 'manrope',
			'type'        => 'body',
			'description' => __( 'Selecciona la tipografía para el cuerpo del texto, párrafos, botones y navegación. Escaneada desde assets/fonts.', 'stories' ),
		)
	);

	add_settings_field(
		'font_monospace',
		__( 'Fuente Monoespaciada (Código)', 'stories' ),
		'stories_render_font_select_field',
		'stories_options',
		'stories_typography_section',
		array(
			'id'          => 'font_monospace',
			'default'     => 'fira-code',
			'type'        => 'mono',
			'description' => __( 'Selecciona la tipografía para bloques de código, preformateado y elementos monoespaciados.', 'stories' ),
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 7: Pie de Página (Footer)
	 * ------------------------------------------------------------------------- */
	add_settings_section(
		'stories_footer_section',
		__( 'Ajustes del Pie de Página (Footer)', 'stories' ),
		'__return_empty_string',
		'stories_options'
	);

	add_settings_field(
		'footer_logo',
		__( 'Logo del Pie de Página', 'stories' ),
		'stories_render_media_field',
		'stories_options',
		'stories_footer_section',
		array(
			'id'          => 'footer_logo',
			'description' => __( 'Opcional. Si se define un logo, se mostrará en lugar del título de la sección Sobre nosotros.', 'stories' ),
		)
	);

	add_settings_field(
		'footer_title',
		__( 'Título de la Sección Sobre Nosotros', 'stories' ),
		'stories_render_bilingual_title_field',
		'stories_options',
		'stories_footer_section'
	);

	add_settings_field(
		'footer_bio',
		__( 'Descripción / Biografía del Sitio', 'stories' ),
		'stories_render_bilingual_bio_field',
		'stories_options',
		'stories_footer_section'
	);

	/* -------------------------------------------------------------------------
	 * Section 8: Contact Information
	 * ------------------------------------------------------------------------- */
	add_settings_section(
		'stories_contact_section',
		__( 'Información de Contacto', 'stories' ),
		'stories_contact_section_description',
		'stories_options'
	);

	add_settings_field(
		'contact_items',
		__( 'Datos de contacto', 'stories' ),
		'stories_render_contact_items_field',
		'stories_options',
		'stories_contact_section'
	);

}
add_action( 'admin_init', 'stories_settings_init' );

/**
 * Return the supported contact item types and their labels.
 *
 * @return array Contact item types.
 */
function stories_get_contact_item_types() {
	return array(
		'phone'    => __( 'Teléfono', 'stories' ),
		'whatsapp' => __( 'WhatsApp', 'stories' ),
		'email'    => __( 'Correo electrónico', 'stories' ),
		'address'  => __( 'Dirección', 'stories' ),
		'hours'    => __( 'Horario de oficina', 'stories' ),
		'website'  => __( 'Sitio web', 'stories' ),
		'custom'   => __( 'Otro', 'stories' ),
	);
}

/**
 * Print the contact section description.
 */
function stories_contact_section_description() {
	echo '<p>' . esc_html__( 'Añade uno o varios datos de contacto. Se mostrarán en la sección CTA de la portada; teléfonos, WhatsApp y correos tendrán enlaces automáticos.', 'stories' ) . '</p>';
}

/**
 * Sanitize theme options array.
 *
 * @param array $input Raw input data.
 * @return array Sanitized options.
 */
function stories_sanitize_theme_options( $input ) {
	$sanitized = array();

	// Checkbox toggles
	$toggle_keys = array( 'gtm_enable', 'disable_emojis', 'disable_block_styles', 'clean_meta_tags', 'disable_oembed', 'enable_is_chromium', 'enable_multilingual' );
	foreach ( $toggle_keys as $key ) {
		$sanitized[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
	}

	// Text fields
	if ( isset( $input['gtm_id'] ) ) {
		$sanitized['gtm_id'] = sanitize_text_field( trim( $input['gtm_id'] ) );
	}

	// Color Scheme
	$available_schemes = function_exists( 'stories_get_color_schemes' ) ? array_keys( stories_get_color_schemes() ) : array( 'evergreen' );
	if ( isset( $input['color_scheme'] ) && in_array( $input['color_scheme'], $available_schemes, true ) ) {
		$sanitized['color_scheme'] = $input['color_scheme'];
	} else {
		$sanitized['color_scheme'] = 'evergreen';
	}

	// Custom Colors
	$color_keys = array( 'custom_color_primary', 'custom_color_accent', 'custom_bg_body', 'custom_header_bg', 'custom_footer_bg' );
	foreach ( $color_keys as $color_key ) {
		if ( ! empty( $input[ $color_key ] ) && is_string( $input[ $color_key ] ) ) {
			$sanitized[ $color_key ] = sanitize_hex_color( $input[ $color_key ] );
		}
	}

	$stored_options = get_option( 'stories_theme_options', array() );
	if ( ! is_array( $stored_options ) ) {
		$stored_options = array();
	}
	$stored_customizations = isset( $stored_options['color_scheme_customizations'] ) && is_array( $stored_options['color_scheme_customizations'] )
		? $stored_options['color_scheme_customizations']
		: array();
	$input_customizations = isset( $input['color_scheme_customizations'] ) && is_array( $input['color_scheme_customizations'] )
		? $input['color_scheme_customizations']
		: array();
	$input_resets = isset( $input['color_scheme_customization_resets'] ) && is_array( $input['color_scheme_customization_resets'] )
		? $input['color_scheme_customization_resets']
		: array();
	$color_customizations = array();
	foreach ( $available_schemes as $scheme_key ) {
		$editable_vars = stories_get_editable_color_scheme_vars( $scheme_key );
		$stored_scheme_customizations = isset( $stored_customizations[ $scheme_key ] ) && is_array( $stored_customizations[ $scheme_key ] )
			? $stored_customizations[ $scheme_key ]
			: array();
		$input_scheme_customizations = isset( $input_customizations[ $scheme_key ] ) && is_array( $input_customizations[ $scheme_key ] )
			? $input_customizations[ $scheme_key ]
			: array();
		$input_scheme_resets = isset( $input_resets[ $scheme_key ] ) && is_array( $input_resets[ $scheme_key ] )
			? $input_resets[ $scheme_key ]
			: array();
		foreach ( $editable_vars as $css_var => $default_color ) {
			if ( ! empty( $input_scheme_resets[ $css_var ] ) ) {
				continue;
			}

			$stored_color = isset( $stored_scheme_customizations[ $css_var ] )
				? $stored_scheme_customizations[ $css_var ]
				: null;
			$input_color  = isset( $input_scheme_customizations[ $css_var ] )
				? $input_scheme_customizations[ $css_var ]
				: null;

			$color = is_string( $input_color ) ? sanitize_hex_color( $input_color ) : null;
			if ( ! $color && is_string( $stored_color ) ) {
				$color = sanitize_hex_color( $stored_color );
			}

			if ( $color ) {
				$color_customizations[ $scheme_key ][ $css_var ] = $color;
			}
		}
	}
	if ( ! empty( $color_customizations ) ) {
		$sanitized['color_scheme_customizations'] = $color_customizations;
	}

	// Loop design
	$available_loop_designs = function_exists( 'stories_get_available_loop_designs' ) ? array_keys( stories_get_available_loop_designs() ) : array( 'default' );
	if ( isset( $input['loop_design'] ) && in_array( $input['loop_design'], $available_loop_designs, true ) ) {
		$sanitized['loop_design'] = $input['loop_design'];
	} else {
		$sanitized['loop_design'] = 'default';
	}

	// Loop gap
	if ( isset( $input['loop_gap'] ) ) {
		$gap = sanitize_text_field( trim( $input['loop_gap'] ) );
		if ( '' !== $gap ) {
			if ( is_numeric( $gap ) ) {
				$gap = floatval( $gap ) <= 5 ? $gap . 'rem' : $gap . 'px';
			}
			$sanitized['loop_gap'] = $gap;
		} else {
			$sanitized['loop_gap'] = '1rem';
		}
	}

	// Pagination style
	$allowed_pagination_styles = array( 'default', 'capsule', 'segmented' );
	if ( isset( $input['pagination_style'] ) && in_array( $input['pagination_style'], $allowed_pagination_styles, true ) ) {
		$sanitized['pagination_style'] = $input['pagination_style'];
	} else {
		$sanitized['pagination_style'] = 'default';
	}

	// Special header menu page.
	$special_menu_page = isset( $input['special_menu_page'] ) && is_scalar( $input['special_menu_page'] )
		? sanitize_text_field( (string) $input['special_menu_page'] )
		: '';
	if ( 'front' === $special_menu_page ) {
		$sanitized['special_menu_page'] = 'front';
	} elseif ( ctype_digit( $special_menu_page ) && absint( $special_menu_page ) > 0 ) {
		$selected_page = get_post( absint( $special_menu_page ) );
		if ( $selected_page && 'page' === $selected_page->post_type && 'trash' !== $selected_page->post_status ) {
			$sanitized['special_menu_page'] = (string) $selected_page->ID;
		} else {
			$sanitized['special_menu_page'] = '';
		}
	} else {
		$sanitized['special_menu_page'] = '';
	}

	// Typography options
	$available_fonts = function_exists( 'stories_get_font_choices' ) ? array_keys( stories_get_font_choices() ) : array( 'manrope', 'bricolage-grotesque', 'fira-code' );

	if ( isset( $input['font_headings'] ) && in_array( $input['font_headings'], $available_fonts, true ) ) {
		$sanitized['font_headings'] = $input['font_headings'];
	} else {
		$sanitized['font_headings'] = 'manrope';
	}

	if ( isset( $input['font_body'] ) && in_array( $input['font_body'], $available_fonts, true ) ) {
		$sanitized['font_body'] = $input['font_body'];
	} else {
		$sanitized['font_body'] = 'manrope';
	}

	if ( isset( $input['font_monospace'] ) && in_array( $input['font_monospace'], $available_fonts, true ) ) {
		$sanitized['font_monospace'] = $input['font_monospace'];
	} else {
		$sanitized['font_monospace'] = 'fira-code';
	}

	// Synchronize with standalone options for broad compatibility
	update_option( 'stories_font_headings', $sanitized['font_headings'] );
	update_option( 'stories_font_body', $sanitized['font_body'] );
	update_option( 'stories_font_monospace', $sanitized['font_monospace'] );

	// Footer fields
	if ( isset( $input['footer_title'] ) ) {
		$sanitized['footer_title'] = sanitize_text_field( trim( $input['footer_title'] ) );
	}
	if ( isset( $input['footer_title_en'] ) ) {
		$sanitized['footer_title_en'] = sanitize_text_field( trim( $input['footer_title_en'] ) );
	}
	if ( isset( $input['footer_bio'] ) ) {
		$sanitized['footer_bio'] = wp_kses_post( trim( $input['footer_bio'] ) );
	}
	if ( isset( $input['footer_bio_en'] ) ) {
		$sanitized['footer_bio_en'] = wp_kses_post( trim( $input['footer_bio_en'] ) );
	}
	if ( isset( $input['footer_logo'] ) ) {
		$sanitized['footer_logo'] = esc_url_raw( trim( $input['footer_logo'] ) );
	}

	if ( isset( $input['contact_items'] ) && is_array( $input['contact_items'] ) ) {
		$contact_types = stories_get_contact_item_types();
		$contact_items = array();

		foreach ( $input['contact_items'] as $contact_item ) {
			if ( ! is_array( $contact_item ) ) {
				continue;
			}

			$type = isset( $contact_item['type'] ) && is_string( $contact_item['type'] )
				? sanitize_key( $contact_item['type'] )
				: '';
			if ( ! isset( $contact_types[ $type ] ) ) {
				$type = 'custom';
			}

			$label = isset( $contact_item['label'] ) && is_string( $contact_item['label'] )
				? sanitize_text_field( trim( $contact_item['label'] ) )
				: '';
			$value = isset( $contact_item['value'] ) && is_string( $contact_item['value'] )
				? ( 'address' === $type || 'hours' === $type || 'custom' === $type
					? sanitize_textarea_field( trim( $contact_item['value'] ) )
					: sanitize_text_field( trim( $contact_item['value'] ) ) )
				: '';
			$url   = isset( $contact_item['url'] ) && is_string( $contact_item['url'] )
				? esc_url_raw( trim( $contact_item['url'] ) )
				: '';

			if ( '' === $value ) {
				continue;
			}

			if ( 'email' === $type ) {
				$value = sanitize_email( $value );
				if ( '' === $value ) {
					continue;
				}
			}

			$contact_items[] = array(
				'type'  => $type,
				'label' => $label,
				'value' => $value,
				'url'   => $url,
			);
		}

		if ( ! empty( $contact_items ) ) {
			$sanitized['contact_items'] = $contact_items;
		}
	}

	return $sanitized;
}

/**
 * Render visual selector field for Color Schemes.
 */
function stories_render_color_scheme_field() {
	$options       = get_option( 'stories_theme_options', array() );
	if ( ! is_array( $options ) ) {
		$options = array();
	}
	$current_value = isset( $options['color_scheme'] ) ? $options['color_scheme'] : 'evergreen';
	$schemes       = function_exists( 'stories_get_color_schemes' ) ? stories_get_color_schemes() : array();
	$customizations = isset( $options['color_scheme_customizations'] ) && is_array( $options['color_scheme_customizations'] )
		? $options['color_scheme_customizations']
		: array();
	$color_labels  = array(
		'--color-primary'              => __( 'Color primario', 'stories' ),
		'--color-primary-hover'        => __( 'Color primario al pasar el cursor', 'stories' ),
		'--color-primary-light'        => __( 'Color primario claro', 'stories' ),
		'--color-primary-accent'       => __( 'Color de acento', 'stories' ),
		'--color-primary-accent-light' => __( 'Color de acento claro', 'stories' ),
		'--button-primary-background'  => __( 'Fondo del botón principal', 'stories' ),
		'--color-secondary'            => __( 'Color secundario', 'stories' ),
		'--color-tertiary'             => __( 'Color terciario', 'stories' ),
		'--color-quaternary'           => __( 'Color cuaternario', 'stories' ),
		'--bg-body'                    => __( 'Fondo de página', 'stories' ),
		'--header-background'          => __( 'Fondo de cabecera', 'stories' ),
		'--footer-background'          => __( 'Fondo del pie de página', 'stories' ),
		'--accent-background-1'        => __( 'Fondo de acento 1', 'stories' ),
		'--accent-background-2'        => __( 'Fondo de acento 2', 'stories' ),
		'--bright-line'                => __( 'Línea clara', 'stories' ),
		'--shadow-color'               => __( 'Color de sombra', 'stories' ),
		'--color-text-heading'         => __( 'Texto de encabezados', 'stories' ),
		'--color-text-body'            => __( 'Texto del cuerpo', 'stories' ),
		'--color-text-muted'           => __( 'Texto atenuado', 'stories' ),
		'--color-text-light'           => __( 'Texto claro', 'stories' ),
		'--color-text-white'           => __( 'Texto blanco', 'stories' ),
		'--color-text-subtle'          => __( 'Texto sutil', 'stories' ),
		'--color-text-footer'          => __( 'Texto del pie de página', 'stories' ),
		'--color-white'                => __( 'Blanco', 'stories' ),
		'--color-black'                => __( 'Negro', 'stories' ),
		'--bg-card'                    => __( 'Fondo de tarjetas', 'stories' ),
		'--bg-dark'                    => __( 'Fondo oscuro', 'stories' ),
		'--bg-quote-front'             => __( 'Fondo de citas', 'stories' ),
		'--border-light'               => __( 'Borde claro', 'stories' ),
		'--format-video-bg'            => __( 'Fondo de etiqueta de video', 'stories' ),
		'--format-video-color'         => __( 'Texto de etiqueta de video', 'stories' ),
		'--format-video-border'        => __( 'Borde de etiqueta de video', 'stories' ),
		'--format-gallery-bg'          => __( 'Fondo de etiqueta de galería', 'stories' ),
		'--format-gallery-color'       => __( 'Texto de etiqueta de galería', 'stories' ),
		'--format-gallery-border'      => __( 'Borde de etiqueta de galería', 'stories' ),
		'--format-quote-bg'            => __( 'Fondo de etiqueta de cita', 'stories' ),
		'--format-quote-color'         => __( 'Texto de etiqueta de cita', 'stories' ),
		'--format-quote-border'        => __( 'Borde de etiqueta de cita', 'stories' ),
		'--format-quote-accent'        => __( 'Acento de etiqueta de cita', 'stories' ),
		'--format-audio-bg'            => __( 'Fondo de etiqueta de audio', 'stories' ),
		'--format-audio-color'         => __( 'Texto de etiqueta de audio', 'stories' ),
		'--format-audio-border'        => __( 'Borde de etiqueta de audio', 'stories' ),
	);
	?>
	<div class="stories-color-schemes-grid">
		<?php foreach ( $schemes as $slug => $scheme ) :
			$is_selected = ( $current_value === $slug );
			$scheme_id   = sanitize_html_class( $slug );
			$dialog_id   = 'stories-color-dialog-' . $scheme_id;
			$color_vars  = stories_get_editable_color_scheme_vars( $slug );
			$color_defaults = stories_get_editable_color_scheme_vars( $slug, false );
			$scheme_customizations = isset( $customizations[ $slug ] ) && is_array( $customizations[ $slug ] )
				? $customizations[ $slug ]
				: array();
			$preview     = array(
				'primary' => isset( $color_vars['--color-primary'] ) ? $color_vars['--color-primary'] : $scheme['preview']['primary'],
				'accent'  => isset( $color_vars['--color-primary-accent'] ) ? $color_vars['--color-primary-accent'] : $scheme['preview']['accent'],
				'header'  => isset( $color_vars['--header-background'] ) ? $color_vars['--header-background'] : $scheme['preview']['header'],
				'footer'  => isset( $color_vars['--footer-background'] ) ? $color_vars['--footer-background'] : $scheme['preview']['footer'],
			);
			?>
			<div class="stories-color-scheme-card <?php echo $is_selected ? 'is-selected' : ''; ?>">
				<input type="radio" name="stories_theme_options[color_scheme]" id="scheme_<?php echo esc_attr( $slug ); ?>" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $current_value, $slug ); ?>>
				<label class="scheme-card-content" for="scheme_<?php echo esc_attr( $slug ); ?>">
					<div class="scheme-preview-bar">
						<span class="preview-swatch" style="background-color: <?php echo esc_attr( $preview['primary'] ); ?>;" title="<?php esc_attr_e( 'Color Primario', 'stories' ); ?>"></span>
						<span class="preview-swatch" style="background-color: <?php echo esc_attr( $preview['accent'] ); ?>;" title="<?php esc_attr_e( 'Color Acento', 'stories' ); ?>"></span>
						<span class="preview-swatch" style="background-color: <?php echo esc_attr( $preview['header'] ); ?>;" title="<?php esc_attr_e( 'Cabecera', 'stories' ); ?>"></span>
						<span class="preview-swatch" style="background-color: <?php echo esc_attr( $preview['footer'] ); ?>;" title="<?php esc_attr_e( 'Pie de página', 'stories' ); ?>"></span>
					</div>
					<div class="scheme-info">
						<strong class="scheme-title"><?php echo esc_html( $scheme['label'] ); ?></strong>
						<span class="scheme-desc"><?php echo esc_html( $scheme['description'] ); ?></span>
					</div>
				</label>
				<button type="button" class="button stories-edit-scheme-btn" aria-haspopup="dialog" aria-controls="<?php echo esc_attr( $dialog_id ); ?>">
					<?php esc_html_e( 'Personalizar colores', 'stories' ); ?>
				</button>
				<dialog class="stories-color-dialog" id="<?php echo esc_attr( $dialog_id ); ?>" aria-labelledby="<?php echo esc_attr( $dialog_id ); ?>-title">
					<div class="stories-color-dialog-header">
						<h2 id="<?php echo esc_attr( $dialog_id ); ?>-title">
							<?php
							printf(
								/* translators: %s: color scheme name. */
								esc_html__( 'Personalizar colores: %s', 'stories' ),
								esc_html( $scheme['label'] )
							);
							?>
						</h2>
						<button type="button" class="stories-color-dialog-close" aria-label="<?php esc_attr_e( 'Cerrar', 'stories' ); ?>">&times;</button>
					</div>
					<p class="description"><?php esc_html_e( 'Los cambios se guardan al pulsar «Guardar cambios» en esta página.', 'stories' ); ?></p>
					<div class="stories-color-edit-grid">
						<?php foreach ( $color_vars as $css_var => $value ) : ?>
							<?php
							$input_value = $value;
							if ( 4 === strlen( $input_value ) ) {
								$input_value = '#' . $input_value[1] . $input_value[1] . $input_value[2] . $input_value[2] . $input_value[3] . $input_value[3];
							}
							$default_value = isset( $color_defaults[ $css_var ] ) ? $color_defaults[ $css_var ] : $value;
							if ( 4 === strlen( $default_value ) ) {
								$default_value = '#' . $default_value[1] . $default_value[1] . $default_value[2] . $default_value[2] . $default_value[3] . $default_value[3];
							}
							$has_custom_value = isset( $scheme_customizations[ $css_var ] );
							$input_name       = 'stories_theme_options[color_scheme_customizations][' . $slug . '][' . $css_var . ']';
							$reset_name       = 'stories_theme_options[color_scheme_customization_resets][' . $slug . '][' . $css_var . ']';
							$input_id         = $dialog_id . '-' . sanitize_html_class( substr( $css_var, 2 ) );
							$label            = isset( $color_labels[ $css_var ] ) ? $color_labels[ $css_var ] : ucwords( str_replace( '-', ' ', substr( $css_var, 2 ) ) );
							?>
							<div class="stories-color-edit-item">
								<label for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_html( $label ); ?></label>
								<div class="stories-color-edit-controls">
									<input type="text" id="<?php echo esc_attr( $input_id ); ?>" value="<?php echo esc_attr( $input_value ); ?>" class="stories-color-picker" data-default-color="<?php echo esc_attr( $default_value ); ?>" data-option-name="<?php echo esc_attr( $input_name ); ?>" <?php echo $has_custom_value ? 'name="' . esc_attr( $input_name ) . '"' : ''; ?>>
									<button type="button" class="button stories-reset-color-btn" title="<?php echo esc_attr( sprintf( __( 'Restaurar %s al color original', 'stories' ), $label ) ); ?>"><?php esc_html_e( 'Restaurar', 'stories' ); ?></button>
									<input type="hidden" class="stories-color-reset-state" value="0" data-reset-name="<?php echo esc_attr( $reset_name ); ?>">
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="stories-color-dialog-footer">
						<button type="button" class="button stories-color-dialog-close"><?php esc_html_e( 'Cerrar', 'stories' ); ?></button>
					</div>
				</dialog>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Render field for WP Color Picker.
 *
 * @param array $args Field arguments.
 */
function stories_render_color_picker_field( $args ) {
	$options = get_option( 'stories_theme_options', array() );
	$id      = $args['id'];
	$default = isset( $args['default'] ) ? $args['default'] : '#000000';
	$value   = ! empty( $options[ $id ] ) ? $options[ $id ] : $default;
	?>
	<div class="stories-custom-color-row">
		<input type="text" name="stories_theme_options[<?php echo esc_attr( $id ); ?>]" value="<?php echo esc_attr( $value ); ?>" class="stories-color-picker" data-default-color="<?php echo esc_attr( $default ); ?>">
		<?php if ( ! empty( $args['description'] ) ) : ?>
			<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render field for Theme / Loop Design selection.
 */
function stories_render_loop_design_field() {
	$options       = get_option( 'stories_theme_options', array() );
	$current_value = isset( $options['loop_design'] ) ? $options['loop_design'] : 'default';
	$choices       = function_exists( 'stories_get_available_loop_designs' ) ? stories_get_available_loop_designs() : array( 'default' => __( 'Por defecto (main.css / template-parts/)', 'stories' ) );
	?>
	<select name="stories_theme_options[loop_design]" id="stories_loop_design" class="stories-select-field">
		<?php foreach ( $choices as $val => $label ) : ?>
			<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $current_value, $val ); ?>>
				<?php echo esc_html( $label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<p class="description">
		<?php esc_html_e( 'Selecciona la variante del tema. Carga automáticamente mainXX.css (o loopXX.css como fallback) y lo sincroniza con las plantillas en template-parts/loopXX/ o template-parts/mainXX/.', 'stories' ); ?>
	</p>
	<?php
}

/**
 * Render field for Loop Gap selection.
 */
function stories_render_loop_gap_field() {
	$options       = get_option( 'stories_theme_options', array() );
	$current_value = ! empty( $options['loop_gap'] ) ? $options['loop_gap'] : '1rem';
	?>
	<input type="text" name="stories_theme_options[loop_gap]" id="stories_loop_gap" value="<?php echo esc_attr( $current_value ); ?>" class="stories-select-field stories-gap-input" placeholder="1rem">
	<p class="description">
		<?php esc_html_e( 'Espacio de separación entre las tarjetas del loop (ej: 1rem, 20px).', 'stories' ); ?>
	</p>
	<?php
}

/**
 * Generic render function for macOS toggle fields.
 *
 * @param array $args Field arguments.
 */
function stories_render_toggle_field( $args ) {
	$options = get_option( 'stories_theme_options', array() );
	$id      = $args['id'];
	$default = isset( $args['default'] ) ? $args['default'] : 0;
	$enabled = isset( $options[ $id ] ) ? ! empty( $options[ $id ] ) : (bool) $default;
	?>
	<div class="stories-toggle-wrapper">
		<label class="stories-toggle" for="stories_<?php echo esc_attr( $id ); ?>">
			<input type="checkbox" name="stories_theme_options[<?php echo esc_attr( $id ); ?>]" value="1" <?php checked( true, $enabled ); ?> id="stories_<?php echo esc_attr( $id ); ?>">
			<span class="slider"></span>
		</label>
	</div>
	<?php if ( ! empty( $args['description'] ) ) : ?>
		<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Generic render function for select dropdown fields.
 *
 * @param array $args Field arguments.
 */
function stories_render_select_field( $args ) {
	$options       = get_option( 'stories_theme_options', array() );
	$id            = $args['id'];
	$default       = isset( $args['default'] ) ? $args['default'] : '';
	$current_value = isset( $options[ $id ] ) ? $options[ $id ] : $default;
	$choices       = isset( $args['options'] ) ? (array) $args['options'] : array();
	?>
	<select name="stories_theme_options[<?php echo esc_attr( $id ); ?>]" id="stories_<?php echo esc_attr( $id ); ?>" class="stories-select-field">
		<?php foreach ( $choices as $val => $label ) : ?>
			<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $current_value, $val ); ?>>
				<?php echo esc_html( $label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php if ( ! empty( $args['description'] ) ) : ?>
		<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Render the page selector for the special header menu.
 */
function stories_render_special_menu_page_field() {
	$options       = get_option( 'stories_theme_options', array() );
	$current_value = isset( $options['special_menu_page'] ) ? (string) $options['special_menu_page'] : '';
	$pages         = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'sort_order'  => 'ASC',
		)
	);
	if ( ! is_array( $pages ) ) {
		$pages = array();
	}
	?>
	<select name="stories_theme_options[special_menu_page]" id="stories_special_menu_page" class="stories-select-field">
		<option value="" <?php selected( $current_value, '' ); ?>><?php esc_html_e( 'Desactivado: usar el menú principal en todas las páginas', 'stories' ); ?></option>
		<option value="front" <?php selected( $current_value, 'front' ); ?>><?php esc_html_e( 'Página de inicio', 'stories' ); ?></option>
		<?php foreach ( $pages as $page ) : ?>
			<option value="<?php echo esc_attr( (string) $page->ID ); ?>" <?php selected( $current_value, (string) $page->ID ); ?>>
				<?php echo esc_html( get_the_title( $page ) ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<p class="description">
		<?php esc_html_e( 'Asigna el menú en Apariencia > Menús y elige aquí dónde mostrarlo. El menú principal se usará en el resto del sitio; si no asignas un menú alternativo, se conserva el principal. Si la página seleccionada está enlazada con su traducción, el menú alternativo aparecerá en ambas.', 'stories' ); ?>
	</p>
	<?php
}

/**
 * Render field for GTM ID.
 */
function stories_gtm_id_render() {
	$options = get_option( 'stories_theme_options', array() );
	$value   = isset( $options['gtm_id'] ) ? $options['gtm_id'] : '';
	?>
	<input type="text" name="stories_theme_options[gtm_id]" value="<?php echo esc_attr( $value ); ?>" class="regular-text" placeholder="GTM-XXXXXXX">
	<p class="description"><?php esc_html_e( 'Ingresa el ID de Google Tag Manager (ej. GTM-XXXXXXX).', 'stories' ); ?></p>
	<?php
}

/**
 * Render text input field.
 *
 * @param array $args Field arguments.
 */
function stories_render_text_field( $args ) {
	$options       = get_option( 'stories_theme_options', array() );
	$id            = $args['id'];
	$default       = isset( $args['default'] ) ? $args['default'] : '';
	$current_value = isset( $options[ $id ] ) ? $options[ $id ] : $default;
	$placeholder   = isset( $args['placeholder'] ) ? $args['placeholder'] : '';
	?>
	<input type="text" name="stories_theme_options[<?php echo esc_attr( $id ); ?>]" id="stories_<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $current_value ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" class="regular-text">
	<?php if ( ! empty( $args['description'] ) ) : ?>
		<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Render textarea field.
 *
 * @param array $args Field arguments.
 */
function stories_render_textarea_field( $args ) {
	$options       = get_option( 'stories_theme_options', array() );
	$id            = $args['id'];
	$default       = isset( $args['default'] ) ? $args['default'] : '';
	$current_value = isset( $options[ $id ] ) ? $options[ $id ] : $default;
	$rows          = isset( $args['rows'] ) ? intval( $args['rows'] ) : 4;
	?>
	<textarea name="stories_theme_options[<?php echo esc_attr( $id ); ?>]" id="stories_<?php echo esc_attr( $id ); ?>" rows="<?php echo esc_attr( $rows ); ?>" class="large-text"><?php echo esc_textarea( $current_value ); ?></textarea>
	<?php if ( ! empty( $args['description'] ) ) : ?>
		<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Render bilingual title field (Spanish & English side-by-side).
 */
function stories_render_bilingual_title_field() {
	$options        = get_option( 'stories_theme_options', array() );
	$title_es       = isset( $options['footer_title'] ) ? $options['footer_title'] : '';
	$title_en       = isset( $options['footer_title_en'] ) ? $options['footer_title_en'] : '';
	$site_name      = get_bloginfo( 'name' );
	$placeholder_es = __( 'Sobre ', 'stories' ) . $site_name;
	$placeholder_en = __( 'About ', 'stories' ) . $site_name;

	if ( ! function_exists( 'stories_is_multilingual_enabled' ) || ! stories_is_multilingual_enabled() ) {
		?>
		<input type="text" name="stories_theme_options[footer_title]" id="stories_footer_title" value="<?php echo esc_attr( $title_es ); ?>" placeholder="<?php echo esc_attr( $placeholder_es ); ?>" class="regular-text">
		<p class="description">
			<?php esc_html_e( 'Título que se muestra en la primera columna del footer si no hay logo asignado.', 'stories' ); ?>
		</p>
		<?php
		return;
	}
	?>
	<div class="stories-bilingual-container">
		<div class="stories-bilingual-col">
			<label class="stories-bilingual-label" for="stories_footer_title">
				<span class="stories-bilingual-flag" aria-hidden="true">🇲🇽</span>
				<span class="stories-bilingual-lang"><?php esc_html_e( 'Español (Principal)', 'stories' ); ?></span>
			</label>
			<input type="text" name="stories_theme_options[footer_title]" id="stories_footer_title" value="<?php echo esc_attr( $title_es ); ?>" placeholder="<?php echo esc_attr( $placeholder_es ); ?>" class="regular-text stories-bilingual-input">
			<p class="description">
				<?php esc_html_e( 'Título que se muestra en la primera columna del footer si no hay logo asignado.', 'stories' ); ?>
			</p>
		</div>
		<div class="stories-bilingual-col">
			<label class="stories-bilingual-label" for="stories_footer_title_en">
				<span class="stories-bilingual-flag" aria-hidden="true">🇺🇸</span>
				<span class="stories-bilingual-lang"><?php esc_html_e( 'Inglés / English', 'stories' ); ?></span>
			</label>
			<input type="text" name="stories_theme_options[footer_title_en]" id="stories_footer_title_en" value="<?php echo esc_attr( $title_en ); ?>" placeholder="<?php echo esc_attr( $placeholder_en ); ?>" class="regular-text stories-bilingual-input">
			<p class="description">
				<?php esc_html_e( 'Opcional. Si se deja vacío, se traduce automáticamente.', 'stories' ); ?>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Render bilingual bio/description field (Spanish & English side-by-side).
 */
function stories_render_bilingual_bio_field() {
	$options    = get_option( 'stories_theme_options', array() );
	$default_es = __( 'Relatos y Cartas es un espacio dedicado a la creatividad y la expresión a través de las palabras. Aquí encontrarás cuentos, microcuentos, poemas e historias que buscan inspirar, emocionar y conectar con los lectores.', 'stories' );
	$bio_es     = isset( $options['footer_bio'] ) ? $options['footer_bio'] : $default_es;
	$bio_en     = isset( $options['footer_bio_en'] ) ? $options['footer_bio_en'] : '';

	if ( ! function_exists( 'stories_is_multilingual_enabled' ) || ! stories_is_multilingual_enabled() ) {
		?>
		<textarea name="stories_theme_options[footer_bio]" id="stories_footer_bio" rows="5" class="large-text"><?php echo esc_textarea( $bio_es ); ?></textarea>
		<p class="description">
			<?php esc_html_e( 'Texto descriptivo o biografía que aparece debajo del título/logo. Acepta etiquetas HTML básicas.', 'stories' ); ?>
		</p>
		<?php
		return;
	}
	?>
	<div class="stories-bilingual-container">
		<div class="stories-bilingual-col">
			<label class="stories-bilingual-label" for="stories_footer_bio">
				<span class="stories-bilingual-flag" aria-hidden="true">🇲🇽</span>
				<span class="stories-bilingual-lang"><?php esc_html_e( 'Español (Principal)', 'stories' ); ?></span>
			</label>
			<textarea name="stories_theme_options[footer_bio]" id="stories_footer_bio" rows="5" class="large-text stories-bilingual-textarea"><?php echo esc_textarea( $bio_es ); ?></textarea>
			<p class="description">
				<?php esc_html_e( 'Texto descriptivo o biografía que aparece debajo del título/logo. Acepta etiquetas HTML básicas.', 'stories' ); ?>
			</p>
		</div>
		<div class="stories-bilingual-col">
			<label class="stories-bilingual-label" for="stories_footer_bio_en">
				<span class="stories-bilingual-flag" aria-hidden="true">🇺🇸</span>
				<span class="stories-bilingual-lang"><?php esc_html_e( 'Inglés / English', 'stories' ); ?></span>
			</label>
			<textarea name="stories_theme_options[footer_bio_en]" id="stories_footer_bio_en" rows="5" class="large-text stories-bilingual-textarea" placeholder="<?php esc_attr_e( 'Si se deja vacío, se traduce automáticamente desde el texto en español.', 'stories' ); ?>"><?php echo esc_textarea( $bio_en ); ?></textarea>
			<p class="description">
				<?php esc_html_e( 'Opcional. Si se deja vacío, se traduce automáticamente.', 'stories' ); ?>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Render media uploader field.
 *
 * @param array $args Field arguments.
 */
function stories_render_media_field( $args ) {
	$options       = get_option( 'stories_theme_options', array() );
	$id            = $args['id'];
	$current_value = isset( $options[ $id ] ) ? $options[ $id ] : '';
	?>
	<div class="stories-media-field-wrapper" id="wrapper_stories_<?php echo esc_attr( $id ); ?>">
		<input type="hidden" name="stories_theme_options[<?php echo esc_attr( $id ); ?>]" id="stories_<?php echo esc_attr( $id ); ?>" value="<?php echo esc_url( $current_value ); ?>">
		<div class="stories-media-preview" style="margin-bottom: 10px; max-width: 220px; <?php echo empty( $current_value ) ? 'display:none;' : ''; ?>">
			<img src="<?php echo esc_url( $current_value ); ?>" style="max-width: 100%; height: auto; display: block; border: 1px solid #ccd0d4; border-radius: 6px; padding: 6px; background: #fff;" alt="">
		</div>
		<button type="button" class="button stories-media-upload-btn" data-target="stories_<?php echo esc_attr( $id ); ?>">
			<?php echo empty( $current_value ) ? esc_html__( 'Seleccionar Imagen', 'stories' ) : esc_html__( 'Cambiar Imagen', 'stories' ); ?>
		</button>
		<button type="button" class="button button-link-delete stories-media-remove-btn" data-target="stories_<?php echo esc_attr( $id ); ?>" style="<?php echo empty( $current_value ) ? 'display:none;' : ''; ?>">
			<?php esc_html_e( 'Eliminar Imagen', 'stories' ); ?>
		</button>
		<?php if ( ! empty( $args['description'] ) ) : ?>
			<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render the contact information repeater.
 */
function stories_render_contact_items_field() {
	$options       = get_option( 'stories_theme_options', array() );
	if ( ! is_array( $options ) ) {
		$options = array();
	}
	$contact_items = isset( $options['contact_items'] ) && is_array( $options['contact_items'] )
		? array_values( $options['contact_items'] )
		: array();
	$contact_types = stories_get_contact_item_types();

	if ( empty( $contact_items ) ) {
		$contact_items = array(
			array(
				'type'  => 'phone',
				'label' => '',
				'value' => '',
				'url'   => '',
			),
		);
	}
	?>
	<div class="stories-contact-repeater" data-next-index="<?php echo esc_attr( count( $contact_items ) ); ?>">
		<div class="stories-contact-items" data-contact-items>
			<?php foreach ( $contact_items as $index => $contact_item ) : ?>
				<?php if ( is_array( $contact_item ) ) : ?>
					<?php stories_render_contact_item_row( (string) $index, $contact_item, $contact_types ); ?>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<template data-contact-template>
			<?php
			stories_render_contact_item_row(
				'__INDEX__',
				array(
					'type'  => 'phone',
					'label' => '',
					'value' => '',
					'url'   => '',
				),
				$contact_types
			);
			?>
		</template>
		<button type="button" class="button stories-contact-add" data-contact-add>
			<?php esc_html_e( 'Añadir dato de contacto', 'stories' ); ?>
		</button>
		<p class="description">
			<?php esc_html_e( 'Para WhatsApp incluye el código de país. El enlace de mapas o de otros tipos es opcional.', 'stories' ); ?>
		</p>
	</div>
	<?php
}

/**
 * Render one row in the contact information repeater.
 *
 * @param string $index         Input index.
 * @param array  $contact_item  Contact item data.
 * @param array  $contact_types Available contact types.
 */
function stories_render_contact_item_row( $index, $contact_item, $contact_types ) {
	$stored_type = isset( $contact_item['type'] ) && is_string( $contact_item['type'] ) ? $contact_item['type'] : '';
	$type        = isset( $contact_types[ $stored_type ] ) ? $stored_type : 'phone';
	$label = isset( $contact_item['label'] ) && is_string( $contact_item['label'] ) ? $contact_item['label'] : '';
	$value = isset( $contact_item['value'] ) && is_string( $contact_item['value'] ) ? $contact_item['value'] : '';
	$url   = isset( $contact_item['url'] ) && is_string( $contact_item['url'] ) ? $contact_item['url'] : '';
	$base  = 'stories-contact-' . $index;
	?>
	<div class="stories-contact-row" data-contact-row>
		<div class="stories-contact-control">
			<label for="<?php echo esc_attr( $base ); ?>-type"><?php esc_html_e( 'Tipo', 'stories' ); ?></label>
			<select id="<?php echo esc_attr( $base ); ?>-type" name="stories_theme_options[contact_items][<?php echo esc_attr( $index ); ?>][type]">
				<?php foreach ( $contact_types as $type_key => $type_label ) : ?>
					<option value="<?php echo esc_attr( $type_key ); ?>" <?php selected( $type, $type_key ); ?>><?php echo esc_html( $type_label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="stories-contact-control">
			<label for="<?php echo esc_attr( $base ); ?>-label"><?php esc_html_e( 'Etiqueta (opcional)', 'stories' ); ?></label>
			<input id="<?php echo esc_attr( $base ); ?>-label" type="text" name="stories_theme_options[contact_items][<?php echo esc_attr( $index ); ?>][label]" value="<?php echo esc_attr( $label ); ?>" placeholder="<?php esc_attr_e( 'Ej. Teléfono de oficina', 'stories' ); ?>">
		</div>
		<div class="stories-contact-control">
			<label for="<?php echo esc_attr( $base ); ?>-value"><?php esc_html_e( 'Dato', 'stories' ); ?></label>
			<textarea id="<?php echo esc_attr( $base ); ?>-value" name="stories_theme_options[contact_items][<?php echo esc_attr( $index ); ?>][value]" rows="2"><?php echo esc_textarea( $value ); ?></textarea>
		</div>
		<div class="stories-contact-control">
			<label for="<?php echo esc_attr( $base ); ?>-url"><?php esc_html_e( 'Enlace opcional', 'stories' ); ?></label>
			<input id="<?php echo esc_attr( $base ); ?>-url" type="url" name="stories_theme_options[contact_items][<?php echo esc_attr( $index ); ?>][url]" value="<?php echo esc_attr( $url ); ?>" placeholder="https://">
		</div>
		<button type="button" class="button button-link-delete stories-contact-remove" data-contact-remove aria-label="<?php esc_attr_e( 'Eliminar dato de contacto', 'stories' ); ?>">
			<?php esc_html_e( 'Eliminar', 'stories' ); ?>
		</button>
	</div>
	<?php
}

/**
 * Render field for font family selection with live typography preview specimen.
 *
 * @param array $args Field arguments.
 */
function stories_render_font_select_field( $args ) {
	$options       = get_option( 'stories_theme_options', array() );
	$id            = $args['id'];
	$default       = isset( $args['default'] ) ? $args['default'] : 'manrope';
	$type          = isset( $args['type'] ) ? $args['type'] : 'body';
	$current_value = isset( $options[ $id ] ) ? $options[ $id ] : $default;
	$fonts         = function_exists( 'stories_get_registered_fonts' ) ? stories_get_registered_fonts() : array();
	$preview_id    = 'preview_' . esc_attr( $id );

	$current_font_family = function_exists( 'stories_get_font_family_css' ) ? stories_get_font_family_css( $current_value ) : 'inherit';
	$current_font_name   = isset( $fonts[ $current_value ]['name'] ) ? $fonts[ $current_value ]['name'] : ucfirst( $current_value );
	?>
	<div class="stories-font-field-wrapper">
		<select name="stories_theme_options[<?php echo esc_attr( $id ); ?>]" id="stories_<?php echo esc_attr( $id ); ?>" class="stories-select-field stories-font-select" data-preview="<?php echo esc_attr( $preview_id ); ?>" data-type="<?php echo esc_attr( $type ); ?>">
			<?php foreach ( $fonts as $slug => $data ) : 
				$font_name   = is_array( $data ) && isset( $data['name'] ) ? $data['name'] : (string) $data;
				$font_family = function_exists( 'stories_get_font_family_css' ) ? stories_get_font_family_css( $slug ) : $slug;
				?>
				<option value="<?php echo esc_attr( $slug ); ?>" data-font-family="<?php echo esc_attr( $font_family ); ?>" <?php selected( $current_value, $slug ); ?>>
					<?php echo esc_html( $font_name ); ?>
				</option>
			<?php endforeach; ?>
		</select>

		<div class="stories-font-specimen-card stories-font-specimen-<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $preview_id ); ?>" style="font-family: <?php echo esc_attr( $current_font_family ); ?>;">
			<div class="specimen-header">
				<span class="specimen-badge"><?php echo esc_html( 'heading' === $type ? __( 'Muestra de Título', 'stories' ) : ( 'mono' === $type ? __( 'Muestra de Código', 'stories' ) : __( 'Muestra de Texto', 'stories' ) ) ); ?></span>
				<span class="specimen-name"><?php echo esc_html( $current_font_name ); ?></span>
			</div>
			<?php if ( 'heading' === $type ) : ?>
				<div class="specimen-content-heading">
					<?php esc_html_e( 'El veloz murciélago hindú comía feliz cardillo y kiwi (1234567890)', 'stories' ); ?>
				</div>
			<?php elseif ( 'mono' === $type ) : ?>
				<div class="specimen-content-mono">
					<code>&lt;!-- Code &amp; Monospace Font Sample --&gt; const stories = new Theme({ typography: "<?php echo esc_html( $current_font_name ); ?>" });</code>
				</div>
			<?php else : ?>
				<div class="specimen-content-body">
					<?php esc_html_e( 'Relatos y Cartas es un espacio creativo y editorial donde las historias cobran vida a través de las palabras. La tipografía seleccionada da voz y personalidad a cada artículo, reflexión y relato que compartimos con el mundo.', 'stories' ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $args['description'] ) ) : ?>
			<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render description for typography section in theme options.
 */
function stories_render_typography_section_description() {
	?>
	<p class="description" style="max-width: 800px; font-size: 13.5px; line-height: 1.5; color: #475569;">
		<?php esc_html_e( 'Personaliza las fuentes tipográficas del sitio. Las opciones disponibles se cargan automáticamente desde la carpeta assets/fonts/ y la configuración del tema. Al seleccionar una fuente verás una muestra interactiva en tiempo real.', 'stories' ); ?>
	</p>
	<?php
}

/**
 * Render HTML for the Theme Options page using native WordPress layout.
 */
function stories_render_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'stories_options_group' );
			do_settings_sections( 'stories_options' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
