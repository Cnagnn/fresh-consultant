<?php
/**
 * Registration form processing.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Redirect or respond with a registration error.
 *
 * @param string $message Error message.
 * @param array  $errors  Field errors.
 */
function fc_registration_error( $message, $errors = array() ) {
	if ( wp_doing_ajax() ) {
		wp_send_json_error(
			array(
				'message' => $message,
				'errors'  => $errors,
			),
			422
		);
	}

	$url = add_query_arg( 'daftar', 'gagal', fc_registration_url() );
	wp_safe_redirect( $url );
	exit;
}

/**
 * Validate and store a registration.
 */
function fc_process_registration() {
	$is_ajax = wp_doing_ajax();

	if ( ! isset( $_POST['fc_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['fc_nonce'] ) ), 'fc_registration' ) ) {
		fc_registration_error( __( 'Sesi formulir telah berakhir. Muat ulang halaman lalu coba lagi.', 'fresh-consultant' ) );
	}

	if ( ! empty( $_POST['website'] ) ) {
		fc_registration_error( __( 'Pendaftaran tidak dapat diproses.', 'fresh-consultant' ) );
	}

	$data = array(
		'judul'      => isset( $_POST['judul'] ) ? sanitize_text_field( wp_unslash( $_POST['judul'] ) ) : '',
		'jumlah'     => isset( $_POST['jumlah'] ) ? absint( wp_unslash( $_POST['jumlah'] ) ) : 0,
		'perusahaan' => isset( $_POST['perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['perusahaan'] ) ) : '',
		'nama'       => isset( $_POST['nama'] ) ? sanitize_text_field( wp_unslash( $_POST['nama'] ) ) : '',
		'email'      => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'telepon'    => isset( $_POST['telepon'] ) ? sanitize_text_field( wp_unslash( $_POST['telepon'] ) ) : '',
		'kota'       => isset( $_POST['kota'] ) ? sanitize_text_field( wp_unslash( $_POST['kota'] ) ) : '',
		'catatan'    => isset( $_POST['catatan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['catatan'] ) ) : '',
		'setuju'     => isset( $_POST['setuju'] ) && '1' === $_POST['setuju'] ? '1' : '',
	);

	$errors = array();

	if ( '' === $data['judul'] ) {
		$errors['judul'] = __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' );
	}
	if ( $data['jumlah'] < 1 || $data['jumlah'] > 500 ) {
		$errors['jumlah'] = __( 'Jumlah peserta harus antara 1 dan 500.', 'fresh-consultant' );
	}
	if ( '' === $data['perusahaan'] ) {
		$errors['perusahaan'] = __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' );
	}
	if ( '' === $data['nama'] ) {
		$errors['nama'] = __( 'Nama lengkap wajib diisi.', 'fresh-consultant' );
	}
	if ( '' === $data['email'] || ! is_email( $data['email'] ) ) {
		$errors['email'] = __( 'Alamat email tidak valid.', 'fresh-consultant' );
	}
	$phone_digits = preg_replace( '/\D/', '', $data['telepon'] );
	if ( strlen( $phone_digits ) < 9 || strlen( $phone_digits ) > 15 ) {
		$errors['telepon'] = __( 'Nomor telepon harus terdiri dari 9–15 digit.', 'fresh-consultant' );
	}
	if ( '1' !== $data['setuju'] ) {
		$errors['setuju'] = __( 'Anda perlu menyetujui pemrosesan data.', 'fresh-consultant' );
	}
	if ( mb_strlen( $data['judul'] ) > 160 ) {
		$errors['judul'] = __( 'Judul pelatihan terlalu panjang.', 'fresh-consultant' );
	}

	if ( $errors ) {
		fc_registration_error( __( 'Periksa kembali data yang Anda isi.', 'fresh-consultant' ), $errors );
	}

	$ip_key = 'fc_reg_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown' );
	$count  = (int) get_transient( $ip_key );

	if ( $count >= 6 ) {
		fc_registration_error( __( 'Terlalu banyak percobaan. Silakan coba lagi dalam 15 menit.', 'fresh-consultant' ) );
	}
	set_transient( $ip_key, $count + 1, 15 * MINUTE_IN_SECONDS );

	$reference = 'FC-' . gmdate( 'Ymd' ) . '-' . wp_rand( 1000, 9999 );

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'pendaftaran',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s', $data['nama'], $data['judul'] ),
			'post_content' => $data['catatan'],
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		fc_registration_error( __( 'Pendaftaran gagal disimpan. Silakan coba lagi.', 'fresh-consultant' ) );
	}

	$meta = array(
		'_fc_referensi'  => $reference,
		'_fc_judul'      => $data['judul'],
		'_fc_jumlah'     => $data['jumlah'],
		'_fc_perusahaan' => $data['perusahaan'],
		'_fc_nama'       => $data['nama'],
		'_fc_email'      => $data['email'],
		'_fc_telepon'    => $data['telepon'],
		'_fc_kota'       => $data['kota'],
		'_fc_catatan'    => $data['catatan'],
	);

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	$lines = array(
		__( 'Pendaftaran pelatihan baru diterima.', 'fresh-consultant' ),
		'',
		'Nomor referensi: ' . $reference,
		'Pelatihan: ' . $data['judul'],
		'Jumlah peserta: ' . $data['jumlah'],
		'Perusahaan: ' . $data['perusahaan'],
		'Nama kontak: ' . $data['nama'],
		'Email: ' . $data['email'],
		'Telepon: ' . $data['telepon'],
		'Kota: ' . ( $data['kota'] ? $data['kota'] : '-' ),
		'Catatan: ' . ( $data['catatan'] ? $data['catatan'] : '-' ),
	);

	$headers = array();
	if ( is_email( $data['email'] ) ) {
		$headers[] = 'Reply-To: ' . $data['nama'] . ' <' . $data['email'] . '>';
	}

	try {
		wp_mail(
			get_option( 'admin_email' ),
			sprintf( '[FRESH Consultant] Pendaftaran %s — %s', $reference, $data['nama'] ),
			implode( "\n", $lines ),
			$headers
		);
	} catch ( Throwable $e ) {
		error_log( 'FRESH Consultant registration email failed: ' . $e->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}

	$response = array(
		'reference' => $reference,
		'message'   => __( 'Pendaftaran berhasil dikirim. Tim kami akan menghubungi Anda dalam 1×24 jam kerja.', 'fresh-consultant' ),
		'nama'      => $data['nama'],
		'email'     => $data['email'],
	);

	if ( $is_ajax ) {
		wp_send_json_success( $response );
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'daftar' => 'sukses',
				'ref'    => $reference,
			),
			fc_registration_url()
		)
	);
	exit;
}
add_action( 'admin_post_fc_registration', 'fc_process_registration' );
add_action( 'admin_post_nopriv_fc_registration', 'fc_process_registration' );
add_action( 'wp_ajax_fc_registration', 'fc_process_registration' );
add_action( 'wp_ajax_nopriv_fc_registration', 'fc_process_registration' );

/**
 * Training titles for the form datalist.
 *
 * @return array
 */
function fc_training_titles() {
	$posts = get_posts(
		array(
			'post_type'              => 'pelatihan',
			'posts_per_page'         => 60,
			'post_status'            => 'publish',
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return wp_list_pluck( $posts, 'post_title' );
}

/**
 * Display a registration status notice from a non-JS submit.
 */
function fc_registration_notice() {
	if ( ! isset( $_GET['daftar'] ) ) {
		return;
	}

	$status = sanitize_key( wp_unslash( $_GET['daftar'] ) );

	if ( 'sukses' === $status ) {
		$reference = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : '';
		echo '<div class="notice notice--success" role="status">' . fc_icon( 'check-circle', 22 ) . '<div>';
		echo '<strong>' . esc_html__( 'Pendaftaran berhasil dikirim.', 'fresh-consultant' ) . '</strong>';
		if ( $reference ) {
			echo '<p>' . sprintf( esc_html__( 'Nomor referensi Anda: %s', 'fresh-consultant' ), '<strong>' . esc_html( $reference ) . '</strong>' ) . '</p>';
		}
		echo '<p>' . esc_html__( 'Tim kami akan menghubungi Anda dalam 1×24 jam kerja.', 'fresh-consultant' ) . '</p>';
		echo '</div></div>';
	} elseif ( 'gagal' === $status ) {
		echo '<div class="notice notice--error" role="alert">' . fc_icon( 'alert', 22 ) . '<div>';
		echo '<strong>' . esc_html__( 'Pendaftaran belum berhasil.', 'fresh-consultant' ) . '</strong>';
		echo '<p>' . esc_html__( 'Periksa kembali data Anda, lalu kirim ulang formulir.', 'fresh-consultant' ) . '</p>';
		echo '</div></div>';
	}
}
