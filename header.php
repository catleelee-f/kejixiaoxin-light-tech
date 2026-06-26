<?php
/**
 * Header template.
 *
 * @package Kejixiaoxin_Light_Tech
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="kx-page">
	<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'kejixiaoxin-light-tech' ); ?></a>
	<header class="kx-site-header kx-shell">
		<nav class="kx-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'kejixiaoxin-light-tech' ); ?>">
			<a class="kx-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="kx-brand-mark" aria-hidden="true">鑫</span>
				<?php endif; ?>
				<span><?php bloginfo( 'name' ); ?></span>
			</a>

			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'kx-menu',
					'fallback_cb'    => 'kx_light_tech_fallback_menu',
					'depth'          => 1,
				)
			);
			?>

			<a class="kx-nav-action" href="<?php echo esc_url( home_url( '/#latest' ) ); ?>">
				<?php esc_html_e( '最新文章', 'kejixiaoxin-light-tech' ); ?>
			</a>
		</nav>
	</header>
