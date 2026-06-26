<?php
/**
 * Front page template.
 *
 * @package Kejixiaoxin_Light_Tech
 */

get_header();
?>

<main id="primary">
	<section class="kx-hero kx-shell">
		<div class="kx-hero-inner">
			<span class="kx-eyebrow"><?php esc_html_e( 'AI 时代的个人科技观察', 'kejixiaoxin-light-tech' ); ?></span>
			<h1 class="kx-hero-title"><?php bloginfo( 'name' ); ?></h1>
			<p class="kx-lead">
				<?php
				$description = get_bloginfo( 'description' );
				echo esc_html( $description ? $description : '记录 AI 工具、效率系统、个人 IP 和独立实践，把复杂技术拆成普通人能真正用起来的方法。' );
				?>
			</p>
			<div class="kx-hero-actions" aria-label="<?php esc_attr_e( 'Homepage actions', 'kejixiaoxin-light-tech' ); ?>">
				<a class="kx-button kx-button-primary" href="#latest"><?php esc_html_e( '进入内容库', 'kejixiaoxin-light-tech' ); ?></a>
				<a class="kx-button kx-button-secondary" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( '了解小鑫', 'kejixiaoxin-light-tech' ); ?></a>
			</div>

			<div class="kx-signal-row" aria-label="<?php esc_attr_e( 'Content directions', 'kejixiaoxin-light-tech' ); ?>">
				<article class="kx-signal">
					<strong><?php esc_html_e( 'AI 工具实测', 'kejixiaoxin-light-tech' ); ?></strong>
					<span><?php esc_html_e( '关注真实场景、成本、限制和替代方案。', 'kejixiaoxin-light-tech' ); ?></span>
				</article>
				<article class="kx-signal">
					<strong><?php esc_html_e( '效率工作流', 'kejixiaoxin-light-tech' ); ?></strong>
					<span><?php esc_html_e( '把碎片工具组合成能长期复用的系统。', 'kejixiaoxin-light-tech' ); ?></span>
				</article>
				<article class="kx-signal">
					<strong><?php esc_html_e( '独立项目记录', 'kejixiaoxin-light-tech' ); ?></strong>
					<span><?php esc_html_e( '从想法、搭建、上线到复盘，留下可复制路径。', 'kejixiaoxin-light-tech' ); ?></span>
				</article>
			</div>
		</div>
	</section>

	<section class="kx-content kx-shell" id="latest">
		<div class="kx-section-head">
			<h2><?php esc_html_e( '最近在写', 'kejixiaoxin-light-tech' ); ?></h2>
			<p><?php esc_html_e( '围绕 AI 应用、科技产品和个人生产力，做清楚、实用、有判断的内容入口。', 'kejixiaoxin-light-tech' ); ?></p>
		</div>

		<div class="kx-post-grid">
			<?php
			$latest_posts = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
				)
			);

			if ( $latest_posts->have_posts() ) :
				while ( $latest_posts->have_posts() ) :
					$latest_posts->the_post();
					?>
					<article <?php post_class( 'kx-post-card' ); ?>>
						<span class="kx-tag"><?php echo esc_html( kx_light_tech_first_category_name() ); ?></span>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( kx_light_tech_excerpt( 34 ) ); ?></p>
						<a class="kx-post-link" href="<?php the_permalink(); ?>"><?php esc_html_e( '阅读全文', 'kejixiaoxin-light-tech' ); ?></a>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<article class="kx-post-card">
					<span class="kx-tag"><?php esc_html_e( 'AI 深度', 'kejixiaoxin-light-tech' ); ?></span>
					<h3><?php esc_html_e( '把 AI 从新鲜感变成日常生产力', 'kejixiaoxin-light-tech' ); ?></h3>
					<p><?php esc_html_e( '发布第一篇文章后，这里会自动显示 WordPress 最新内容。', 'kejixiaoxin-light-tech' ); ?></p>
				</article>
				<?php
			endif;
			?>
		</div>
	</section>
</main>

<?php
get_footer();
