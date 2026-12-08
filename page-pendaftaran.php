<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$prefill      = isset( $_GET['judul'] ) ? sanitize_text_field( wp_unslash( $_GET['judul'] ) ) : '';
$prefill      = mb_substr( $prefill, 0, 160 );
$is_success   = isset( $_GET['daftar'] ) && 'sukses' === sanitize_key( wp_unslash( $_GET['daftar'] ) );
$reference    = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : '';
$training_list = fc_training_titles();
?>
<section class="registration-page">
	<div class="registration-decoration" aria-hidden="true">
		<svg viewBox="0 0 600 600" fill="none" focusable="false">
			<circle cx="300" cy="300" r="220" stroke="#dbe6f7" stroke-width="1.5"/>
			<circle cx="300" cy="300" r="280" stroke="#e6eef9" stroke-width="1.5"/>
			<path d="M40 420c120-90 230-120 330-100s170 80 230 170" stroke="#dfe9f7" stroke-width="1.5"/>
		</svg>
	</div>

	<div class="container">
		<?php if ( $is_success ) : ?>
			<div class="registration-success" id="registration-success">
				<span class="registration-success__icon"><?php echo fc_icon( 'check', 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h1><?php esc_html_e( 'Pendaftaran berhasil dikirim', 'fresh-consultant' ); ?></h1>
				<p class="registration-success__lead"><?php esc_html_e( 'Terima kasih. Tim FRESH Consultant akan menghubungi Anda dalam 1×24 jam kerja untuk membahas kebutuhan pelatihan.', 'fresh-consultant' ); ?></p>

				<?php if ( $reference ) : ?>
					<div class="registration-success__ref">
						<span><?php esc_html_e( 'Nomor referensi', 'fresh-consultant' ); ?></span>
						<strong id="success-reference"><?php echo esc_html( $reference ); ?></strong>
					</div>
				<?php endif; ?>

				<div class="registration-success__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a>
					<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Pelatihan Lain', 'fresh-consultant' ); ?></a>
				</div>
			</div>
		<?php else : ?>
			<?php fc_registration_notice(); ?>

			<div class="registration-card">
				<aside class="registration-visual">
					<img class="registration-visual__photo" src="<?php echo esc_url( FC_URI . '/assets/img/registration.jpg' ); ?>" alt="" width="900" height="1400" loading="eager" decoding="async">
					<span class="registration-visual__wash" aria-hidden="true"></span>
					<div class="registration-visual__content">
						<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Pendaftaran', 'fresh-consultant' ); ?></p>
						<p class="registration-visual__title"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></p>
						<p class="registration-visual__sub"><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
					</div>
					<svg class="registration-visual__curves" viewBox="0 0 480 320" fill="none" aria-hidden="true" focusable="false">
						<path d="M-20 300c90-120 200-160 300-120s150 100 220 120" stroke="#ffffff" stroke-opacity=".16" stroke-width="1.5"/>
						<path d="M-20 340c100-120 210-150 310-110s140 90 210 110" stroke="#ffffff" stroke-opacity=".1" stroke-width="1.5"/>
					</svg>
				</aside>

				<div class="registration-form-wrap">
					<div class="registration-head">
						<h1 class="registration-title"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h1>

						<div class="wizard-progress" id="wizard-progress" data-current="1">
							<div class="wizard-progress__top">
								<span class="wizard-progress__count js-step-label"><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></span>
								<span class="wizard-progress__name js-step-name"><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
							</div>
							<div class="wizard-progress__track" aria-hidden="true">
								<span class="wizard-progress__segment is-active"></span>
								<span class="wizard-progress__segment"></span>
								<span class="wizard-progress__segment"></span>
							</div>
							<div class="wizard-progress__labels" aria-hidden="true">
								<span><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
								<span><?php esc_html_e( 'Data Peserta', 'fresh-consultant' ); ?></span>
								<span><?php esc_html_e( 'Konfirmasi', 'fresh-consultant' ); ?></span>
							</div>
						</div>
					</div>

					<div class="form-alert" id="form-alert" role="alert" hidden></div>

					<form id="registration-form" class="registration-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-success-message="<?php esc_attr_e( 'Pendaftaran berhasil dikirim. Tim kami akan menghubungi Anda dalam 1×24 jam kerja.', 'fresh-consultant' ); ?>">
						<input type="hidden" name="action" value="fc_registration">
						<?php wp_nonce_field( 'fc_registration', 'fc_nonce' ); ?>

						<div class="hp-field" aria-hidden="true">
							<label for="website"><?php esc_html_e( 'Website', 'fresh-consultant' ); ?><input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off"></label>
						</div>

						<div class="form-step is-active" data-step="1" aria-labelledby="step-1-title">
							<h2 class="form-step__title" id="step-1-title"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></h2>

							<div class="form-grid">
								<div class="form-field">
									<label for="judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="req" aria-hidden="true">*</span></label>
									<input type="text" id="judul" name="judul" value="<?php echo esc_attr( $prefill ); ?>" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>" list="training-titles" required aria-describedby="judul-error" autocomplete="off">
									<datalist id="training-titles">
										<?php foreach ( $training_list as $training_title ) : ?>
											<option value="<?php echo esc_attr( $training_title ); ?>"></option>
										<?php endforeach; ?>
									</datalist>
									<p class="field-error" id="judul-error" aria-live="polite"></p>
								</div>

								<div class="form-field">
									<label for="jumlah"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?> <span class="req" aria-hidden="true">*</span></label>
									<input type="number" id="jumlah" name="jumlah" value="" min="1" max="500" inputmode="numeric" placeholder="<?php esc_attr_e( 'Contoh: 10 Peserta', 'fresh-consultant' ); ?>" required aria-describedby="jumlah-error">
									<p class="field-error" id="jumlah-error" aria-live="polite"></p>
								</div>

								<div class="form-field form-field--full">
									<label for="perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="req" aria-hidden="true">*</span></label>
									<input type="text" id="perusahaan" name="perusahaan" value="" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" required aria-describedby="perusahaan-error" autocomplete="organization">
									<p class="field-error" id="perusahaan-error" aria-live="polite"></p>
								</div>
							</div>

							<div class="form-actions">
								<button type="button" class="btn btn--primary js-next" data-next="2">
									<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?>
									<?php echo fc_icon( 'chevron-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>
						</div>

						<div class="form-step" data-step="2" aria-labelledby="step-2-title" hidden>
							<h2 class="form-step__title" id="step-2-title"><?php esc_html_e( 'Data Peserta', 'fresh-consultant' ); ?></h2>

							<div class="form-grid">
								<div class="form-field">
									<label for="nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="req" aria-hidden="true">*</span></label>
									<input type="text" id="nama" name="nama" value="" placeholder="<?php esc_attr_e( 'Nama lengkap penanggung jawab', 'fresh-consultant' ); ?>" required aria-describedby="nama-error" autocomplete="name">
									<p class="field-error" id="nama-error" aria-live="polite"></p>
								</div>

								<div class="form-field">
									<label for="email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="req" aria-hidden="true">*</span></label>
									<input type="email" id="email" name="email" value="" placeholder="<?php esc_attr_e( 'nama@perusahaan.com', 'fresh-consultant' ); ?>" required aria-describedby="email-error" autocomplete="email">
									<p class="field-error" id="email-error" aria-live="polite"></p>
								</div>

								<div class="form-field">
									<label for="telepon"><?php esc_html_e( 'Nomor Telepon / WhatsApp', 'fresh-consultant' ); ?> <span class="req" aria-hidden="true">*</span></label>
									<input type="tel" id="telepon" name="telepon" value="" placeholder="<?php esc_attr_e( '08xx xxxx xxxx', 'fresh-consultant' ); ?>" required aria-describedby="telepon-error" autocomplete="tel">
									<p class="field-error" id="telepon-error" aria-live="polite"></p>
								</div>

								<div class="form-field">
									<label for="kota"><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></label>
									<input type="text" id="kota" name="kota" value="" placeholder="<?php esc_attr_e( 'Kota domisili', 'fresh-consultant' ); ?>" autocomplete="address-level2">
									<p class="field-error" id="kota-error" aria-live="polite"></p>
								</div>
							</div>

							<div class="form-actions form-actions--split">
								<button type="button" class="btn-text js-back" data-back="1">
									<?php echo fc_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?>
								</button>
								<button type="button" class="btn btn--primary js-next" data-next="3">
									<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?>
									<?php echo fc_icon( 'chevron-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>
						</div>

						<div class="form-step" data-step="3" aria-labelledby="step-3-title" hidden>
							<h2 class="form-step__title" id="step-3-title"><?php esc_html_e( 'Konfirmasi', 'fresh-consultant' ); ?></h2>
							<p class="form-step__intro"><?php esc_html_e( 'Periksa kembali data Anda sebelum mengirim pendaftaran.', 'fresh-consultant' ); ?></p>

							<dl class="confirm-list">
								<div><dt><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></dt><dd id="confirm-judul">—</dd></div>
								<div><dt><?php esc_html_e( 'Jumlah peserta', 'fresh-consultant' ); ?></dt><dd id="confirm-jumlah">—</dd></div>
								<div><dt><?php esc_html_e( 'Perusahaan', 'fresh-consultant' ); ?></dt><dd id="confirm-perusahaan">—</dd></div>
								<div><dt><?php esc_html_e( 'Nama kontak', 'fresh-consultant' ); ?></dt><dd id="confirm-nama">—</dd></div>
								<div><dt><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></dt><dd id="confirm-email">—</dd></div>
								<div><dt><?php esc_html_e( 'Telepon', 'fresh-consultant' ); ?></dt><dd id="confirm-telepon">—</dd></div>
							</dl>

							<div class="form-field">
								<label for="catatan"><?php esc_html_e( 'Catatan Tambahan', 'fresh-consultant' ); ?> <span class="optional">(<?php esc_html_e( 'opsional', 'fresh-consultant' ); ?>)</span></label>
								<textarea id="catatan" name="catatan" rows="3" placeholder="<?php esc_attr_e( 'Kebutuhan khusus, jadwal yang diinginkan, atau pertanyaan lain', 'fresh-consultant' ); ?>"></textarea>
							</div>

							<label class="checkbox-field">
								<input type="checkbox" id="setuju" name="setuju" value="1" required aria-describedby="setuju-error">
								<span><?php esc_html_e( 'Saya menyetujui data yang saya kirimkan diproses untuk keperluan tindak lanjut pendaftaran pelatihan.', 'fresh-consultant' ); ?></span>
							</label>
							<p class="field-error" id="setuju-error" aria-live="polite"></p>

							<div class="form-actions form-actions--split">
								<button type="button" class="btn-text js-back" data-back="2">
									<?php echo fc_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?>
								</button>
								<button type="submit" class="btn btn--primary js-submit">
									<?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?>
									<?php echo fc_icon( 'send', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>

			<div class="registration-success registration-success--client" id="registration-success" hidden>
				<span class="registration-success__icon"><?php echo fc_icon( 'check', 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h1><?php esc_html_e( 'Pendaftaran berhasil dikirim', 'fresh-consultant' ); ?></h1>
				<p class="registration-success__lead"><?php esc_html_e( 'Terima kasih. Tim FRESH Consultant akan menghubungi Anda dalam 1×24 jam kerja untuk membahas kebutuhan pelatihan.', 'fresh-consultant' ); ?></p>
				<div class="registration-success__ref">
					<span><?php esc_html_e( 'Nomor referensi', 'fresh-consultant' ); ?></span>
					<strong id="success-reference">—</strong>
				</div>
				<div class="registration-success__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a>
					<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Pelatihan Lain', 'fresh-consultant' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
