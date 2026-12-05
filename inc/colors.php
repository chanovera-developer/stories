<?php
/**
 * Stories Color Schemes and Palettes Engine
 *
 * Manages predefined color schemes and custom palette overrides for the Stories theme.
 *
 * @package Stories
 * @subpackage Inc
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get all available color schemes definitions.
 *
 * @return array Associative array of color schemes.
 */
function stories_get_color_schemes() {
	$schemes = array(
		'evergreen' => array(
			'label'       => __( 'Evergreen / Esmeralda (Por defecto)', 'stories' ),
			'description' => __( 'Tonos botánicos frescos, verdes naturales y contrastes oscuros profundos.', 'stories' ),
			'preview'     => array(
				'primary' => '#8bc34a',
				'accent'  => '#47b23c',
				'header'  => '#eaeeea',
				'footer'  => '#092327',
			),
			'vars'        => array(
				'--color-primary'              => '#8bc34a',
				'--color-primary-hover'        => '#7cb342',
				'--color-primary-light'        => '#eff1e1',
				'--color-primary-accent'       => '#47b23c',
				'--color-primary-accent-light' => '#9bae3a',
				'--button-primary-background'  => '#89c39d',
				'--color-secondary'            => '#dae3da',
				'--color-tertiary'             => '#a8b9a8',
				'--color-quaternary'           => '#b2c2b2',
				'--bg-body'                    => '#f5f7f5',
				'--header-background'          => '#eaeeea',
				'--footer-background'          => '#092327',
				'--accent-background-1'        => '#539067',
				'--accent-background-2'        => '#89c39d',
				'--bright-line'				   => '#ffffff',
				'--button-primary-background'  => '#8bc34a',
				'--shadow-color'			   => '#092327',
			),
		),
		'nordic'    => array(
			'label'       => __( 'Azure Ocean / Azul Zafiro & Océano', 'stories' ),
			'description' => __( 'Gama oceánica con azul eléctrico vibrante, azul zafiro y azul marino elegante.', 'stories' ),
			'preview'     => array(
				'primary' => '#0079ff',
				'accent'  => '#0050b3',
				'header'  => '#eaf2fb',
				'footer'  => '#06152d',
			),
			'vars'        => array(
				'--color-primary'              => '#0079ff',
				'--color-primary-hover'        => '#0062cc',
				'--color-primary-light'        => '#e6f1ff',
				'--color-primary-accent'       => '#0050b3',
				'--color-primary-accent-light' => '#3395ff',
				'--button-primary-background'  => '#0079ff',
				'--color-secondary'            => '#cfe3ff',
				'--color-tertiary'             => '#80baff',
				'--color-quaternary'           => '#b3d4ff',
				'--bg-body'                    => '#f4f8fc',
				'--header-background'          => '#eaf2fb',
				'--footer-background'          => '#06152d',
				'--accent-background-1'        => '#0c3875',
				'--accent-background-2'        => '#1a87ff',
				'--bright-line'                => '#ffffff',
				'--button-primary-background'  => '#0079ff',
				'--shadow-color'               => '#06152d',
			),
		),
		'sunset'    => array(
			'label'       => __( 'Sunset Amber (Zuky) / Ámbar & Granate', 'stories' ),
			'description' => __( 'Paleta cálida y luminosa de Zuky con tonos ámbar, arena, contraste avellana y pie granate profundo.', 'stories' ),
			'preview'     => array(
				'primary' => '#feda7c',
				'accent'  => '#F90093',
				'header'  => '#fffbf0',
				'footer'  => '#3F0D12',
			),
			'vars'        => array(
				'--color-primary'              => '#feda7c',
				'--color-primary-hover'        => '#cbae63',
				'--color-primary-light'        => '#fef4db',
				'--color-primary-accent'       => '#AF3E4D',
				'--color-primary-accent-light' => '#F90093',
				'--button-primary-background'  => '#AF3E4D',
				'--color-secondary'            => '#fdecbd',
				'--color-tertiary'             => '#fef4db',
				'--color-quaternary'           => '#ebdfbe',
				'--color-text-heading'         => '#655731',
				'--color-text-body'            => '#655731',
				'--color-text-muted'           => '#9e8c5e',
				'--bg-body'                    => '#fffbf0',
				'--bg-card'                    => '#ffffff',
				'--border-light'               => '#ebdfbe',
				'--header-background'          => '#fef4db',
				'--footer-background'          => '#3f0d12',
				'--accent-background-1'        => '#AF3E4D',
				'--accent-background-2'        => '#F90093',
				'--bright-line'                => '#ffffff',
				'--button-primary-background'  => '#AF3E4D',
				'--shadow-color'               => '#655731',
			),
		),
		'midnight'  => array(
			'label'       => __( 'Velvet Midnight / Púrpura Nocturno', 'stories' ),
			'description' => __( 'Misterio y sofisticación con violetas eléctricos y carbón nocturno.', 'stories' ),
			'preview'     => array(
				'primary' => '#8b5cf6',
				'accent'  => '#7c3aed',
				'header'  => '#faf5ff',
				'footer'  => '#18181b',
			),
			'vars'        => array(
				'--color-primary'              => '#8b5cf6',
				'--color-primary-hover'        => '#7c3aed',
				'--color-primary-light'        => '#ede9fe',
				'--color-primary-accent'       => '#6d28d9',
				'--color-primary-accent-light' => '#a78bfa',
				'--button-primary-background'  => '#6d28d9',
				'--color-secondary'            => '#ddd6fe',
				'--color-tertiary'             => '#c4b5fd',
				'--color-quaternary'           => '#f3e8ff',
				'--bg-body'                    => '#f8f5fc',
				'--header-background'          => '#f6edfe',
				'--footer-background'          => '#18181b',
				'--accent-background-1'        => '#4c1d95',
				'--accent-background-2'        => '#7c3aed',
				'--bright-line'                => '#ffffff',
				'--button-primary-background'  => '#8b5cf6',
				'--shadow-color'               => '#18181b',
			),
		),
		'rose'      => array(
			'label'       => __( 'Rose & Ruby / Rosa & Carmesí', 'stories' ),
			'description' => __( 'Estética audaz con tonos rubí, frambuesa y contrastes elegantes.', 'stories' ),
			'preview'     => array(
				'primary' => '#f43f5e',
				'accent'  => '#e11d48',
				'header'  => '#fff1f2',
				'footer'  => '#1f1315',
			),
			'vars'        => array(
				'--color-primary'              => '#f43f5e',
				'--color-primary-hover'        => '#e11d48',
				'--color-primary-light'        => '#ffe4e6',
				'--color-primary-accent'       => '#be123c',
				'--color-primary-accent-light' => '#fb7185',
				'--button-primary-background'  => '#be123c',
				'--color-secondary'            => '#fecdd3',
				'--color-tertiary'             => '#fda4af',
				'--color-quaternary'           => '#fff1f2',
				'--bg-body'                    => '#faf5f6',
				'--header-background'          => '#fff1f2',
				'--footer-background'          => '#1f1315',
				'--accent-background-1'        => '#881337',
				'--accent-background-2'        => '#e11d48',
				'--bright-line'                => '#ffffff',
				'--button-primary-background'  => '#f43f5e',
				'--shadow-color'               => '#1f1315',
			),
		),
		'charcoal'  => array(
			'label'       => __( 'Charcoal & Slate / Monocromo Minimalista', 'stories' ),
			'description' => __( 'Diseño editorial sobrio y de alto contraste en escala de grises y pizarra.', 'stories' ),
			'preview'     => array(
				'primary' => '#334155',
				'accent'  => '#0f172a',
				'header'  => '#f8fafc',
				'footer'  => '#020617',
			),
			'vars'        => array(
				'--color-primary'              => '#334155',
				'--color-primary-hover'        => '#1e293b',
				'--color-primary-light'        => '#f1f5f9',
				'--color-primary-accent'       => '#0f172a',
				'--color-primary-accent-light' => '#64748b',
				'--button-primary-background'  => '#0f172a',
				'--color-secondary'            => '#e2e8f0',
				'--color-tertiary'             => '#cbd5e1',
				'--color-quaternary'           => '#f8fafc',
				'--bg-body'                    => '#f1f5f9',
				'--header-background'          => '#e6f2ff',
				'--footer-background'          => '#020617',
				'--accent-background-1'        => '#1e293b',
				'--accent-background-2'        => '#475569',
				'--bright-line'                => '#ffffff',
				'--button-primary-background'  => '#334155',
				'--shadow-color'			   => '#020617',
			),
		),
		'dark'      => array(
			'label'       => __( 'Midnight Navy / Modo Oscuro Azul', 'stories' ),
			'description' => __( 'Elegante modo oscuro en tonos azul medianoche y cobalto con acentos celestes luminosos.', 'stories' ),
			'preview'     => array(
				'primary' => '#38bdf8',
				'accent'  => '#0ea5e9',
				'header'  => '#0b1329',
				'footer'  => '#030712',
			),
			'vars'        => array(
				'--color-primary'              => '#38bdf8',
				'--color-primary-hover'        => '#0ea5e9',
				'--color-primary-light'        => '#0f2744',
				'--color-primary-accent'       => '#0284c7',
				'--color-primary-accent-light' => '#7dd3fc',
				'--button-primary-background'  => '#0284c7',
				'--color-secondary'            => '#172554',
				'--color-tertiary'             => '#1e3a8a',
				'--color-quaternary'           => '#1e293b',
				'--color-text-heading'         => '#f0f9ff',
				'--color-text-body'            => '#cbd5e1',
				'--color-text-muted'           => '#94a3b8',
				'--bg-body'                    => '#000d16',
				'--bg-card'                    => '#001524',
				'--bg-dark'                    => '#030712',
				'--bg-quote-front'             => '#0f172a',
				'--border-light'               => '#000000',
				'--header-background'          => '#001524',
				'--footer-background'          => '#02040a',
				'--accent-background-1'        => '#1e3a8a',
				'--accent-background-2'        => '#0284c7',
				'--bright-line'                => '#ffffff11',
				'--button-primary-background'  => '#0ea5e9',
				'--shadow-color'               => '#02040a',
			),
		),
		'custom'    => array(
			'label'       => __( 'Personalizado (Colores a Medida)', 'stories' ),
			'description' => __( 'Configura manualmente tu propia combinación de colores con selectores.', 'stories' ),
			'preview'     => array(
				'primary' => '#8bc34a',
				'accent'  => '#47b23c',
				'header'  => '#eaeeea',
				'footer'  => '#092327',
			),
			'vars'        => array(),
		),
	);

	/**
	 * Filters the available color schemes in the Stories theme.
	 *
	 * Allows child themes and plugins to register, modify, or remove color schemes.
	 *
	 * @param array $schemes Associative array of color scheme definitions.
	 */
	return apply_filters( 'stories_color_schemes', $schemes );
}

