<?php
/**
 * Generic archive.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="page-hero page-hero--simple">
	<div class="container">
		<?php fc_breadcrumbs(); ?>
		<p class="eyebrow"><?php esc_html_e( 'Arsip', 'fresh-consultant' ); ?></p>
		<h1 class="page-hero__title"><?php the_archive_title(); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="page-hero__lead"><?php the_archive_description(); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="section section--archive">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				?>
			</div>
			<?php fc_pagination(); ?>
		<?php else : ?>
			<div class="empty-state empty-state--boxed">
				<h2><?php esc_html_e( 'Belum ada konten', 'fresh-consultant' ); ?></h2>
				<p><?php esc_html_e( 'Silakan kembali lagi nanti.', 'fresh-consultant' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
