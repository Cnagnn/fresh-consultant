<?php
/**
 * One-click demo content for the theme.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Import demo content when the theme is activated for the first time.
 */
function fc_after_switch_theme() {
	if ( ! get_option( 'fc_demo_imported' ) ) {
		fc_import_demo_content();
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_after_switch_theme' );

/**
 * Create a page if it does not exist.
 *
 * @param string $slug Slug.
 * @param string $title Title.
 * @param string $content Content.
 * @param int    $parent Parent ID.
 * @return int
 */
function fc_demo_page( $slug, $title, $content = '', $parent = 0 ) {
	$existing = get_page_by_path( $slug );

	if ( $existing instanceof WP_Post ) {
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
			'post_parent'  => $parent,
		)
	);

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}

/**
 * Import pages, trainings, menus, and demo posts.
 *
 * @return array Import summary.
 */
function fc_import_demo_content() {
	$summary = array(
		'pages'     => 0,
		'trainings' => 0,
		'posts'     => 0,
		'menus'     => 0,
	);

	$phone   = fc_option( 'phone' );
	$email   = fc_option( 'email' );
	$address = fc_option( 'address' );

	$home_id = fc_demo_page( 'beranda', __( 'Beranda', 'fresh-consultant' ) );
	$about_id = fc_demo_page(
		'tentang-kami',
		__( 'Tentang Kami', 'fresh-consultant' ),
		'<!-- wp:paragraph {"fontSize":"large"} --><p class="has-large-font-size">FRESH Consultant membantu perusahaan membangun tenaga kerja yang kompeten, aman, dan siap menghadapi tantangan industri.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Mitra pelatihan dan sertifikasi K3</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Kami menghubungkan kebutuhan organisasi dengan program pelatihan yang tepat: dari sertifikasi K3 umum dan konstruksi, hingga pengembangan kompetensi teknis, audit SMK3, dan pelatihan keselamatan kerja lainnya.</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Tim kami mendampingi setiap tahap—mulai dari pemetaan kebutuhan, pelaksanaan pelatihan, hingga penerbitan sertifikat dan pendampingan pasca pelatihan.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Mengapa memilih kami?</h2><!-- /wp:heading -->' .
		'<!-- wp:list --><ul><li>Program sesuai standar Kemnaker RI, BNSP, dan LSP.</li><li>Instruktur berpengalaman di bidang K3 dan konstruksi.</li><li>Pendampingan administrasi dan konsultasi pasca pelatihan.</li><li>Pelaksanaan di Yogyakarta maupun di lokasi perusahaan.</li></ul><!-- /wp:list -->'
	);
	$contact_id = fc_demo_page(
		'kontak',
		__( 'Kontak', 'fresh-consultant' ),
		'<!-- wp:paragraph {"fontSize":"large"} --><p class="has-large-font-size">Diskusikan kebutuhan pelatihan tim Anda dengan kami.</p><!-- /wp:paragraph -->' .
		'<div class="contact-cards">' .
		'<div class="contact-card"><h3>Alamat</h3><p>' . esc_html( $address ) . '</p></div>' .
		'<div class="contact-card"><h3>Telepon</h3><p><a href="tel:' . esc_attr( preg_replace( '/\D/', '', fc_option( 'phone_link' ) ) ) . '">' . esc_html( $phone ) . '</a></p></div>' .
		'<div class="contact-card"><h3>Email</h3><p><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></p></div>' .
		'<div class="contact-card"><h3>Jam Layanan</h3><p>Senin–Jumat, 08.00–17.00 WIB</p></div>' .
		'</div>' .
		'<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-fill"} --><div class="wp-block-button is-style-fill"><a class="wp-block-button__link wp-element-button" href="' . esc_url( fc_registration_url() ) . '">Ajukan Kebutuhan Pelatihan</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
	);
	$registration_id = fc_demo_page( 'pendaftaran', __( 'Pendaftaran Pelatihan', 'fresh-consultant' ) );
	$blog_id         = fc_demo_page( 'artikel', __( 'Artikel', 'fresh-consultant' ) );
	$activity_id     = fc_demo_page( 'aktivitas', __( 'Aktivitas', 'fresh-consultant' ) );

	if ( $registration_id ) {
		update_post_meta( $registration_id, '_wp_page_template', 'page-pendaftaran.php' );
		set_theme_mod( 'fc_registration_page', $registration_id );
	}

	$summary['pages'] = count( array_filter( array( $home_id, $about_id, $contact_id, $registration_id, $blog_id, $activity_id ) ) );

	if ( $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $blog_id ) {
		update_option( 'page_for_posts', $blog_id );
	}

	if ( 'FRESH Consultant' !== get_option( 'blogname' ) && in_array( get_option( 'blogname' ), array( 'My WordPress', 'WordPress', 'My Blog' ), true ) ) {
		update_option( 'blogname', 'FRESH Consultant' );
		update_option( 'blogdescription', __( 'Pelatihan & Sertifikasi K3', 'fresh-consultant' ) );
	}

	/* Types */
	foreach ( array( 'Sertifikasi', 'Non Sertifikasi' ) as $type ) {
		if ( ! term_exists( $type, 'tipe_pelatihan' ) ) {
			wp_insert_term( $type, 'tipe_pelatihan' );
		}
	}

	/* Trainings */
	$existing_trainings = get_posts(
		array(
			'post_type'      => 'pelatihan',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing_trainings ) ) {
		$courses = array(
			'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi KEMNAKER RI',
			'Pelatihan Ahli K3 Umum',
			'Pelatihan Ahli K3 Konstruksi',
			'Pelatihan Teknisi K3 Listrik',
			'Pelatihan Bekerja di Ketinggian',
			'Pelatihan Pengawas K3 Migas',
			'Pelatihan Auditor SMK3',
			'Pelatihan Ahli K3 Kebakaran',
			'Pelatihan Operator Forklift',
			'Pelatihan Scaffolding',
			'Pelatihan First Aid & CPR',
			'Pelatihan ISO 45001',
			'Pelatihan Safety Driving',
		);

		$locations   = array( 'Yogyakarta', 'Jakarta', 'Bandung', 'Surabaya', 'Semarang' );
		$organizers  = array( 'Kemnaker RI', 'BNSP', 'LSP Konstruksi' );
		$methods     = array( 'Offline', 'Online', 'Hybrid' );
		$durations   = array( '2 Hari', '3 Hari', '5 Hari' );
		$investments = array( 'Rp 2.750.000', 'Rp 3.500.000', 'Rp 4.250.000', 'Rp 5.000.000' );

		$modules = array(
			'Dasar Keselamatan dan Kesehatan Kerja|Kebijakan K3;Identifikasi bahaya dan penilaian risiko;Peraturan perundang-undangan K3',
			'Penerapan K3 di Tempat Kerja|Inspeksi K3;Alat pelindung diri;Prosedur tanggap darurat',
			'Evaluasi dan Pelaporan|Audit internal K3;Investigasi kecelakaan;Rencana perbaikan berkelanjutan',
		);

		$requirements = array(
			'Pendidikan minimal SMA/SMK sederajat',
			'Sehat jasmani dan rohani',
			'Fotokopi KTP',
			'Fotokopi ijazah terakhir',
			'Pasfoto 3×4 latar merah (2 lembar)',
		);

		$facilities = array(
			'Sertifikat resmi',
			'Modul dan materi pelatihan',
			'Alat tulis',
			'Makan siang dan coffee break',
			'Konsultasi pasca pelatihan',
		);

		$teaching_methods = array(
			'Presentasi interaktif',
			'Diskusi kelompok',
			'Studi kasus',
			'Simulasi dan praktik',
			'Evaluasi akhir',
		);

		$types = array( 'Sertifikasi', 'Non Sertifikasi' );
		$index = 0;

		foreach ( $types as $type ) {
			for ( $i = 0; $i < 24; $i++ ) {
				$course = $courses[ ( $i + $index ) % count( $courses ) ];
				$date   = gmdate( 'Y-m-d', strtotime( '2026-12-14 +' . ( $i * 9 ) . ' days' ) );

				$content = '<p>Program ' . esc_html( $course ) . ' dirancang untuk membekali peserta dengan pengetahuan dan keterampilan praktis dalam menerapkan sistem keselamatan dan kesehatan kerja di lingkungan kerja.</p>' .
					'<h2>Apa yang akan Anda pelajari?</h2>' .
					'<p>Peserta akan mempelajari kerangka regulasi K3, identifikasi bahaya, pengendalian risiko, serta penyusunan laporan dan evaluasi program keselamatan. Materi disampaikan melalui presentasi, studi kasus, dan simulasi yang relevan dengan kebutuhan industri.</p>' .
					'<h2>Untuk siapa pelatihan ini?</h2>' .
					'<p>Pelatihan ini cocok untuk profesional K3, pengawas lapangan, teknisi, dan perwakilan manajemen yang bertanggung jawab menjaga keselamatan operasional.</p>';

				$id = wp_insert_post(
					array(
						'post_type'    => 'pelatihan',
						'post_status'  => 'publish',
						'post_title'   => $course,
						'post_content' => $content,
						'post_excerpt' => 'Pelatihan ' . $course . ' bersama instruktur berpengalaman, lengkap dengan sertifikat dan pendampingan pasca pelatihan.',
						'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '2026-11-01 +' . $i . ' days' ) ),
					)
				);

				if ( ! is_wp_error( $id ) ) {
					wp_set_object_terms( $id, $type, 'tipe_pelatihan' );

					$schedule = array(
						'Hari 1|' . fc_format_date( $date ) . '|08.00 – 16.00|8 jam',
						'Hari 2|' . fc_format_date( gmdate( 'Y-m-d', strtotime( $date . ' +1 day' ) ) ) . '|08.00 – 16.00|8 jam',
						'Hari 3|' . fc_format_date( gmdate( 'Y-m-d', strtotime( $date . ' +2 day' ) ) ) . '|08.00 – 15.00|7 jam',
					);

					$meta = array(
						'_fc_penyelenggara' => $organizers[ $i % count( $organizers ) ],
						'_fc_tanggal'       => $date,
						'_fc_metode'        => $methods[ ( $i + $index ) % count( $methods ) ],
						'_fc_lokasi'        => $locations[ $i % count( $locations ) ],
						'_fc_durasi'        => $durations[ $i % count( $durations ) ],
						'_fc_kuota'         => (string) ( 20 + ( $i % 3 ) * 5 ),
						'_fc_investasi'     => $investments[ $i % count( $investments ) ],
						'_fc_modul'         => implode( "\n", $modules ),
						'_fc_persyaratan'   => implode( "\n", $requirements ),
						'_fc_fasilitas'     => implode( "\n", $facilities ),
						'_fc_metode_ajar'   => implode( "\n", $teaching_methods ),
						'_fc_jadwal'        => implode( "\n", $schedule ),
						'_fc_ringkasan'     => 'Tingkatkan kompetensi ' . strtolower( $course ) . ' dengan kurikulum yang selaras dengan kebutuhan industri dan standar sertifikasi nasional.',
					);

					foreach ( $meta as $key => $value ) {
						update_post_meta( $id, $key, $value );
					}

					update_post_meta( $id, '_fc_demo', '1' );
					$summary['trainings']++;
				}
			}
			$index++;
		}
	}

	/* Blog posts */
	$existing_posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'any',
			'posts_per_page' => 5,
			'fields'         => 'ids',
		)
	);

	$has_real_posts = false;
	foreach ( $existing_posts as $existing_post_id ) {
		$existing_post = get_post( $existing_post_id );
		if ( $existing_post && false === strpos( $existing_post->post_content, 'Welcome to WordPress' ) ) {
			$has_real_posts = true;
			break;
		}
	}

	if ( ! $has_real_posts ) {
		$article_category = term_exists( 'Artikel', 'category' ) ? term_exists( 'Artikel', 'category' ) : wp_insert_term( 'Artikel', 'category' );
		$activity_category = term_exists( 'Aktivitas', 'category' ) ? term_exists( 'Aktivitas', 'category' ) : wp_insert_term( 'Aktivitas', 'category' );

		$article_cat_id  = is_array( $article_category ) ? (int) $article_category['term_id'] : 1;
		$activity_cat_id = is_array( $activity_category ) ? (int) $activity_category['term_id'] : 1;

		$posts = array(
			array(
				'title'   => '5 Langkah Membangun Budaya Keselamatan Kerja',
				'cat'     => $article_cat_id,
				'date'    => '2026-10-21 09:00:00',
				'content' => '<p>Budaya keselamatan bukan sekadar prosedur tertulis. Budaya ini tumbuh ketika setiap orang merasa bertanggung jawab atas keselamatan dirinya dan rekan kerja.</p><p>Mulai dari komitmen manajemen, identifikasi bahaya yang konsisten, pelatihan berkala, komunikasi dua arah, hingga evaluasi program secara rutin. Lima langkah ini menjadi fondasi yang kuat untuk menurunkan risiko kecelakaan kerja.</p>',
			),
			array(
				'title'   => 'Memilih Pelatihan K3 yang Tepat untuk Tim Anda',
				'cat'     => $article_cat_id,
				'date'    => '2026-11-02 09:00:00',
				'content' => '<p>Kebutuhan pelatihan setiap tim berbeda. Tim konstruksi membutuhkan pemahaman bekerja di ketinggian dan scaffolding, sementara tim manufaktur perlu fokus pada mesin, listrik, dan bahan kimia.</p><p>Petakan risiko pekerjaan terlebih dahulu, lalu sesuaikan program dengan tingkat kompetensi peserta. Sertifikasi resmi akan membantu memastikan standar yang dipenuhi dapat dipertanggungjawabkan.</p>',
			),
			array(
				'title'   => 'Apa Itu SMK3 dan Mengapa Penting?',
				'cat'     => $activity_cat_id,
				'date'    => '2026-11-18 09:00:00',
				'content' => '<p>Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) membantu organisasi mengelola risiko secara sistematis, mulai dari penetapan kebijakan hingga audit dan perbaikan berkelanjutan.</p><p>Penerapan SMK3 yang konsisten tidak hanya mengurangi kecelakaan kerja, tetapi juga meningkatkan efisiensi operasional dan kepercayaan mitra bisnis.</p>',
			),
			array(
				'title'   => 'Kegiatan Pelatihan K3 di Yogyakarta',
				'cat'     => $activity_cat_id,
				'date'    => '2026-11-25 09:00:00',
				'content' => '<p>FRESH Consultant kembali menyelenggarakan pelatihan K3 dengan peserta dari berbagai sektor industri. Kegiatan mencakup sesi teori, diskusi kasus, dan praktik penggunaan alat pelindung diri.</p><p>Terima kasih kepada seluruh peserta dan instruktur yang telah berbagi pengalaman. Sampai jumpa di program berikutnya.</p>',
			),
		);

		foreach ( $posts as $post ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_title'   => $post['title'],
					'post_content' => $post['content'],
					'post_date'    => $post['date'],
					'post_category' => array( $post['cat'] ),
				)
			);
			if ( ! is_wp_error( $id ) ) {
				$summary['posts']++;
			}
		}
	}

	/* Remove the default starter post so the demo blog looks intentional. */
	$hello_world = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello_world instanceof WP_Post && false !== strpos( $hello_world->post_content, 'Welcome to WordPress' ) ) {
		wp_trash_post( $hello_world->ID );
	}

	/* Menus */
	$primary_menu = wp_get_nav_menu_object( 'Menu Utama' );
	if ( ! $primary_menu ) {
		$menu_id = wp_create_nav_menu( 'Menu Utama' );

		$home_item = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => __( 'Beranda', 'fresh-consultant' ),
				'menu-item-url'    => home_url( '/' ),
				'menu-item-status' => 'publish',
			)
		);

		if ( $about_id ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => __( 'Tentang Kami', 'fresh-consultant' ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $about_id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		$training_parent = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => __( 'Pelatihan', 'fresh-consultant' ),
				'menu-item-url'    => get_post_type_archive_link( 'pelatihan' ),
				'menu-item-status' => 'publish',
			)
		);

		foreach ( array( 'Sertifikasi', 'Non Sertifikasi' ) as $type ) {
			$term = get_term_by( 'name', $type, 'tipe_pelatihan' );
			if ( $term ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $type,
						'menu-item-object'    => 'tipe_pelatihan',
						'menu-item-object-id' => $term->term_id,
						'menu-item-type'      => 'taxonomy',
						'menu-item-parent-id' => $training_parent,
						'menu-item-status'    => 'publish',
					)
				);
			}
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => __( 'Artikel', 'fresh-consultant' ),
				'menu-item-url'    => $blog_id ? get_permalink( $blog_id ) : home_url( '/artikel/' ),
				'menu-item-status' => 'publish',
			)
		);

		$activity_term = get_term_by( 'name', 'Aktivitas', 'category' );
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => __( 'Aktivitas', 'fresh-consultant' ),
				'menu-item-url'    => $activity_term && ! is_wp_error( $activity_term ) ? get_term_link( $activity_term ) : home_url( '/aktivitas/' ),
				'menu-item-status' => 'publish',
			)
		);

		if ( $contact_id ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => __( 'Kontak', 'fresh-consultant' ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $contact_id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
		$summary['menus']++;
	}

	$footer_menu = wp_get_nav_menu_object( 'Menu Footer' );
	if ( ! $footer_menu ) {
		$footer_id = wp_create_nav_menu( 'Menu Footer' );

		$footer_links = array(
			__( 'Beranda', 'fresh-consultant' )     => home_url( '/' ),
			__( 'Tentang Kami', 'fresh-consultant' )=> $about_id ? get_permalink( $about_id ) : home_url( '/tentang-kami/' ),
			__( 'Kontak', 'fresh-consultant' )      => $contact_id ? get_permalink( $contact_id ) : home_url( '/kontak/' ),
			__( 'Artikel', 'fresh-consultant' )     => $blog_id ? get_permalink( $blog_id ) : home_url( '/artikel/' ),
			__( 'Aktivitas', 'fresh-consultant' )   => $activity_id ? get_permalink( $activity_id ) : home_url( '/aktivitas/' ),
		);

		foreach ( $footer_links as $label => $url ) {
			wp_update_nav_menu_item(
				$footer_id,
				0,
				array(
					'menu-item-title'  => $label,
					'menu-item-url'    => $url,
					'menu-item-status' => 'publish',
				)
			);
		}

		$locations           = get_theme_mod( 'nav_menu_locations', array() );
		$locations['footer'] = $footer_id;
		set_theme_mod( 'nav_menu_locations', $locations );
		$summary['menus']++;
	}

	update_option( 'fc_demo_imported', time() );

	return $summary;
}

