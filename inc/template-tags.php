<?php
/**
 * Reusable template helpers.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default site information.
 *
 * @return array
 */
function fc_defaults() {
	return array(
		'company_name'      => 'PT FRESH GALANG MANDIRI',
		'company_tagline'   => 'Pelatihan & Sertifikasi K3',
		'address'           => 'No. 41/B1, Perum Nitikan Jaya Residence, Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
		'phone'             => '(0274) 422-1988',
		'phone_link'        => '+622744221988',
		'email'             => 'fresh_consultant@yahoo.com',
		'linkedin'          => 'https://www.linkedin.com/',
		'instagram'         => 'https://www.instagram.com/',
		'facebook'          => 'https://www.facebook.com/',
		'youtube'           => 'https://www.youtube.com/',
		'tiktok'            => 'https://www.tiktok.com/',
		'registration_page' => 0,
	);
}

/**
 * Get a theme option with a sensible fallback.
 *
 * @param string $key Option key.
 * @return mixed
 */
function fc_option( $key ) {
	$defaults = fc_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'fc_' . $key, $default );
}

/**
 * Inline SVG icon library.
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size.
 * @param string $class Extra class.
 * @return string
 */
function fc_icon( $name, $size = 20, $class = '' ) {
	$icons = array(
		'search'       => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/>',
		'calendar'     => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/><path d="M8 15h.01M12 15h.01M16 15h.01M8 18h.01M12 18h.01"/>',
		'location'     => '<path d="M20 10c0 5-8 12-8 12s-8-7-8-12a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'clock'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'users'        => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13A4 4 0 0 1 16 11"/>',
		'user'         => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'arrow-right'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-left'   => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'chevron-right'=> '<path d="m9 6 6 6-6 6"/>',
		'phone'        => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.69 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.33 1.85.56 2.81.69A2 2 0 0 1 22 16.92Z"/>',
		'mail'         => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/>',
		'check'        => '<path d="m20 6-11 11-5-5"/>',
		'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
		'menu'         => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'        => '<path d="M18 6 6 18M6 6l12 12"/>',
		'building'     => '<path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M16 9h2a2 2 0 0 1 2 2v10M2 21h20"/><path d="M8 7h4M8 11h4M8 15h4"/>',
		'wallet'       => '<path d="M20 12V8H6a2 2 0 0 1 0-4h12v4"/><path d="M4 6v12a2 2 0 0 0 2 2h14v-4"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
		'award'        => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/>',
		'shield'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
		'document'     => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
		'download'     => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5M12 15V3"/>',
		'send'         => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
		'alert'        => '<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/>',
		'info'         => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
		'sparkle'      => '<path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9Z"/><path d="M19 16l.9 2.1L22 19l-2.1.9L19 22l-.9-2.1L16 19l2.1-.9Z"/>',
		'linkedin'     => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4V8h4v1.5A6 6 0 0 1 16 8ZM6 9H2v12h4ZM4 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" fill="currentColor" stroke="none"/>',
		'instagram'    => '<rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
		'facebook'     => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/>',
		'youtube'      => '<path d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.5 12 5.5 12 5.5s-6 0-7.9.6A3 3 0 0 0 2 8.2 31 31 0 0 0 1.5 12 31 31 0 0 0 2 15.8a3 3 0 0 0 2.1 2.1c1.9.6 7.9.6 7.9.6s6 0 7.9-.6a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-3.8 31 31 0 0 0-.5-3.8Z"/><path d="m10 15 5-3-5-3Z"/>',
		'tiktok'       => '<path d="M16 3c.5 3 2.2 5 5 5.5V12c-2 0-3.8-.7-5-1.8V16a6 6 0 1 1-6-6c.3 0 .7 0 1 .1v3.4A2.6 2.6 0 1 0 13 16V3Z"/>',
		'whatsapp'     => '<path d="M3 21l1.7-5A9 9 0 1 1 8 19.3Z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5"/>',
		'quote'        => '<path d="M10 11H6a1 1 0 0 1-1-1V7a3 3 0 0 1 3-3M20 11h-4a1 1 0 0 1-1-1V7a3 3 0 0 1 3-3"/><path d="M10 11v4a5 5 0 0 1-5 5M20 11v4a5 5 0 0 1-5 5"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$classes = trim( 'icon ' . $class );
	$svg     = '<svg class="' . esc_attr( $classes ) . '" width="' . absint( $size ) . '" height="' . absint( $size ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';

	return $svg;
}

/**
 * Site logo, with a text fallback.
 *
 * @param string $variant light or dark.
 */
function fc_site_logo( $variant = 'dark' ) {
	$home  = home_url( '/' );
	$class = 'light' === $variant ? ' brand--light' : '';

	echo '<a class="brand' . esc_attr( $class ) . '" href="' . esc_url( $home ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'Beranda', 'fresh-consultant' ) ) . '">';

	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'custom-logo' ) );
	} else {
		echo '<span class="brand__logo" aria-hidden="true">';
		echo '<span class="brand__top">FRESH</span>';
		echo '<svg class="brand__swoosh" viewBox="0 0 120 12" fill="none" aria-hidden="true" focusable="false"><path d="M3 7.5C27 3.5 76 1.5 117 5.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/><path d="M10 11C39 7.5 78 6.5 108 8.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" opacity=".6"/></svg>';
		echo '<span class="brand__sub">consultant</span>';
		echo '</span>';
	}
	echo '</a>';
}

