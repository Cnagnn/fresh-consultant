<?php
/**
 * Single post.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$categories = get_the_category();
	$category   = $categories ? $categories[0] : null;
	?>
	<article <?php post_class( 'single-post' ); ?>>
		<section class="page-hero page-hero--article">
			<div class="container container--narrow">
				<?php fc_breadcrumbs(); ?>
				<?php if ( $category ) : ?>
					<span class="post-card__category"><?php echo esc_html( $category->name ); ?></span>
				<?php endif; ?>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
				<div class="article-meta">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( fc_format_date( get_the_date( 'Y-m-d' ) ) ); ?></time>
					<span aria-hidden="true">•</span>
					<span><?php echo esc_html( get_the_author() ); ?></span>
				</div>
			</div>
		</section>

		<section class="section section--article">
			<div class="container container--narrow">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="article-featured">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<div class="prose">
					<?php the_content(); ?>
					<?php wp_link_pages( array( 'before' => '<div class="page-links">' . esc_html__( 'Halaman:', 'fresh-consultant' ), 'after' => '</div>' ) ); ?>
				</div>

				<?php if ( comments_open() || get_comments_number() ) : ?>
					<div class="comments-area">
						<?php comments_template(); ?>
					</div>
				<?php endif; ?>

				<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Navigasi artikel', 'fresh-consultant' ); ?>">
					<div class="post-navigation__prev"><?php previous_post_link( '%link', fc_icon( 'arrow-left', 15 ) . '<span>%title</span>' ); ?></div>
					<div class="post-navigation__next"><?php next_post_link( '%link', '<span>%title</span>' . fc_icon( 'arrow-right', 15 ) ); ?></div>
				</nav>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_footer();