/**
 * Get active color scheme slug.
 *
 * @return string
 */
function stories_get_active_color_scheme() {
	$options = get_option( 'stories_theme_options', array() );
	if ( ! is_array( $options ) ) {
		$options = array();
	}
	if ( ! empty( $options['color_scheme'] ) ) {
		$scheme = sanitize_key( $options['color_scheme'] );
	} else {
		$scheme = apply_filters( 'stories_default_color_scheme', 'evergreen' );
	}
	return apply_filters( 'stories_active_color_scheme', $scheme );
}

/**
 * Get default base color variables (neutrals, texts, surfaces, and format badges).
 *
 * Provides fallback values for all color tokens so that main.css does not need
 * to declare hardcoded colors in :root.
 *
 * @return array Associative array of CSS variable name => value.
 */
function stories_get_default_color_vars() {
	return array(
		// Brand & Palette Defaults (Evergreen baseline)
		'--color-primary'              => '#8bc34a',
		'--color-primary-hover'        => '#7cb342',
		'--color-primary-light'        => '#eff1e1',
		'--color-primary-accent'       => '#47b23c',
		'--color-primary-accent-light' => '#9bae3a',
		'--button-primary-background'  => '#89c39d',
		'--color-secondary'            => '#dae3da',
		'--color-tertiary'             => '#a8b9a8',
		'--color-quaternary'           => '#b2c2b2',
		'--bg-body'                    => '#f5f7f5',
		'--header-background'          => '#eaeeea',
		'--footer-background'          => '#092327',
		'--accent-background-1'        => '#539067',
		'--accent-background-2'        => '#89c39d',
		'--bright-line'                => '#ffffff',
		'--shadow-color'               => '#404554',

		// Neutrals & Text
		'--color-text-heading'         => '#404554',
		'--color-text-body'            => '#2d3748',
		'--color-text-muted'           => '#718096',
		'--color-text-light'           => '#f8fafc',
		'--color-text-white'           => '#ffffff',
		'--color-text-subtle'          => '#cbd5e1',
		'--color-text-footer'          => '#a0aec0',
		'--color-white'                => '#ffffff',
		'--color-black'                => '#000000',

		// Backgrounds, Surfaces & Borders
		'--bg-card'                    => '#ffffff',
		'--bg-dark'                    => '#1a202c',
		'--bg-overlay'                 => 'color-mix(in srgb, var(--footer-background, #092327), transparent 2%)',
		'--bg-bar-glass'               => 'rgba(255, 255, 255, 0.65)',
		'--bg-controls-glass'          => 'rgba(255, 255, 255, 0.75)',
		'--bg-quote-front'             => '#f7fafc',
		'--border-light'               => '#e1e8ed',

		// Format Badges & Accents
		'--format-video-bg'            => '#feebc8',
		'--format-video-color'         => '#c05621',
		'--format-video-border'        => '#fbd38d',
		'--format-gallery-bg'          => '#ebf8ff',
		'--format-gallery-color'       => '#2c5282',
		'--format-gallery-border'      => '#90cdf4',
		'--format-quote-bg'            => '#faf5ff',
		'--format-quote-color'         => '#6b46c1',
		'--format-quote-border'        => '#e9d8fd',
		'--format-quote-accent'        => '#805ad5',
		'--format-audio-bg'            => '#e6fffa',
		'--format-audio-color'         => '#234e52',
		'--format-audio-border'        => '#b2f5ea',
	);
}

