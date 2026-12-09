<?php
/**
 * The Header for the Stories theme
 *
 * Displays all of the <head> section, header branding, and opens the main element.
 *
 * @package Stories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<header id="main-header" role="banner" aria-label="<?php echo esc_attr__( 'Main header', 'stories' ); ?>">
		<div class="main-header--backdrop"></div>
		<div class="block">
			<div class="content">
				<div class="site-brand">
					<?php
					$home_url = function_exists( 'stories_get_current_language_home_url' ) ? stories_get_current_language_home_url() : home_url( '/' );
					if ( ! has_custom_logo() ) {
						printf( '<a href="%s" aria-label="%s">%s</a>', esc_url( $home_url ), esc_attr__( 'Home', 'stories' ), esc_html( get_bloginfo( 'name' ) ) );
					} else {
						$custom_logo_html = get_custom_logo();
						$custom_logo_html = str_replace(
							'href="' . esc_url( home_url( '/' ) ) . '"',
							'href="' . esc_url( $home_url ) . '"',
							$custom_logo_html
						);
						echo $custom_logo_html;
					}
					?>
				</div>
				<div class="stories-navigation">
					<?php
					$header_menu_location = function_exists( 'stories_get_header_menu_location' ) ? stories_get_header_menu_location() : 'primary';
					$menu_html = wp_nav_menu(
						array(
							'theme_location'  => $header_menu_location,
							'container'       => 'nav',
							'container_class' => 'main-navigation',
							'echo'            => false,
							'fallback_cb'     => false,
						)
					);

					if ( $menu_html ) {
						$backdrop  = '<div class="main-navigation--backdrop" aria-hidden="true"></div>';
						$menu_html = preg_replace(
							'/(<nav\b[^>]*class=["\'][^"\']*main-navigation[^"\']*["\'][^>]*>)/i',
							'$1' . $backdrop,
							$menu_html,
							1
						);
						echo $menu_html;
					}
					?>
					<form role="search" method="get" class="stories-custom-searchform" id="stories-custom-searchform" action="<?php echo esc_url( stories_add_language_query_arg( home_url( '/' ) ) ); ?>">
						<div class="section">
							<label class="screen-reader-text" for="s"><?php esc_html_e( 'Buscar', 'stories' ); ?></label>
							<input class="wp-block-search__input" type="text" value="" name="s" id="s" placeholder="<?php esc_html_e( 'Buscar', 'stories' ); ?>">
							<div class="buttons-container">
								<button type="submit" id="searchsubmit" value="Search" aria-label="Activate the search">
									<?php echo stories_get_icon( 'search' ); ?>
								</button>
							</div>
						</div>
					</form>
				</div>
				<div class="header-actions">
					<?php
					if ( function_exists( 'stories_language_switcher' ) ) {
						stories_language_switcher();
					}
					?>
					<button type="button" id="search-mobile__button" class="search-mobile__button" onclick="toggleCustomSearchform()" aria-label="Open search">
						<div class="icon--wrapper">
							<div class="bar"></div>
						</div>
					</button>
					<?php if ( has_nav_menu( $header_menu_location ) ) : ?>
						<button type="button" id="menu-mobile__button" class="menu-mobile__button" onclick="toggleMenuMobile()" aria-label="Open mobile menu">
							<span class="bar"></span>
						</button>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</header>

	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'stories' ); ?></a>

		<main id="main" class="site-main" role="main">
		<?php
		if ( function_exists( 'stories_breadcrumbs' ) ) {
			stories_breadcrumbs();
		}
		?>
