<?php
/**
 * Main index template.
 *
 * @package Kejixiaoxin_Light_Tech
 */

get_header();
?>

<main id="primary" class="kx-archive kx-shell">
	<h1 class="kx-archive-title">
		<?php
		if ( is_home() && ! is_front_page() ) {
			single_post_title();
		} elseif ( is_archive() ) {
			the_archive_title();
		} elseif ( is_search() ) {
			printf(
				/* translators: %s: search query. */
				esc_html__( '搜索：%s', 'kejixiaoxin-light-tech' ),
				esc_html( get_search_query() )
			);
		} else {
			esc_html_e( '文章', 'kejixiaoxin-light-tech' );
		}
		?>
	</h1>

	<div class="kx-archive-list">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article <?php post_class( 'kx-card kx-archive-item' ); ?>>
					<span class="kx-tag"><?php echo esc_html( kx_light_tech_first_category_name() ); ?></span>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( kx_light_tech_excerpt( 56 ) ); ?></p>
					<a class="kx-post-link" href="<?php the_permalink(); ?>"><?php esc_html_e( '阅读全文', 'kejixiaoxin-light-tech' ); ?></a>
				</article>
			<?php endwhile; ?>

			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<article class="kx-card kx-archive-item">
				<h2><?php esc_html_e( '暂无内容', 'kejixiaoxin-light-tech' ); ?></h2>
				<p><?php esc_html_e( '这里还没有可显示的文章。', 'kejixiaoxin-light-tech' ); ?></p>
			</article>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