/**
 * Mix a hexadecimal color with white.
 *
 * @param string $color      Color to mix.
 * @param int    $percentage Percentage of the input color to use.
 * @return string|null Mixed hexadecimal color or null for invalid input.
 */
function stories_mix_color_with_white( $color, $percentage ) {
	$color = sanitize_hex_color( $color );
	if ( ! $color ) {
		return null;
	}

	if ( 4 === strlen( $color ) ) {
		$color = '#' . $color[1] . $color[1] . $color[2] . $color[2] . $color[3] . $color[3];
	}

	$percentage = max( 0, min( 100, (int) $percentage ) ) / 100;
	$channels   = array(
		hexdec( substr( $color, 1, 2 ) ),
		hexdec( substr( $color, 3, 2 ) ),
		hexdec( substr( $color, 5, 2 ) ),
	);

	foreach ( $channels as &$channel ) {
		$channel = (int) round( ( $channel * $percentage ) + ( 255 * ( 1 - $percentage ) ) );
	}
	unset( $channel );

	return sprintf( '#%02x%02x%02x', $channels[0], $channels[1], $channels[2] );
}

/**
 * Get editable hexadecimal color variables for a color scheme.
 *
 * @param string $scheme_key           Color scheme slug.
 * @param bool   $include_customizations Whether to include saved color overrides.
 * @return array Associative array of CSS variable => hexadecimal color.
 */