/**
 * URL of a page by slug.
 *
 * @param string $slug Page slug.
 * @param string $fallback Fallback path.
 * @return string
 */
function fc_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	if ( ! $fallback ) {
		$fallback = '/' . trim( $slug, '/' ) . '/';
	}
	return home_url( $fallback );
}

/**
 * Contact page URL.
 *
 * @return string
 */
function fc_contact_url() {
	return fc_page_url( 'kontak', '/kontak/' );
}

/**
 * Registration page URL.
 *
 * @param array $args Extra query arguments.
 * @return string
 */
function fc_registration_url( $args = array() ) {
	$page_id = (int) fc_option( 'registration_page' );
	$url     = '';

	if ( $page_id ) {
		$url = get_permalink( $page_id );
	}

	if ( ! $url ) {
		$url = fc_page_url( 'pendaftaran', '/pendaftaran/' );
	}

	if ( ! empty( $args ) ) {
		$url = add_query_arg( $args, $url );
	}

	return $url;
}

/**
 * Indonesian formatted date.
 *
 * @param string $value Date string.
 * @return string
 */
function fc_format_date( $value ) {
	if ( ! $value ) {
		return '';
	}

	$timestamp = strtotime( $value );
	if ( ! $timestamp ) {
		return $value;
	}

	$months = array(
		1  => 'Januari',
		2  => 'Februari',
		3  => 'Maret',
		4  => 'April',
		5  => 'Mei',
		6  => 'Juni',
		7  => 'Juli',
		8  => 'Agustus',
		9  => 'September',
		10 => 'Oktober',
		11 => 'November',
		12 => 'Desember',
	);

	return gmdate( 'j', $timestamp ) . ' ' . $months[ (int) gmdate( 'n', $timestamp ) ] . ' ' . gmdate( 'Y', $timestamp );
}

/**
 * Training metadata with defaults.
 *
 * @param int $post_id Post ID.
 * @return array
 */
function fc_training_meta( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	return array(
		'penyelenggara' => (string) get_post_meta( $post_id, '_fc_penyelenggara', true ),
		'tanggal_raw'   => (string) get_post_meta( $post_id, '_fc_tanggal', true ),
		'tanggal'       => fc_format_date( get_post_meta( $post_id, '_fc_tanggal', true ) ),
		'metode'        => (string) get_post_meta( $post_id, '_fc_metode', true ),
		'lokasi'        => (string) get_post_meta( $post_id, '_fc_lokasi', true ),
		'durasi'        => (string) get_post_meta( $post_id, '_fc_durasi', true ),
		'kuota'         => (string) get_post_meta( $post_id, '_fc_kuota', true ),
		'investasi'     => (string) get_post_meta( $post_id, '_fc_investasi', true ),
	);
}

