<?php
/**
 * Single training template.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id      = get_the_ID();
	$meta         = fc_training_meta( $post_id );
	$modules      = fc_training_modules( $post_id );
	$requirements = fc_meta_lines( $post_id, 'persyaratan' );
	$facilities   = fc_meta_lines( $post_id, 'fasilitas' );
	$methods      = fc_meta_lines( $post_id, 'metode_ajar' );
	$schedule     = fc_training_schedule( $post_id );
	$summary      = get_post_meta( $post_id, '_fc_ringkasan', true );
	$terms        = get_the_terms( $post_id, 'tipe_pelatihan' );
	$type_name    = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : __( 'Pelatihan', 'fresh-consultant' );
	$register_url = fc_registration_url( array( 'judul' => get_the_title() ) );
	$excerpt      = $summary ? $summary : get_the_excerpt();
	?>
	<article <?php post_class( 'single-training' ); ?>>
		<section class="single-hero">
			<div class="container">
				<?php fc_breadcrumbs(); ?>

				<div class="single-hero__content">
					<div class="single-hero__kicker">
						<span class="badge badge--type"><?php echo esc_html( $type_name ); ?></span>
						<span class="badge badge--open"><span class="badge__dot"></span><?php esc_html_e( 'Pendaftaran dibuka', 'fresh-consultant' ); ?></span>
					</div>

					<h1 class="single-hero__title"><?php the_title(); ?></h1>

					<?php if ( $excerpt ) : ?>
						<p class="single-hero__excerpt"><?php echo esc_html( wp_strip_all_tags( $excerpt ) ); ?></p>
					<?php endif; ?>

					<div class="single-hero__actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $register_url ); ?>">
							<?php esc_html_e( 'Ajukan Penawaran', 'fresh-consultant' ); ?>
							<?php echo fc_icon( 'arrow-right', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
						<a class="btn btn--ghost" href="#kurikulum"><?php esc_html_e( 'Lihat Kurikulum', 'fresh-consultant' ); ?></a>
					</div>

					<ul class="single-hero__meta">
						<li><?php echo fc_icon( 'calendar', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $meta['tanggal'] ? $meta['tanggal'] : __( 'Jadwal menyusul', 'fresh-consultant' ) ); ?></span></li>
						<li><?php echo fc_icon( 'location', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $meta['lokasi'] ? $meta['lokasi'] : __( 'Lokasi menyusul', 'fresh-consultant' ) ); ?></span></li>
						<li><?php echo fc_icon( 'clock', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $meta['durasi'] ? $meta['durasi'] : __( 'Durasi menyusul', 'fresh-consultant' ) ); ?></span></li>
						<?php if ( $meta['penyelenggara'] ) : ?>
							<li><?php echo fc_icon( 'award', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $meta['penyelenggara'] ); ?></span></li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</section>

		<section class="section section--single">
			<div class="container single-layout">
				<div class="single-content">
					<section class="content-block">
						<h2 class="content-block__title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
						<div class="prose">
							<?php the_content(); ?>
						</div>
					</section>

					<?php if ( $modules ) : ?>
						<section id="kurikulum" class="content-block">
							<h2 class="content-block__title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
							<div class="accordion">
								<?php foreach ( $modules as $module_index => $module ) : ?>
									<details class="accordion__item" <?php echo 0 === $module_index ? 'open' : ''; ?>>
										<summary class="accordion__summary">
											<span class="accordion__number"><?php echo esc_html( str_pad( (string) ( $module_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
											<span class="accordion__title"><?php echo esc_html( $module['title'] ); ?></span>
											<span class="accordion__icon" aria-hidden="true"></span>
										</summary>
										<div class="accordion__panel">
											<ul class="check-list">
												<?php foreach ( $module['items'] as $item ) : ?>
													<li><?php echo fc_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $item ); ?></span></li>
												<?php endforeach; ?>
											</ul>
										</div>
									</details>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( $requirements ) : ?>
						<section class="content-block">
							<h2 class="content-block__title"><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></h2>
							<ul class="check-list check-list--two">
								<?php foreach ( $requirements as $item ) : ?>
									<li><?php echo fc_icon( 'check-circle', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $item ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( $facilities ) : ?>
						<section class="content-block">
							<h2 class="content-block__title"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></h2>
							<ul class="facility-grid">
								<?php foreach ( $facilities as $item ) : ?>
									<li><?php echo fc_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $item ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( $methods ) : ?>
						<section class="content-block">
							<h2 class="content-block__title"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></h2>
							<ol class="method-list">
								<?php foreach ( $methods as $method_index => $method ) : ?>
									<li>
										<span class="method-list__number"><?php echo esc_html( str_pad( (string) ( $method_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
										<span><?php echo esc_html( $method ); ?></span>
									</li>
								<?php endforeach; ?>
							</ol>
						</section>
					<?php endif; ?>

					<?php if ( $schedule ) : ?>
						<section class="content-block">
							<h2 class="content-block__title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
							<div class="table-wrap">
								<table class="schedule-table">
									<thead>
										<tr>
											<th scope="col"><?php esc_html_e( 'Tahapan', 'fresh-consultant' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Waktu', 'fresh-consultant' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Durasi', 'fresh-consultant' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $schedule as $row ) : ?>
											<tr>
												<td><strong><?php echo esc_html( $row['tahap'] ); ?></strong></td>
												<td><?php echo esc_html( $row['tanggal'] ); ?></td>
												<td><?php echo esc_html( $row['waktu'] ); ?></td>
												<td><?php echo esc_html( $row['durasi'] ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</section>
					<?php endif; ?>
				</div>

				<aside class="single-sidebar" aria-label="<?php esc_attr_e( 'Ringkasan pelatihan', 'fresh-consultant' ); ?>">
					<div class="summary-card">
						<div class="summary-card__head">
							<h2><?php esc_html_e( 'Ringkasan Pelatihan', 'fresh-consultant' ); ?></h2>
						</div>

						<dl class="summary-list">
							<div class="summary-list__row">
								<dt><?php echo fc_icon( 'award', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Kategori', 'fresh-consultant' ); ?></dt>
								<dd><?php echo esc_html( $type_name ); ?></dd>
							</div>
							<div class="summary-list__row">
								<dt><?php echo fc_icon( 'users', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></dt>
								<dd><?php echo esc_html( $meta['metode'] ? $meta['metode'] : '—' ); ?></dd>
							</div>
							<div class="summary-list__row">
								<dt><?php echo fc_icon( 'location', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></dt>
								<dd><?php echo esc_html( $meta['lokasi'] ? $meta['lokasi'] : '—' ); ?></dd>
							</div>
							<div class="summary-list__row">
								<dt><?php echo fc_icon( 'clock', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Durasi', 'fresh-consultant' ); ?></dt>
								<dd><?php echo esc_html( $meta['durasi'] ? $meta['durasi'] : '—' ); ?></dd>
							</div>
							<div class="summary-list__row">
								<dt><?php echo fc_icon( 'calendar', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Jadwal', 'fresh-consultant' ); ?></dt>
								<dd><?php echo esc_html( $meta['tanggal'] ? $meta['tanggal'] : '—' ); ?></dd>
							</div>
							<div class="summary-list__row">
								<dt><?php echo fc_icon( 'users', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Kuota', 'fresh-consultant' ); ?></dt>
								<dd><?php echo esc_html( $meta['kuota'] ? $meta['kuota'] . ' ' . __( 'peserta', 'fresh-consultant' ) : '—' ); ?></dd>
							</div>
							<div class="summary-list__row summary-list__row--price">
								<dt><?php echo fc_icon( 'wallet', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Investasi', 'fresh-consultant' ); ?></dt>
								<dd><?php echo esc_html( fc_price( $meta['investasi'] ) ); ?></dd>
							</div>
						</dl>

						<a class="btn btn--primary btn--block" href="<?php echo esc_url( $register_url ); ?>">
							<?php esc_html_e( 'Ajukan Penawaran Sekarang', 'fresh-consultant' ); ?>
							<?php echo fc_icon( 'arrow-right', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
						<p class="summary-note"><?php echo fc_icon( 'info', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Tim kami akan membantu menyesuaikan program dengan kebutuhan perusahaan Anda.', 'fresh-consultant' ); ?></p>
					</div>
				</aside>
			</div>
		</section>

		<?php
		$related_args = array(
			'post_type'      => 'pelatihan',
			'posts_per_page' => 3,
			'post__not_in'   => array( $post_id ),
			'orderby'        => 'rand',
			'no_found_rows'  => true,
		);

		if ( $terms && ! is_wp_error( $terms ) ) {
			$related_args['tax_query'] = array(
				array(
					'taxonomy' => 'tipe_pelatihan',
					'field'    => 'term_id',
					'terms'    => wp_list_pluck( $terms, 'term_id' ),
				),
			);
		}

		$related = new WP_Query( $related_args );

		if ( $related->have_posts() ) :
			?>
			<section class="section section--related">
				<div class="container">
					<div class="section__head">
						<h2 class="section__title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
					</div>
					<div class="card-grid">
						<?php
						$related_index = 0;
						while ( $related->have_posts() ) :
							$related->the_post();
							get_template_part(
								'template-parts/card',
								'pelatihan',
								array(
									'index' => $related_index,
								)
							);
							$related_index++;
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
			<?php
		endif;
		?>
	</article>
	<?php
endwhile;

get_footer();
