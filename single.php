<?php
/**
 * Single post template.
 *
 * @package Kejixiaoxin_Light_Tech
 */

get_header();
?>

<main id="primary" class="kx-entry kx-shell">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<article <?php post_class( 'kx-entry-card' ); ?>>
			<span class="kx-tag"><?php echo esc_html( kx_light_tech_first_category_name() ); ?></span>
			<h1 class="kx-entry-title"><?php the_title(); ?></h1>
			<div class="kx-entry-meta">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span> · </span>
				<span><?php the_author(); ?></span>
			</div>

			<div class="kx-entry-content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="page-links">',
						'after'  => '</div>',
					)
				);
				?>
			</div>
		</article>

		<nav class="kx-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'kejixiaoxin-light-tech' ); ?>">
			<div><?php previous_post_link( '%link', esc_html__( '上一篇', 'kejixiaoxin-light-tech' ) . '：%title' ); ?></div>
			<div><?php next_post_link( '%link', esc_html__( '下一篇', 'kejixiaoxin-light-tech' ) . '：%title' ); ?></div>
		</nav>
	<?php endwhile; ?>
</main>

<?php
get_footer();