/**
 * Training thumbnail URL with bundled fallback.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function fc_training_thumb_url( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$url     = get_the_post_thumbnail_url( $post_id, 'fc-card' );

	if ( ! $url ) {
		$url = FC_URI . '/assets/img/training.jpg';
	}

	return $url;
}

/**
 * Parse newline separated meta into an array.
 *
 * @param int    $post_id Post ID.
 * @param string $key Meta key without prefix.
 * @return array
 */
function fc_meta_lines( $post_id, $key ) {
	$raw = (string) get_post_meta( $post_id, '_fc_' . $key, true );
	if ( '' === trim( $raw ) ) {
		return array();
	}

	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	return array_values( array_filter( array_map( 'trim', $lines ) ) );
}

/**
 * Parse module meta: "Module title | item one; item two".
 *
 * @param int $post_id Post ID.
 * @return array
 */
function fc_training_modules( $post_id ) {
	$modules = array();

	foreach ( fc_meta_lines( $post_id, 'modul' ) as $line ) {
		$parts = explode( '|', $line, 2 );
		$title = trim( $parts[0] );
		$items = isset( $parts[1] ) ? array_map( 'trim', explode( ';', $parts[1] ) ) : array();

		if ( $title ) {
			$modules[] = array(
				'title' => $title,
				'items' => array_filter( $items ),
			);
		}
	}

	return $modules;
}

/**
 * Parse schedule meta: "Hari 1 | Tanggal | Waktu | Durasi".
 *
 * @param int $post_id Post ID.
 * @return array
 */
function fc_training_schedule( $post_id ) {
	$rows = array();

	foreach ( fc_meta_lines( $post_id, 'jadwal' ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		$rows[] = array(
			'tahap'  => isset( $parts[0] ) ? $parts[0] : '',
			'tanggal'=> isset( $parts[1] ) ? $parts[1] : '',
			'waktu'  => isset( $parts[2] ) ? $parts[2] : '',
			'durasi' => isset( $parts[3] ) ? $parts[3] : '',
		);
	}

	return $rows;
}

/**
 * Query training posts.
 *
 * @param string $tipe_slug Taxonomy slug, empty for all.
 * @param int    $limit Number of posts, -1 for all.
 * @return WP_Query
 */
function fc_training_query( $tipe_slug = '', $limit = -1 ) {
	$args = array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => $limit,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	);

	if ( $tipe_slug ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'tipe_pelatihan',
				'field'    => 'slug',
				'terms'    => $tipe_slug,
			),
		);
	}

	return new WP_Query( $args );
}

/**
 * Archive URL filtered by training type.
 *
 * @param string $slug Term slug.
 * @return string
 */
function fc_tipe_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'tipe_pelatihan' );
	if ( $term && ! is_wp_error( $term ) ) {
		return get_term_link( $term );
	}
	return get_post_type_archive_link( 'pelatihan' );
}

/**
 * Breadcrumbs.
 */
function fc_breadcrumbs() {
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'fresh-consultant' ) . '"><ol>';

	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Beranda', 'fresh-consultant' ) . '</a></li>';

	if ( is_singular( 'pelatihan' ) || is_post_type_archive( 'pelatihan' ) || is_tax( 'tipe_pelatihan' ) ) {
		echo '<li><a href="' . esc_url( get_post_type_archive_link( 'pelatihan' ) ) . '">' . esc_html__( 'Pelatihan', 'fresh-consultant' ) . '</a></li>';
	}

	if ( is_tax( 'tipe_pelatihan' ) ) {
		echo '<li aria-current="page">' . esc_html( single_term_title( '', false ) ) . '</li>';
	} elseif ( is_singular( 'pelatihan' ) ) {
		echo '<li aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_post_type_archive( 'pelatihan' ) ) {
		echo '<li aria-current="page">' . esc_html__( 'Semua Pelatihan', 'fresh-consultant' ) . '</li>';
	} elseif ( is_singular() ) {
		echo '<li aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_archive() ) {
		echo '<li aria-current="page">' . esc_html( get_the_archive_title() ) . '</li>';
	} elseif ( is_search() ) {
		echo '<li aria-current="page">' . esc_html__( 'Hasil Pencarian', 'fresh-consultant' ) . '</li>';
	} elseif ( is_404() ) {
		echo '<li aria-current="page">' . esc_html__( 'Tidak Ditemukan', 'fresh-consultant' ) . '</li>';
	}

	echo '</ol></nav>';
}