function stories_get_editable_color_scheme_vars( $scheme_key, $include_customizations = true ) {
	$css_vars = stories_get_default_color_vars();
	$schemes  = stories_get_color_schemes();
	$options  = get_option( 'stories_theme_options', array() );
	if ( ! is_array( $options ) ) {
		$options = array();
	}

	if ( isset( $schemes[ $scheme_key ]['vars'] ) && is_array( $schemes[ $scheme_key ]['vars'] ) ) {
		$css_vars = array_merge( $css_vars, $schemes[ $scheme_key ]['vars'] );
	}

	if ( 'custom' === $scheme_key ) {
		$custom_color_map = array(
			'custom_color_primary' => '--color-primary',
			'custom_color_accent'  => '--color-primary-accent',
			'custom_bg_body'       => '--bg-body',
			'custom_header_bg'     => '--header-background',
			'custom_footer_bg'     => '--footer-background',
		);

		foreach ( $custom_color_map as $option_key => $css_var ) {
			if ( ! empty( $options[ $option_key ] ) && is_string( $options[ $option_key ] ) ) {
				$color = sanitize_hex_color( $options[ $option_key ] );
				if ( $color ) {
					$css_vars[ $css_var ] = $color;
					if ( 'custom_color_primary' === $option_key ) {
						$css_vars['--color-primary-hover']        = $color;
						$css_vars['--color-primary-accent-light'] = $color;
						$css_vars['--color-primary-light']        = stories_mix_color_with_white( $color, 15 );
					} elseif ( 'custom_color_accent' === $option_key ) {
						$css_vars['--accent-background-1'] = $color;
						$css_vars['--accent-background-2'] = stories_mix_color_with_white( $color, 60 );
					}
				}
			}
		}
	}

	$editable_vars = array();
	foreach ( $css_vars as $css_var => $value ) {
		if ( is_string( $value ) && sanitize_hex_color( $value ) ) {
			$editable_vars[ $css_var ] = sanitize_hex_color( $value );
		}
	}

	if ( $include_customizations ) {
		$customizations = isset( $options['color_scheme_customizations'] ) && is_array( $options['color_scheme_customizations'] )
			? $options['color_scheme_customizations']
			: array();
		$scheme_customizations = isset( $customizations[ $scheme_key ] ) && is_array( $customizations[ $scheme_key ] )
			? $customizations[ $scheme_key ]
			: array();
		if ( ! empty( $scheme_customizations ) ) {
			foreach ( $scheme_customizations as $css_var => $value ) {
				if ( isset( $editable_vars[ $css_var ] ) && is_string( $value ) ) {
					$color = sanitize_hex_color( $value );
					if ( $color ) {
						$editable_vars[ $css_var ] = $color;
					}
				}
			}
		}
	}

	return $editable_vars;
}

