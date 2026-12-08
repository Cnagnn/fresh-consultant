<?php
/**
 * Training card.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$index = isset( $args['index'] ) ? (int) $args['index'] : 0;
$page  = (int) floor( $index / 12 ) + 1;
$meta  = fc_training_meta();
$link  = get_permalink();
$title = get_the_title();
?>
<article class="training-card" data-page="<?php echo esc_attr( $page ); ?>">
	<a class="training-card__thumb" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
		<img src="<?php echo esc_url( fc_training_thumb_url() ); ?>" alt="" width="640" height="480" loading="lazy" decoding="async">
	</a>

	<div class="training-card__main">
		<h3 class="training-card__title">
			<a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a>
		</h3>

		<div class="training-card__meta">
			<span><?php echo fc_icon( 'award', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $meta['penyelenggara'] ? $meta['penyelenggara'] : __( 'Penyelenggara resmi', 'fresh-consultant' ) ); ?></span>
			<span><?php echo fc_icon( 'calendar', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $meta['tanggal'] ? $meta['tanggal'] : __( 'Jadwal menyusul', 'fresh-consultant' ) ); ?></span>
		</div>

		<div class="training-card__footer">
			<a class="chip-link" href="<?php echo esc_url( fc_registration_url( array( 'judul' => $title ) ) ); ?>"><?php esc_html_e( 'Daftar', 'fresh-consultant' ); ?></a>
			<a class="round-link" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Lihat detail %s', 'fresh-consultant' ), $title ) ); ?>">
				<?php echo fc_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</article>
