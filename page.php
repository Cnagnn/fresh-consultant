<?php
/**
 * Default page template.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'page-article' ); ?>>
		<section class="page-hero page-hero--simple">
			<div class="container">
				<?php fc_breadcrumbs(); ?>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="section section--page">
			<div class="container container--narrow">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="page-featured">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<div class="prose">
					<?php the_content(); ?>
					<?php wp_link_pages( array( 'before' => '<div class="page-links">' . esc_html__( 'Halaman:', 'fresh-consultant' ), 'after' => '</div>' ) ); ?>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_footer();