/**
 * Retrieve the resolved associative array of CSS variables for the active color scheme.
 *
 * @return array Associative array of CSS variable => value.
 */
function stories_get_active_color_scheme_vars() {
	$scheme_key = stories_get_active_color_scheme();
	$schemes    = stories_get_color_schemes();
	$options    = get_option( 'stories_theme_options', array() );
	if ( ! is_array( $options ) ) {
		$options = array();
	}

	// Start with complete base defaults (neutrals, texts, surfaces, badges).
	$css_vars = stories_get_default_color_vars();

	if ( 'custom' === $scheme_key ) {
		if ( ! empty( $options['custom_color_primary'] ) && is_string( $options['custom_color_primary'] ) ) {
			$primary                                  = sanitize_hex_color( $options['custom_color_primary'] );
			if ( $primary ) {
				$css_vars['--color-primary']              = $primary;
				$css_vars['--color-primary-hover']        = $primary;
				$css_vars['--color-primary-light']        = 'color-mix(in srgb, ' . $primary . ' 15%, #ffffff)';
				$css_vars['--color-primary-accent-light'] = $primary;
			}
		}
		if ( ! empty( $options['custom_color_accent'] ) && is_string( $options['custom_color_accent'] ) ) {
			$accent                             = sanitize_hex_color( $options['custom_color_accent'] );
			if ( $accent ) {
				$css_vars['--color-primary-accent'] = $accent;
				$css_vars['--accent-background-1']  = $accent;
				$css_vars['--accent-background-2']  = 'color-mix(in srgb, ' . $accent . ' 60%, #ffffff)';
			}
		}
		if ( ! empty( $options['custom_bg_body'] ) && is_string( $options['custom_bg_body'] ) ) {
			$color = sanitize_hex_color( $options['custom_bg_body'] );
			if ( $color ) {
				$css_vars['--bg-body'] = $color;
			}
		}
		if ( ! empty( $options['custom_header_bg'] ) && is_string( $options['custom_header_bg'] ) ) {
			$color = sanitize_hex_color( $options['custom_header_bg'] );
			if ( $color ) {
				$css_vars['--header-background'] = $color;
			}
		}
		if ( ! empty( $options['custom_footer_bg'] ) && is_string( $options['custom_footer_bg'] ) ) {
			$color = sanitize_hex_color( $options['custom_footer_bg'] );
			if ( $color ) {
				$css_vars['--footer-background'] = $color;
			}
		}
	} elseif ( isset( $schemes[ $scheme_key ] ) && ! empty( $schemes[ $scheme_key ]['vars'] ) ) {
		// Merge scheme specific vars over the base defaults.
		$css_vars = array_merge( $css_vars, $schemes[ $scheme_key ]['vars'] );
	}

	$customizations = isset( $options['color_scheme_customizations'] ) && is_array( $options['color_scheme_customizations'] )
		? $options['color_scheme_customizations']
		: array();
	$scheme_customizations = isset( $customizations[ $scheme_key ] ) && is_array( $customizations[ $scheme_key ] )
		? $customizations[ $scheme_key ]
		: array();
	if ( ! empty( $scheme_customizations ) ) {
		$editable_vars = stories_get_editable_color_scheme_vars( $scheme_key );
		foreach ( $scheme_customizations as $css_var => $value ) {
			if ( isset( $editable_vars[ $css_var ] ) && is_string( $value ) ) {
				$color = sanitize_hex_color( $value );
				if ( $color ) {
					$css_vars[ $css_var ] = $color;
				}
			}
		}
	}

	// Loop gap.
	if ( ! empty( $options['loop_gap'] ) ) {
		$css_vars['--loop-gap'] = sanitize_text_field( $options['loop_gap'] );
	}

	return $css_vars;
}

