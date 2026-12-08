<?php
/**
 * Theme setup, assets, and query adjustments.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and menus.
 */
function fc_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Navigasi Utama', 'fresh-consultant' ),
			'footer'  => __( 'Navigasi Footer', 'fresh-consultant' ),
		)
	);

	add_image_size( 'fc-card', 640, 480, true );
	add_image_size( 'fc-hero', 1920, 1080, true );
}
add_action( 'after_setup_theme', 'fc_setup' );

/**
 * Enqueue styles and scripts.
 */
function fc_assets() {
	$main_css = FC_DIR . '/assets/css/main.css';
	$main_js  = FC_DIR . '/assets/js/main.js';

	wp_enqueue_style( 'fc-fonts', FC_URI . '/assets/css/fonts.css', array(), FC_VERSION );
	wp_enqueue_style(
		'fc-main',
		FC_URI . '/assets/css/main.css',
		array( 'fc-fonts' ),
		file_exists( $main_css ) ? filemtime( $main_css ) : FC_VERSION
	);

	wp_enqueue_script(
		'fc-main',
		FC_URI . '/assets/js/main.js',
		array(),
		file_exists( $main_js ) ? filemtime( $main_js ) : FC_VERSION,
		true
	);
	wp_script_add_data( 'fc-main', 'strategy', 'defer' );

	wp_localize_script(
		'fc-main',
		'FC',
		array(
			'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
			'nonce'           => wp_create_nonce( 'fc_registration' ),
			'registrationUrl' => fc_registration_url(),
			'homeUrl'         => home_url( '/' ),
			'strings'         => array(
				'required'    => __( 'Kolom ini wajib diisi.', 'fresh-consultant' ),
				'email'       => __( 'Masukkan alamat email yang valid.', 'fresh-consultant' ),
				'phone'       => __( 'Masukkan nomor telepon yang valid (9–15 digit).', 'fresh-consultant' ),
				'participants' => __( 'Jumlah peserta harus antara 1 dan 500.', 'fresh-consultant' ),
				'sending'     => __( 'Mengirim…', 'fresh-consultant' ),
				'submit'      => __( 'Kirim Pendaftaran', 'fresh-consultant' ),
				'genericError' => __( 'Pendaftaran gagal dikirim. Silakan coba lagi.', 'fresh-consultant' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'fc_assets' );

/**
 * Filter the main training archive query.
 *
 * @param WP_Query $query Query object.
 */
function fc_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$is_training_search  = $query->is_search() && 'pelatihan' === $query->get( 'post_type' );
	$is_training_archive = $query->is_post_type_archive( 'pelatihan' ) || $query->is_tax( 'tipe_pelatihan' ) || $is_training_search;

	if ( ! $is_training_archive ) {
		return;
	}

	$query->set( 'posts_per_page', 12 );

	$tipe = isset( $_GET['tipe'] ) ? sanitize_title( wp_unslash( $_GET['tipe'] ) ) : '';
	if ( '' !== $tipe ) {
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'tipe_pelatihan',
					'field'    => 'slug',
					'terms'    => $tipe,
				),
			)
		);
	}

	$meta_query = array();

	$metode = isset( $_GET['metode'] ) ? sanitize_key( wp_unslash( $_GET['metode'] ) ) : '';
	if ( in_array( $metode, array( 'offline', 'online', 'hybrid' ), true ) ) {
		$meta_query[] = array(
			'key'     => '_fc_metode',
			'value'   => ucfirst( $metode ),
			'compare' => '=',
		);
	}

	$lokasi = isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '';
	if ( '' !== $lokasi ) {
		$meta_query[] = array(
			'key'     => '_fc_lokasi',
			'value'   => $lokasi,
			'compare' => '=',
		);
	}

	if ( $meta_query ) {
		$query->set( 'meta_query', $meta_query );
	}

	$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
	if ( 'judul' === $orderby ) {
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	} elseif ( 'jadwal' === $orderby ) {
		$query->set( 'meta_key', '_fc_tanggal' );
		$query->set( 'orderby', 'meta_value' );
		$query->set( 'order', 'ASC' );
	} else {
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'fc_pre_get_posts' );

/**
 * Use the training archive layout for training searches.
 *
 * @param string $template Template path.
 * @return string
 */
function fc_training_search_template( $template ) {
	if ( is_search() && 'pelatihan' === get_query_var( 'post_type' ) ) {
		$custom = locate_template( 'archive-pelatihan.php' );
		if ( $custom ) {
			return $custom;
		}
	}

	return $template;
}
add_filter( 'template_include', 'fc_training_search_template' );

/**
 * Improve the document title for training searches.
 *
 * @param array $parts Title parts.
 * @return array
 */
function fc_document_title_parts( $parts ) {
	if ( is_search() && 'pelatihan' === get_query_var( 'post_type' ) ) {
		/* translators: %s: search term. */
		$parts['title'] = sprintf( __( 'Hasil pencarian: %s', 'fresh-consultant' ), get_search_query() );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'fc_document_title_parts' );

/**
 * Body classes for page-specific styling.
 *
 * @param array $classes Body classes.
 * @return array
 */
function fc_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'fc-front';
	}
	if ( is_page_template( 'page-pendaftaran.php' ) ) {
		$classes[] = 'fc-registration-page';
	}
	if ( is_singular( 'pelatihan' ) ) {
		$classes[] = 'fc-single-training';
	}
	return $classes;
}
add_filter( 'body_class', 'fc_body_classes' );

/**
 * Shorten excerpts.
 *
 * @param int $length Word count.
 * @return int
 */
function fc_excerpt_length( $length ) {
	return 26;
}
add_filter( 'excerpt_length', 'fc_excerpt_length' );

/**
 * Excerpt ending.
 *
 * @param string $more Default more string.
 * @return string
 */
function fc_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'fc_excerpt_more' );

/**
 * Remove the default archive prefix for a cleaner title.
 *
 * @param string $title Archive title.
 * @return string
 */
function fc_archive_title( $title ) {
	if ( is_post_type_archive( 'pelatihan' ) ) {
		return __( 'Pelatihan', 'fresh-consultant' );
	}
	if ( is_tax( 'tipe_pelatihan' ) ) {
		return single_term_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'fc_archive_title' );
