<?php
/**
 * Custom post types and taxonomies.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the training post type.
 */
function fc_register_post_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'               => __( 'Pelatihan', 'fresh-consultant' ),
				'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
				'menu_name'          => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new'            => __( 'Tambah Pelatihan', 'fresh-consultant' ),
				'add_new_item'       => __( 'Tambah Pelatihan Baru', 'fresh-consultant' ),
				'edit_item'          => __( 'Edit Pelatihan', 'fresh-consultant' ),
				'new_item'           => __( 'Pelatihan Baru', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
				'not_found'          => __( 'Pelatihan tidak ditemukan.', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada pelatihan di kotak sampah.', 'fresh-consultant' ),
				'all_items'          => __( 'Semua Pelatihan', 'fresh-consultant' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array(
				'slug'       => 'pelatihan',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'menu_position'=> 22,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'show_in_rest' => true,
			'taxonomies'   => array( 'tipe_pelatihan' ),
		)
	);

	register_taxonomy(
		'tipe_pelatihan',
		array( 'pelatihan' ),
		array(
			'labels'            => array(
				'name'          => __( 'Jenis Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Jenis Pelatihan', 'fresh-consultant' ),
				'search_items'  => __( 'Cari Jenis', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Jenis', 'fresh-consultant' ),
				'edit_item'     => __( 'Edit Jenis', 'fresh-consultant' ),
				'update_item'   => __( 'Perbarui Jenis', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Jenis Baru', 'fresh-consultant' ),
				'menu_name'     => __( 'Jenis Pelatihan', 'fresh-consultant' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'jenis-pelatihan',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'pendaftaran',
		array(
			'labels'       => array(
				'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
				'menu_name'     => __( 'Pendaftaran', 'fresh-consultant' ),
				'edit_item'     => __( 'Lihat Pendaftaran', 'fresh-consultant' ),
				'view_item'     => __( 'Lihat Pendaftaran', 'fresh-consultant' ),
				'search_items'  => __( 'Cari Pendaftaran', 'fresh-consultant' ),
				'not_found'     => __( 'Belum ada pendaftaran.', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Pendaftaran', 'fresh-consultant' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-email-alt',
			'menu_position'=> 23,
			'supports'     => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'fc_register_post_types' );

/**
 * Training list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function fc_pelatihan_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['tipe']    = __( 'Jenis', 'fresh-consultant' );
			$new['jadwal']  = __( 'Jadwal', 'fresh-consultant' );
			$new['lokasi']  = __( 'Lokasi', 'fresh-consultant' );
			$new['metode']  = __( 'Metode', 'fresh-consultant' );
		}
	}
	return $new;
}
add_filter( 'manage_pelatihan_posts_columns', 'fc_pelatihan_columns' );

/**
 * Render training columns.
 *
 * @param string $column Column key.
 * @param int    $post_id Post ID.
 */
function fc_pelatihan_column_content( $column, $post_id ) {
	$meta = fc_training_meta( $post_id );

	if ( 'tipe' === $column ) {
		$terms = get_the_terms( $post_id, 'tipe_pelatihan' );
		echo $terms && ! is_wp_error( $terms ) ? esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ) : '—';
	} elseif ( 'jadwal' === $column ) {
		echo esc_html( $meta['tanggal'] ? $meta['tanggal'] : '—' );
	} elseif ( 'lokasi' === $column ) {
		echo esc_html( $meta['lokasi'] ? $meta['lokasi'] : '—' );
	} elseif ( 'metode' === $column ) {
		echo esc_html( $meta['metode'] ? $meta['metode'] : '—' );
	}
}
add_action( 'manage_pelatihan_posts_custom_column', 'fc_pelatihan_column_content', 10, 2 );

/**
 * Registration list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function fc_pendaftaran_columns( $columns ) {
	return array(
		'cb'        => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'     => __( 'Pendaftar', 'fresh-consultant' ),
		'perusahaan'=> __( 'Perusahaan', 'fresh-consultant' ),
		'email'     => __( 'Email', 'fresh-consultant' ),
		'telepon'   => __( 'Telepon', 'fresh-consultant' ),
		'jumlah'    => __( 'Peserta', 'fresh-consultant' ),
		'date'      => __( 'Tanggal', 'fresh-consultant' ),
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_columns' );

/**
 * Render registration columns.
 *
 * @param string $column Column key.
 * @param int    $post_id Post ID.
 */
function fc_pendaftaran_column_content( $column, $post_id ) {
	$map = array(
		'perusahaan' => '_fc_perusahaan',
		'email'      => '_fc_email',
		'telepon'    => '_fc_telepon',
		'jumlah'     => '_fc_jumlah',
	);

	if ( isset( $map[ $column ] ) ) {
		$value = get_post_meta( $post_id, $map[ $column ], true );
		echo esc_html( $value ? $value : '—' );
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_column_content', 10, 2 );

/**
 * Allow sorting registrations by date only; keep the default list clean.
 *
 * @param WP_Query $query Query.
 */
function fc_pendaftaran_admin_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( 'pendaftaran' === $query->get( 'post_type' ) ) {
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'fc_pendaftaran_admin_order' );
