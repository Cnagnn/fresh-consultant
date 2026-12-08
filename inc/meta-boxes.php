<?php
/**
 * Training details and registration admin screens.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions for training details.
 *
 * @return array
 */
function fc_training_fields() {
	return array(
		'penyelenggara' => array(
			'label'       => __( 'Penyelenggara', 'fresh-consultant' ),
			'type'        => 'text',
			'placeholder' => 'Kemnaker RI',
			'help'        => __( 'Contoh: Kemnaker RI, BNSP, atau LSP Konstruksi.', 'fresh-consultant' ),
		),
		'tanggal'       => array(
			'label' => __( 'Tanggal Pelatihan', 'fresh-consultant' ),
			'type'  => 'date',
			'help'  => __( 'Dipakai pada kartu pelatihan dan ringkasan.', 'fresh-consultant' ),
		),
		'metode'        => array(
			'label'   => __( 'Metode', 'fresh-consultant' ),
			'type'    => 'select',
			'options' => array(
				''        => __( 'Pilih metode', 'fresh-consultant' ),
				'Offline' => 'Offline',
				'Online'  => 'Online',
				'Hybrid'  => 'Hybrid',
			),
		),
		'lokasi'        => array(
			'label'       => __( 'Lokasi', 'fresh-consultant' ),
			'type'        => 'text',
			'placeholder' => 'Yogyakarta',
		),
		'durasi'        => array(
			'label'       => __( 'Durasi', 'fresh-consultant' ),
			'type'        => 'text',
			'placeholder' => '5 Hari',
		),
		'kuota'         => array(
			'label'       => __( 'Kuota Peserta', 'fresh-consultant' ),
			'type'        => 'number',
			'placeholder' => '20',
		),
		'investasi'     => array(
			'label'       => __( 'Investasi', 'fresh-consultant' ),
			'type'        => 'text',
			'placeholder' => 'Rp 3.500.000',
		),
		'modul'         => array(
			'label' => __( 'Modul yang Dipelajari', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 7,
			'help'  => __( 'Satu modul per baris dengan format: Judul Modul | Materi 1; Materi 2; Materi 3', 'fresh-consultant' ),
		),
		'persyaratan'   => array(
			'label' => __( 'Persyaratan Peserta', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu persyaratan per baris.', 'fresh-consultant' ),
		),
		'fasilitas'     => array(
			'label' => __( 'Fasilitas', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu fasilitas per baris.', 'fresh-consultant' ),
		),
		'metode_ajar'   => array(
			'label' => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu metode per baris, misalnya: Presentasi interaktif.', 'fresh-consultant' ),
		),
		'jadwal'        => array(
			'label' => __( 'Jadwal Pelatihan', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu baris per sesi dengan format: Tahap | Tanggal | Waktu | Durasi', 'fresh-consultant' ),
		),
		'ringkasan'     => array(
			'label' => __( 'Ringkasan Singkat', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 3,
			'help'  => __( 'Opsional. Muncul di bawah judul halaman detail.', 'fresh-consultant' ),
		),
	);
}

/**
 * Register the training meta box.
 */
function fc_add_training_meta_box() {
	add_meta_box(
		'fc-training-details',
		__( 'Detail Pelatihan', 'fresh-consultant' ),
		'fc_render_training_meta_box',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_training_meta_box' );

/**
 * Render training fields.
 *
 * @param WP_Post $post Post object.
 */
function fc_render_training_meta_box( $post ) {
	wp_nonce_field( 'fc_save_training_meta', 'fc_training_meta_nonce' );

	echo '<div class="fc-meta-grid">';

	foreach ( fc_training_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, '_fc_' . $key, true );
		$id    = 'fc_' . $key;

		echo '<p class="fc-meta-field fc-meta-field--' . esc_attr( $field['type'] ) . '">';
		echo '<label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label><br>';

		if ( 'textarea' === $field['type'] ) {
			printf(
				'<textarea id="%1$s" name="fc_meta[%2$s]" rows="%3$d" class="large-text code">%4$s</textarea>',
				esc_attr( $id ),
				esc_attr( $key ),
				isset( $field['rows'] ) ? absint( $field['rows'] ) : 5,
				esc_textarea( $value )
			);
		} elseif ( 'select' === $field['type'] ) {
			echo '<select id="' . esc_attr( $id ) . '" name="fc_meta[' . esc_attr( $key ) . ']">';
			foreach ( $field['options'] as $option_value => $label ) {
				printf(
					'<option value="%1$s" %2$s>%3$s</option>',
					esc_attr( $option_value ),
					selected( $value, $option_value, false ),
					esc_html( $label )
				);
			}
			echo '</select>';
		} else {
			printf(
				'<input type="%1$s" id="%2$s" name="fc_meta[%3$s]" value="%4$s" class="regular-text" placeholder="%5$s">',
				esc_attr( $field['type'] ),
				esc_attr( $id ),
				esc_attr( $key ),
				esc_attr( $value ),
				isset( $field['placeholder'] ) ? esc_attr( $field['placeholder'] ) : ''
			);
		}

		if ( ! empty( $field['help'] ) ) {
			echo '<span class="description">' . esc_html( $field['help'] ) . '</span>';
		}
		echo '</p>';
	}

	echo '</div>';
}

/**
 * Save training details.
 *
 * @param int $post_id Post ID.
 */
function fc_save_training_meta( $post_id ) {
	if ( ! isset( $_POST['fc_training_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['fc_training_meta_nonce'] ) ), 'fc_save_training_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( 'pelatihan' !== get_post_type( $post_id ) || ! isset( $_POST['fc_meta'] ) || ! is_array( $_POST['fc_meta'] ) ) {
		return;
	}

	$raw_fields = wp_unslash( $_POST['fc_meta'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	foreach ( fc_training_fields() as $key => $field ) {
		$raw = isset( $raw_fields[ $key ] ) ? $raw_fields[ $key ] : '';

		if ( 'number' === $field['type'] ) {
			$value = absint( $raw );
		} elseif ( 'date' === $field['type'] ) {
			$value = sanitize_text_field( $raw );
			if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
				$value = '';
			}
		} elseif ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( $raw );
		} elseif ( 'select' === $field['type'] ) {
			$value = sanitize_text_field( $raw );
			if ( ! array_key_exists( $value, $field['options'] ) ) {
				$value = '';
			}
		} else {
			$value = sanitize_text_field( $raw );
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, '_fc_' . $key );
		} else {
			update_post_meta( $post_id, '_fc_' . $key, $value );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_training_meta' );

/**
 * Read-only registration details.
 */
function fc_add_registration_meta_box() {
	add_meta_box(
		'fc-registration-details',
		__( 'Detail Pendaftaran', 'fresh-consultant' ),
		'fc_render_registration_meta_box',
		'pendaftaran',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_registration_meta_box' );

/**
 * Render registration details.
 *
 * @param WP_Post $post Post object.
 */
function fc_render_registration_meta_box( $post ) {
	$rows = array(
		__( 'Nomor Referensi', 'fresh-consultant' ) => get_post_meta( $post->ID, '_fc_referensi', true ),
		__( 'Pelatihan', 'fresh-consultant' )       => get_post_meta( $post->ID, '_fc_judul', true ),
		__( 'Jumlah Peserta', 'fresh-consultant' )  => get_post_meta( $post->ID, '_fc_jumlah', true ),
		__( 'Perusahaan', 'fresh-consultant' )      => get_post_meta( $post->ID, '_fc_perusahaan', true ),
		__( 'Nama Kontak', 'fresh-consultant' )     => get_post_meta( $post->ID, '_fc_nama', true ),
		__( 'Email', 'fresh-consultant' )           => get_post_meta( $post->ID, '_fc_email', true ),
		__( 'Telepon', 'fresh-consultant' )         => get_post_meta( $post->ID, '_fc_telepon', true ),
		__( 'Kota', 'fresh-consultant' )            => get_post_meta( $post->ID, '_fc_kota', true ),
		__( 'Catatan', 'fresh-consultant' )         => get_post_meta( $post->ID, '_fc_catatan', true ),
	);

	echo '<table class="widefat striped"><tbody>';
	foreach ( $rows as $label => $value ) {
		echo '<tr><th style="width:180px">' . esc_html( $label ) . '</th><td>';
		echo $value ? nl2br( esc_html( $value ) ) : '—';
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="description">' . esc_html__( 'Data pendaftaran hanya dapat dilihat. Hubungi pendaftar melalui email atau telepon di atas.', 'fresh-consultant' ) . '</p>';
}

/**
 * Add admin styling for meta fields.
 *
 * @param string $hook Current admin page.
 */
function fc_admin_styles( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	echo '<style>.fc-meta-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:4px 24px}.fc-meta-field{margin:.4em 0 1em}.fc-meta-field--textarea{grid-column:1/-1}.fc-meta-field .description{display:block;margin-top:4px}@media(max-width:782px){.fc-meta-grid{grid-template-columns:1fr}}</style>';
}
add_action( 'admin_head', 'fc_admin_styles' );
