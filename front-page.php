<?php
/**
 * Front page template.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$certification_query = fc_training_query( 'sertifikasi' );
$non_cert_query       = fc_training_query( 'non-sertifikasi' );
?>

<section class="hero">
	<img
		class="hero__bg"
		src="<?php echo esc_url( FC_URI . '/assets/img/hero.jpg' ); ?>"
		alt=""
		width="1920"
		height="1080"
		fetchpriority="high"
		decoding="async"
	>
	<span class="hero__overlay" aria-hidden="true"></span>

	<div class="container">
		<div class="hero__content">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
			<h1 class="hero__title"><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?></h1>
		</div>
	</div>
</section>

<div class="hero-search">
	<div class="container">
		<?php get_template_part( 'template-parts/search', 'pelatihan' ); ?>
	</div>
</div>

<section id="sertifikasi" class="section section--certification">
	<div class="container">
		<div class="section__head">
			<h2 class="section__title"><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></h2>
		</div>

		<?php if ( $certification_query->have_posts() ) : ?>
			<div id="sertifikasi-grid" class="card-grid" data-paginated="true" data-per-page="12">
				<?php
				$index = 0;
				while ( $certification_query->have_posts() ) :
					$certification_query->the_post();
					get_template_part(
						'template-parts/card',
						'pelatihan',
						array(
							'index' => $index,
						)
					);
					$index++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<div class="pill-pagination" data-pagination-target="sertifikasi-grid" aria-label="<?php esc_attr_e( 'Halaman pelatihan sertifikasi', 'fresh-consultant' ); ?>"></div>
		<?php else : ?>
			<p class="empty-state"><?php esc_html_e( 'Belum ada pelatihan sertifikasi yang dipublikasikan.', 'fresh-consultant' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section id="non-sertifikasi" class="section section--noncertification">
	<div class="noncert-decoration" aria-hidden="true">
		<svg viewBox="0 0 520 420" fill="none" focusable="false">
			<path d="M560 40C430 55 350 155 360 275c8 94 84 170 180 185" stroke="#cfdcf2" stroke-width="2"/>
			<path d="M560 90C450 110 390 190 400 285c8 78 70 140 150 155" stroke="#cfdcf2" stroke-width="2"/>
			<path d="M560 140c-86 18-132 82-125 155 6 61 54 110 118 125" stroke="#dbe5f6" stroke-width="2"/>
			<path d="M560 190c-62 14-95 61-90 114 4 45 38 81 84 94" stroke="#e3ebf8" stroke-width="2"/>
		</svg>
	</div>

	<div class="container">
		<div class="section__head">
			<h2 class="section__title"><?php esc_html_e( 'Non Sertifikasi', 'fresh-consultant' ); ?></h2>
		</div>

		<?php if ( $non_cert_query->have_posts() ) : ?>
			<div id="non-sertifikasi-grid" class="card-grid" data-paginated="true" data-per-page="12">
				<?php
				$index = 0;
				while ( $non_cert_query->have_posts() ) :
					$non_cert_query->the_post();
					get_template_part(
						'template-parts/card',
						'pelatihan',
						array(
							'index' => $index,
						)
					);
					$index++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<div class="pill-pagination" data-pagination-target="non-sertifikasi-grid" aria-label="<?php esc_attr_e( 'Halaman pelatihan non sertifikasi', 'fresh-consultant' ); ?>"></div>
		<?php else : ?>
			<p class="empty-state"><?php esc_html_e( 'Belum ada pelatihan non sertifikasi yang dipublikasikan.', 'fresh-consultant' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
