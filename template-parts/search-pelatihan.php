<?php
/**
 * Training search and filter form.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$compact       = isset( $args['compact'] ) && $args['compact'];
$tipe_terms    = get_terms(
	array(
		'taxonomy'   => 'tipe_pelatihan',
		'hide_empty' => false,
	)
);
$metode_terms  = array( 'Offline', 'Online', 'Hybrid' );
$lokasi_terms  = array( 'Yogyakarta', 'Jakarta', 'Bandung', 'Surabaya', 'Semarang' );
$current_tipe  = isset( $_GET['tipe'] ) ? sanitize_title( wp_unslash( $_GET['tipe'] ) ) : '';
$current_mode  = isset( $_GET['metode'] ) ? sanitize_text_field( wp_unslash( $_GET['metode'] ) ) : '';
$current_loc   = isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '';
$current_order = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'terbaru';
?>
<form class="search-card<?php echo $compact ? ' search-card--compact' : ''; ?>" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">
	<input type="hidden" name="post_type" value="pelatihan">
	<div class="search-card__row">
		<label class="search-field search-field--keyword">
			<span class="screen-reader-text"><?php esc_html_e( 'Cari pelatihan atau kualifikasi', 'fresh-consultant' ); ?></span>
			<span class="search-field__icon"><?php echo fc_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kualifikasi', 'fresh-consultant' ); ?>">
		</label>

		<label class="search-field">
			<span class="screen-reader-text"><?php esc_html_e( 'Jenis Pelatihan', 'fresh-consultant' ); ?></span>
			<select name="tipe">
				<option value=""><?php esc_html_e( 'Jenis Pelatihan', 'fresh-consultant' ); ?></option>
				<?php if ( ! is_wp_error( $tipe_terms ) ) : ?>
					<?php foreach ( $tipe_terms as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $current_tipe, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
			<span class="search-field__chevron"><?php echo fc_icon( 'chevron-down', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</label>

		<label class="search-field">
			<span class="screen-reader-text"><?php esc_html_e( 'Metode Pelatihan', 'fresh-consultant' ); ?></span>
			<select name="metode">
				<option value=""><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></option>
				<?php foreach ( $metode_terms as $metode ) : ?>
					<option value="<?php echo esc_attr( strtolower( $metode ) ); ?>" <?php selected( $current_mode, strtolower( $metode ) ); ?>><?php echo esc_html( $metode ); ?></option>
				<?php endforeach; ?>
			</select>
			<span class="search-field__chevron"><?php echo fc_icon( 'chevron-down', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</label>

		<label class="search-field">
			<span class="screen-reader-text"><?php esc_html_e( 'Lokasi Pelatihan', 'fresh-consultant' ); ?></span>
			<select name="lokasi">
				<option value=""><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></option>
				<?php foreach ( $lokasi_terms as $lokasi ) : ?>
					<option value="<?php echo esc_attr( $lokasi ); ?>" <?php selected( $current_loc, $lokasi ); ?>><?php echo esc_html( $lokasi ); ?></option>
				<?php endforeach; ?>
			</select>
			<span class="search-field__chevron"><?php echo fc_icon( 'chevron-down', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</label>

		<label class="search-field">
			<span class="screen-reader-text"><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></span>
			<select name="orderby">
				<option value="terbaru" <?php selected( $current_order, 'terbaru' ); ?>><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></option>
				<option value="jadwal" <?php selected( $current_order, 'jadwal' ); ?>><?php esc_html_e( 'Jadwal terdekat', 'fresh-consultant' ); ?></option>
				<option value="judul" <?php selected( $current_order, 'judul' ); ?>><?php esc_html_e( 'Nama A–Z', 'fresh-consultant' ); ?></option>
			</select>
			<span class="search-field__chevron"><?php echo fc_icon( 'chevron-down', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</label>

		<button class="btn btn--primary search-card__submit" type="submit">
			<?php echo fc_icon( 'search', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></span>
		</button>
	</div>
</form>
