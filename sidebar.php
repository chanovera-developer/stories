<?php
/**
 * The sidebar containing the main widget area
 *
 * @package Stories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$language = function_exists( 'stories_get_current_language' ) ? stories_get_current_language() : 'es';
if ( ! in_array( $language, array( 'es', 'en' ), true ) ) {
	$language = 'es';
}

$is_page    = is_page();
$sidebar_ids = array();

if ( $is_page ) {
	$sidebar_ids[] = 'sidebar-page-' . $language;
	$sidebar_ids[] = 'sidebar-page';
}

$sidebar_ids[] = 'sidebar-1-' . $language;
$sidebar_ids[] = 'sidebar-1';
?>

<?php foreach ( $sidebar_ids as $sidebar_id ) : ?>
	<?php if ( is_active_sidebar( $sidebar_id ) ) : ?>
		<aside id="secondary" class="widget-area" role="complementary" aria-label="<?php esc_attr_e( 'Barra lateral', 'stories' ); ?>">
			<?php dynamic_sidebar( $sidebar_id ); ?>
		</aside>
		<?php break; ?>
	<?php endif; ?>
<?php endforeach; ?>
