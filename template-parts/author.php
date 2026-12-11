<?php
/**
 * Template part for displaying post author (Avante design)
 *
 * @package Stories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$author_id    = get_the_author_meta( 'ID' );
$author_url   = get_author_posts_url( $author_id );
$author_name  = get_the_author();
$author_desc  = get_the_author_meta( 'description' );
$author_email = get_the_author_meta( 'email' );
$author_socials = get_user_meta( $author_id, '_stories_social_links', true );
$author_socials = is_array( $author_socials ) ? $author_socials : array();
$social_networks = stories_get_author_social_networks();
?>
<div class="post--author">
	<?php echo get_avatar( $author_email, 70, '', esc_attr( $author_name ), array( 'class' => 'avatar' ) ); ?>
	<h3 class="author-name">
		<a href="<?php echo esc_url( $author_url ); ?>"><?php echo esc_html( $author_name ); ?></a>
	</h3>
	<?php if ( ! empty( $author_desc ) ) : ?>
		<span class="author-description"><?php echo esc_html( $author_desc ); ?></span>
	<?php endif; ?>
	<?php if ( $author_socials ) : ?>
		<ul class="author-social-links" aria-label="<?php esc_attr_e( 'Redes sociales', 'stories' ); ?>">
			<?php foreach ( $author_socials as $social ) : ?>
				<?php
				if ( ! is_array( $social ) ) {
					continue;
				}
				$network = isset( $social['network'] ) && is_string( $social['network'] ) ? sanitize_key( $social['network'] ) : '';
				$url     = isset( $social['url'] ) && is_string( $social['url'] ) ? esc_url( $social['url'] ) : '';
				if ( ! $url || ! isset( $social_networks[ $network ] ) ) {
					continue;
				}
				?>
				<li><a href="<?php echo $url; ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social_networks[ $network ] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