/**
 * Generate CSS variables for the active color scheme.
 *
 * @return string CSS string.
 */
function stories_get_color_scheme_css() {
	$css_vars = stories_get_active_color_scheme_vars();

	if ( empty( $css_vars ) ) {
		return '';
	}

	$css = ":root {\n";
	foreach ( $css_vars as $var => $value ) {
		$css .= "\t{$var}: {$value};\n";
	}
	$css .= "}\n";

	return $css;
}

/**
 * Generate the dynamic editor color palette based on the active color scheme.
 *
 * @return array Array of palette items suitable for theme.json settings.color.palette.
 */
function stories_get_active_editor_palette() {
	$vars       = stories_get_active_color_scheme_vars();
	$scheme_key = stories_get_active_color_scheme();
	$schemes    = stories_get_color_schemes();

	$scheme_label = isset( $schemes[ $scheme_key ]['label'] ) ? $schemes[ $scheme_key ]['label'] : __( 'Tema', 'stories' );
	$short_label  = trim( explode( '/', $scheme_label )[0] );

	$active_items = array(
		array(
			'slug'  => 'primary',
			'name'  => sprintf( __( 'Primario (%s)', 'stories' ), $short_label ),
			'color' => $vars['--color-primary'],
		),
		array(
			'slug'  => 'accent',
			'name'  => sprintf( __( 'Acento (%s)', 'stories' ), $short_label ),
			'color' => $vars['--color-primary-accent'],
		),
		array(
			'slug'  => 'primary-light',
			'name'  => sprintf( __( 'Primario claro (%s)', 'stories' ), $short_label ),
			'color' => $vars['--color-primary-light'],
		),
		array(
			'slug'  => 'secondary',
			'name'  => sprintf( __( 'Secundario (%s)', 'stories' ), $short_label ),
			'color' => $vars['--color-secondary'],
		),
		array(
			'slug'  => 'tertiary',
			'name'  => sprintf( __( 'Terciario (%s)', 'stories' ), $short_label ),
			'color' => $vars['--color-tertiary'],
		),
		array(
			'slug'  => 'quaternary',
			'name'  => sprintf( __( 'Cuaternario (%s)', 'stories' ), $short_label ),
			'color' => $vars['--color-quaternary'],
		),
		array(
			'slug'  => 'accent-1',
			'name'  => sprintf( __( 'Acento 1 (%s)', 'stories' ), $short_label ),
			'color' => $vars['--accent-background-1'],
		),
		array(
			'slug'  => 'accent-2',
			'name'  => sprintf( __( 'Acento 2 (%s)', 'stories' ), $short_label ),
			'color' => $vars['--accent-background-2'],
		),
		array(
			'slug'  => 'bg-body',
			'name'  => sprintf( __( 'Fondo del cuerpo (%s)', 'stories' ), $short_label ),
			'color' => $vars['--bg-body'],
		),
		array(
			'slug'  => 'header-bg',
			'name'  => sprintf( __( 'Fondo cabecera (%s)', 'stories' ), $short_label ),
			'color' => $vars['--header-background'],
		),
		array(
			'slug'  => 'footer-bg',
			'name'  => sprintf( __( 'Fondo pie (%s)', 'stories' ), $short_label ),
			'color' => $vars['--footer-background'],
		),
		array(
			'slug'  => 'base',
			'name'  => __( 'Base', 'stories' ),
			'color' => $vars['--bg-body'],
		),
		array(
			'slug'  => 'contrast',
			'name'  => __( 'Contraste', 'stories' ),
			'color' => $vars['--color-text-heading'],
		),
		array(
			'slug'  => 'text-heading',
			'name'  => __( 'Texto encabezados', 'stories' ),
			'color' => $vars['--color-text-heading'],
		),
		array(
			'slug'  => 'text-body',
			'name'  => __( 'Texto cuerpo', 'stories' ),
			'color' => $vars['--color-text-body'],
		),
		array(
			'slug'  => 'text-muted',
			'name'  => __( 'Texto atenuado', 'stories' ),
			'color' => $vars['--color-text-muted'],
		),
		array(
			'slug'  => 'white',
			'name'  => __( 'Blanco', 'stories' ),
			'color' => $vars['--color-white'],
		),
		array(
			'slug'  => 'black',
			'name'  => __( 'Negro', 'stories' ),
			'color' => $vars['--color-black'],
		),
	);

	// Read existing static utility colors from theme.json (e.g. line, alpha colors) and append if not already in palette.
	static $existing_palette = null;
	if ( null === $existing_palette ) {
		$existing_palette = array();
		$theme_json_path  = STORIES_DIR . '/theme.json';
		if ( file_exists( $theme_json_path ) ) {
			$raw  = file_get_contents( $theme_json_path );
			$data = json_decode( $raw, true );
			if ( ! empty( $data['settings']['color']['palette'] ) && is_array( $data['settings']['color']['palette'] ) ) {
				$existing_palette = $data['settings']['color']['palette'];
			}
		}
	}

	$used_slugs = array_flip( array_column( $active_items, 'slug' ) );
	foreach ( $existing_palette as $item ) {
		if ( isset( $item['slug'] ) && ! isset( $used_slugs[ $item['slug'] ] ) ) {
			$active_items[] = $item;
			$used_slugs[ $item['slug'] ] = true;
		}
	}

	return apply_filters( 'stories_editor_color_palette', $active_items, $scheme_key, $vars );
}