/**
 * Numbered pagination.
 */
function fc_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'prev_text' => fc_icon( 'arrow-left', 16 ) . '<span>' . esc_html__( 'Sebelumnya', 'fresh-consultant' ) . '</span>',
			'next_text' => '<span>' . esc_html__( 'Berikutnya', 'fresh-consultant' ) . '</span>' . fc_icon( 'arrow-right', 16 ),
		)
	);

	if ( empty( $links ) ) {
		return;
	}

	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Navigasi halaman', 'fresh-consultant' ) . '"><ul>';
	foreach ( $links as $link ) {
		echo '<li>' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Social profile links from the Customizer.
 */
function fc_social_links() {
	$networks = array(
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
	);

	echo '<ul class="socials" aria-label="' . esc_attr__( 'Media sosial', 'fresh-consultant' ) . '">';

	foreach ( $networks as $key => $label ) {
		$url = fc_option( $key );
		if ( ! $url ) {
			continue;
		}
		echo '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $label ) . '">' . fc_icon( $key, 18 ) . '</a></li>';
	}

	echo '</ul>';
}

/**
 * Price/investment text or a friendly fallback.
 *
 * @param string $value Raw value.
 * @return string
 */
function fc_price( $value ) {
	return $value ? $value : __( 'Hubungi kami', 'fresh-consultant' );
}

/**
 * Fallback primary menu when no menu is assigned yet.
 */
function fc_menu_fallback() {
	$items = array(
		array(
			'label' => __( 'Beranda', 'fresh-consultant' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => __( 'Pelatihan', 'fresh-consultant' ),
			'url'   => get_post_type_archive_link( 'pelatihan' ),
		),
		array(
			'label' => __( 'Tentang Kami', 'fresh-consultant' ),
			'url'   => fc_page_url( 'tentang-kami' ),
		),
		array(
			'label' => __( 'Artikel', 'fresh-consultant' ),
			'url'   => fc_page_url( 'artikel' ),
		),
		array(
			'label' => __( 'Kontak', 'fresh-consultant' ),
			'url'   => fc_page_url( 'kontak' ),
		),
	);

	echo '<ul class="menu">';
	foreach ( $items as $item ) {
		if ( ! $item['url'] ) {
			continue;
		}
		printf(
			'<li class="menu-item"><a href="%1$s">%2$s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Fallback footer menu.
 */
function fc_footer_menu_fallback() {
	$items = array(
		array(
			'label' => __( 'Beranda', 'fresh-consultant' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => __( 'Semua Pelatihan', 'fresh-consultant' ),
			'url'   => get_post_type_archive_link( 'pelatihan' ),
		),
		array(
			'label' => __( 'Pendaftaran', 'fresh-consultant' ),
			'url'   => fc_registration_url(),
		),
		array(
			'label' => __( 'Tentang Kami', 'fresh-consultant' ),
			'url'   => fc_page_url( 'tentang-kami' ),
		),
		array(
			'label' => __( 'Kontak', 'fresh-consultant' ),
			'url'   => fc_page_url( 'kontak' ),
		),
	);

	echo '<ul class="footer-menu">';
	foreach ( $items as $item ) {
		if ( ! $item['url'] ) {
			continue;
		}
		printf(
			'<li class="menu-item"><a href="%1$s">%2$s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}
