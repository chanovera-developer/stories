<?php
/**
 * Stories Custom Blocks
 *
 * Registers custom Gutenberg block categories, patterns, and custom block definitions.
 *
 * @package Stories
 * @subpackage Inc
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom block category for the Stories theme.
 *
 * @param array $categories Array of block categories.
 * @return array Filtered block categories.
 */
function stories_register_block_category( $categories ) {
	return array_merge(
		$categories,
		array(
			array(
				'slug'  => 'stories-blocks',
				'title' => __( 'Stories Theme Blocks', 'stories' ),
				'icon'  => 'book-alt',
			),
		)
	);
}
add_filter( 'block_categories_all', 'stories_register_block_category', 10, 1 );

/**
 * Register theme block patterns.
 */
function stories_register_block_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'stories-patterns',
			array( 'label' => __( 'Stories Patterns', 'stories' ) )
		);
	}
}
add_action( 'init', 'stories_register_block_patterns' );

/**
 * Hook to register custom Gutenberg / ACF blocks when ACF Pro is present.
 */
function stories_register_acf_blocks() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type(
			array(
				'name'            => 'story-hero',
				'title'           => __( 'Story Hero', 'stories' ),
				'description'     => __( 'A custom hero section for stories.', 'stories' ),
				'render_template' => 'template-parts/blocks/story-hero.php',
				'category'        => 'stories-blocks',
				'icon'            => 'format-image',
				'keywords'        => array( 'hero', 'story', 'header' ),
			)
		);
	}
}
add_action( 'acf/init', 'stories_register_acf_blocks' );

/**
 * Customizes the rendering of the core search block.
 *
 * @param string $block_content The original block content.
 * @param array  $block         The block attributes and structure.
 * @return string Modified block content.
 */
function custom_wp_block_search($block_content, $block)
{
    if ($block['blockName'] === 'core/search') {
        ob_start();
        ?>
        <form role="search" method="get" action="<?php echo esc_url( stories_add_language_query_arg( home_url( '/' ) ) ); ?>" class="stories-block-search">
            <div class="stories-block-search__inside-wrapper ">
                <input class="stories-block-search__input"
                    id="<?php echo esc_attr(wp_unique_id('stories-block-search__input-')); ?>"
                    placeholder="<?php esc_html_e('Buscar', 'stories'); ?>" value="" type="search" name="s" required="">
                <button aria-label="<?php esc_html_e('Buscar', 'stories'); ?>"
                    class="stories-block-search__button stories-element-button" type="submit">
                    <?= stories_get_icon('search'); ?>
                </button>
            </div>
        </form>
        <?php
        return ob_get_clean();
    }
    return $block_content;
}
add_filter('render_block', 'custom_wp_block_search', 10, 2);

/**
 * Customizes the HTML output of archive links.
 *
 * @param string $link_html The original link HTML.
 * @param string $url       The archive URL.
 * @param string $text      The archive link text.
 * @param string $format    The archive format.
 * @param string $before    Content before the link.
 * @param string $after     Content after the link.
 * @return string Modified archive link HTML.
 */
function custom_archives_link($link_html, $url, $text, $format, $before, $after)
{
    $custom_link = '<li><a href="' . esc_url($url) . '">' .
        '<span class="icon-wrap">' . stories_get_icon('archive') . '</span>' .
        '<span>' . $text . '</span></a></li>';
    // Return the modified link HTML
    return $before . $custom_link . $after;
}
add_filter('get_archives_link', 'custom_archives_link', 10, 6);

/**
 * Modifies the latest posts block to exclude specific post formats and customize the layout.
 *
 * @param string $block_content The original block content.
 * @param array  $block         The block attributes and structure.
 * @return string Modified block content.
 */
function custom_modify_latest_posts_block($block_content, $block)
{
    if ($block['blockName'] !== 'core/latest-posts') {
        return $block_content;
    }

    $args = [
        'posts_per_page' => 5,
        'post_status' => 'publish',
        'tax_query' => [
            [
                'taxonomy' => 'post_format',
                'field' => 'slug',
                'terms' => ['post-format-aside', 'post-format-image', 'post-format-video', 'post-format-gallery', 'post-format-link', 'post-format-quote'],
                'operator' => 'NOT IN'
            ]
        ]
    ];
    $recent_posts = get_posts($args);

    if (empty($recent_posts)) {
        return $block_content;
    }

    $output = '<ul class="wp-block-latest-posts__list wp-block-latest-posts">';

    foreach ($recent_posts as $post) {
        $post_id = $post->ID;
        $post_title = esc_html(get_the_title($post_id));
        $post_link = esc_url(get_permalink($post_id));
        $post_thumbnail = get_the_post_thumbnail($post_id, 'thumbnail', ['class' => 'latest-post-thumbnail']);

        $output .= '<li><a class="latest-post__body" href="' . $post_link . '">';
        if ($post_thumbnail) {
            $output .= '<div class="latest-post-thumbnail-wrapper">' . $post_thumbnail . '</div>';
        }
        $output .= '<h4 class="wp-block-latest-posts__post-title">' . $post_title . '</h4>';
        $output .= '</li></a>';
    }

    $output .= '</ul>';

    return $output;
}
add_filter('render_block', 'custom_modify_latest_posts_block', 10, 2);