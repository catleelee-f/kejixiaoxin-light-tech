<?php
/**
 * Page template.
 *
 * @package Kejixiaoxin_Light_Tech
 */

get_header();
?>

<main id="primary" class="kx-entry kx-shell">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<article <?php post_class( 'kx-entry-card' ); ?>>
			<h1 class="kx-entry-title"><?php the_title(); ?></h1>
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
	<?php endwhile; ?>
</main>

<?php
get_footer();