/**
 * Inject the active color scheme palette into theme.json for the block editor.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme JSON data instance.
 * @return WP_Theme_JSON_Data
 */
function stories_override_theme_json_colors( $theme_json ) {
	static $is_running = false;

	if ( $is_running ) {
		return $theme_json;
	}

	$is_running = true;

	$palette  = stories_get_active_editor_palette();
	$new_data = array(
		'version'  => 3,
		'settings' => array(
			'color' => array(
				'palette' => $palette,
			),
		),
	);

	$result     = $theme_json->update_with( $new_data );
	$is_running = false;

	return $result;
}
add_filter( 'wp_theme_json_data_theme', 'stories_override_theme_json_colors', 25 );

/**
 * Enqueue dynamic color scheme CSS inline with stories-main on frontend.
 */
function stories_enqueue_color_scheme_css() {
	$css = stories_get_color_scheme_css();
	if ( ! empty( $css ) ) {
		wp_add_inline_style( 'stories-main', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'stories_enqueue_color_scheme_css', 20 );

/**
 * Return block editor table styling matching the frontend theme design.
 *
 * @return string CSS rules for the block editor.
 */
function stories_get_table_editor_styles() {
	return '
/* Gutenberg Editor Table Reset & Styling */
.editor-styles-wrapper .wp-block-table {
	width: 100%;
	margin-block: 2rem;
	overflow-x: auto;
}
.editor-styles-wrapper .wp-block-table table {
	width: 100%;
	border-collapse: separate !important;
	border-spacing: 0 !important;
	text-align: start;
	font-size: 0.95rem;
	line-height: 1.6;
	color: var(--color-text-body, #2d3748);
	background-color: var(--bg-card, #ffffff) !important;
	border: 1px solid color-mix(in srgb, var(--border-light, #e1e8ed) 60%, transparent) !important;
	border-radius: var(--card-border-radius, 1rem) !important;
	box-shadow: var(--shadow-card);
	overflow: hidden;
}
.is-chromium .editor-styles-wrapper .wp-block-table table {
	corner-shape: squircle;
}
/* Eliminamos bordes solidos/verticales de WP Core */
.editor-styles-wrapper .wp-block-table th,
.editor-styles-wrapper .wp-block-table td {
	border: none !important;
	border-top: none !important;
	border-left: none !important;
	border-right: none !important;
	border-bottom: 1px solid color-mix(in srgb, var(--border-light, #e1e8ed) 50%, transparent) !important;
	padding: 1rem 1.25rem !important;
	text-align: inherit;
	vertical-align: middle;
}
.editor-styles-wrapper .wp-block-table thead th,
.editor-styles-wrapper .wp-block-table th {
	background-color: color-mix(in srgb, var(--color-primary, #0079ff) 12%, var(--bg-card, #ffffff)) !important;
	color: var(--color-text-heading, #404554) !important;
	font-family: var(--font-headings, inherit);
	font-size: 0.85rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.05em;
	border-bottom: 2px solid color-mix(in srgb, var(--color-primary, #0079ff) 25%, var(--border-light, #e1e8ed)) !important;
}
/* Fondos alternados por defecto */
.editor-styles-wrapper .wp-block-table tbody tr:nth-child(odd) {
	background-color: color-mix(in srgb, var(--color-primary, #0079ff) 4%, var(--bg-card, #ffffff)) !important;
}
.editor-styles-wrapper .wp-block-table tbody tr:nth-child(even) {
	background-color: var(--bg-card, #ffffff) !important;
}
.editor-styles-wrapper .wp-block-table tbody tr:hover {
	background-color: color-mix(in srgb, var(--color-primary, #0079ff) 11%, var(--bg-card, #ffffff)) !important;
}
.editor-styles-wrapper .wp-block-table tbody tr:last-child td,
.editor-styles-wrapper .wp-block-table tbody tr:last-child th {
	border-bottom: none !important;
}
.editor-styles-wrapper .wp-block-table tfoot td,
.editor-styles-wrapper .wp-block-table tfoot th {
	background-color: color-mix(in srgb, var(--color-primary, #0079ff) 8%, var(--bg-card, #ffffff)) !important;
	font-weight: 700;
	color: var(--color-text-heading, #404554) !important;
	border-top: 2px solid color-mix(in srgb, var(--color-primary, #0079ff) 20%, var(--border-light, #e1e8ed)) !important;
	border-bottom: none !important;
	padding: 0.85rem 1.25rem !important;
}
.editor-styles-wrapper .wp-block-table figcaption {
	margin-top: 0.75rem;
	font-size: 0.85rem;
	color: var(--color-text-muted, #718096);
	text-align: center;
	font-style: italic;
	line-height: 1.4;
}
.editor-styles-wrapper .wp-block-table.has-fixed-layout table {
	table-layout: fixed;
}
';
}

/**
 * Enqueue active color scheme CSS variables and table styles inside the block editor canvas.
 */
function stories_enqueue_block_editor_colors() {
	$vars = stories_get_active_color_scheme_vars();
	if ( empty( $vars ) ) {
		return;
	}

	$css = ":root, .editor-styles-wrapper {\n";
	foreach ( $vars as $var => $value ) {
		$css .= "\t{$var}: {$value};\n";
	}
	$css .= "}\n";

	// Append table block styling so Gutenberg displays tables identically to the live site.
	$css .= stories_get_table_editor_styles();

	wp_add_inline_style( 'wp-block-editor', $css );
}
add_action( 'enqueue_block_editor_assets', 'stories_enqueue_block_editor_colors' );