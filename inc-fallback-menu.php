<?php
/**
 * Fallback menu helper.
 *
 * @package Kejixiaoxin_Light_Tech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kx_light_tech_fallback_menu() {
	?>
	<ul class="kx-menu">
		<li><a href="<?php echo esc_url( home_url( '/category/ai/' ) ); ?>"><?php esc_html_e( 'AI 工具', 'kejixiaoxin-light-tech' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/category/workflow/' ) ); ?>"><?php esc_html_e( '效率方法', 'kejixiaoxin-light-tech' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/category/build/' ) ); ?>"><?php esc_html_e( '独立实践', 'kejixiaoxin-light-tech' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( '关于小鑫', 'kejixiaoxin-light-tech' ); ?></a></li>
	</ul>
	<?php
}
