<?php
/**
 * Blog post card.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$image = get_the_post_thumbnail_url( get_the_ID(), 'fc-card' );
if ( ! $image ) {
	$image = FC_URI . '/assets/img/about.jpg';
}

$categories = get_the_category();
$category   = $categories ? $categories[0] : null;
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<img src="<?php echo esc_url( $image ); ?>" alt="" width="640" height="480" loading="lazy" decoding="async">
	</a>

	<div class="post-card__body">
		<?php if ( $category ) : ?>
			<span class="post-card__category"><?php echo esc_html( $category->name ); ?></span>
		<?php endif; ?>

		<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>

		<div class="post-card__footer">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( fc_format_date( get_the_date( 'Y-m-d' ) ) ); ?></time>
			<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Baca Artikel', 'fresh-consultant' ); ?><?php echo fc_icon( 'arrow-right', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
	</div>
</article>