/**
 * Add an admin page for importing demo content.
 */
function fc_demo_admin_page() {
	add_theme_page(
		__( 'Demo Fresh Consultant', 'fresh-consultant' ),
		__( 'Demo FRESH', 'fresh-consultant' ),
		'edit_theme_options',
		'fc-demo',
		'fc_render_demo_page'
	);
}
add_action( 'admin_menu', 'fc_demo_admin_page' );

/**
 * Render the demo import page.
 */
function fc_render_demo_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$imported = get_option( 'fc_demo_imported' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Demo FRESH Consultant', 'fresh-consultant' ); ?></h1>
		<p><?php esc_html_e( 'Tema membuat halaman contoh, 48 pelatihan, menu, dan artikel agar tampilan langsung siap dilihat. Konten hanya dibuat sekali dan tidak menimpa konten Anda.', 'fresh-consultant' ); ?></p>

		<?php if ( $imported ) : ?>
			<div class="notice notice-success inline"><p>
				<?php
				printf(
					/* translators: %s: formatted date. */
					esc_html__( 'Demo sudah diimpor pada %s.', 'fresh-consultant' ),
					esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $imported ) )
				);
				?>
			</p></div>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Lihat Beranda', 'fresh-consultant' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=pelatihan' ) ); ?>"><?php esc_html_e( 'Kelola Pelatihan', 'fresh-consultant' ); ?></a>
			</p>
		<?php else : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fc_import_demo">
				<?php wp_nonce_field( 'fc_import_demo', 'fc_demo_nonce' ); ?>
				<?php submit_button( __( 'Impor Konten Demo', 'fresh-consultant' ) ); ?>
			</form>
		<?php endif; ?>

		<hr>
		<h2><?php esc_html_e( 'Langkah berikutnya', 'fresh-consultant' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'Atur nama perusahaan, alamat, telepon, email, dan media sosial di Appearance → Customize → Fresh Consultant — Kontak & Footer.', 'fresh-consultant' ); ?></li>
			<li><?php esc_html_e( 'Ganti gambar hero dan foto pelatihan di assets/img/ atau melalui gambar unggulan masing-masing pelatihan.', 'fresh-consultant' ); ?></li>
			<li><?php esc_html_e( 'Periksa menu di Appearance → Menus, lalu sesuaikan dengan navigasi Anda.', 'fresh-consultant' ); ?></li>
		</ol>
	</div>
	<?php
}

/**
 * Handle the demo import button.
 */
function fc_handle_demo_import() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan tindakan ini.', 'fresh-consultant' ) );
	}
	check_admin_referer( 'fc_import_demo', 'fc_demo_nonce' );

	fc_import_demo_content();
	flush_rewrite_rules();

	wp_safe_redirect( add_query_arg( 'page', 'fc-demo', admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_post_fc_import_demo', 'fc_handle_demo_import' );
