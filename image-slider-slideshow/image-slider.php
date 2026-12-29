<?php
/*
Plugin Name: Image Slider Slideshow
Plugin URI: https://wordpress.org/plugins/image-slider-slideshow/
Description: Modern photo sliders and carousels. Pick a design, add your photos and show the slider with the block, the Elementor widget or a shortcode.
Author: wptexture
Author URI: https://testerwp.com/
Version: 3.0.0
Requires at least: 5.6
Requires PHP: 7.2
Text Domain: image-slider-slideshow
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( defined( 'SLS_VERSION' ) || defined( 'IMG_SLIDER_DIR' ) ) {
	return; // The Pro version or another copy is running.
}

define( 'SLS_VERSION', '3.0.0' );
define( 'SLS_PRO', false );
define( 'SLS_DIR', plugin_dir_path( __FILE__ ) . 'slider/' );
define( 'SLS_URL', plugin_dir_url( __FILE__ ) . 'slider/' );
define( 'SLIDER_SLIDESHOW_PLUGIN_UPGRADE', 'https://testerwp.com/product/image-slider-slideshow-pro/' );

// Used by sliders that keep an older design.
define( 'IMG_SLIDER_CURRENT_VERSION', SLS_VERSION );
define( 'IMG_SLIDER_NAME', 'img_slider' );
define( 'IMG_SLIDER_DIR', plugin_dir_path( __FILE__ ) );
define( 'IMG_SLIDER_URL', plugin_dir_url( __FILE__ ) );
define( 'IMG_SLIDER_INCLUDES', IMG_SLIDER_DIR . 'includes/' );
define( 'IMG_SLIDER_ADMIN', IMG_SLIDER_INCLUDES . 'admin/' );
define( 'IMG_SLIDER_LIBRARIES', IMG_SLIDER_INCLUDES . 'libraries/' );
define( 'IMG_SLIDER_ASSETS', IMG_SLIDER_URL . 'assets/' );
define( 'IMG_SLIDER_JS', IMG_SLIDER_URL . 'assets/js/' );
define( 'IMG_SLIDER_IMAGES', IMG_SLIDER_URL . 'assets/images/' );
define( 'IMG_SLIDER_RESOURCES', IMG_SLIDER_URL . 'assets/resources/' );
add_image_size( 'rpg_image_slider', 1920, 800, true );
add_image_size( 'rpg_image_thumbnail', 900, 500, true );

require_once SLS_DIR . 'designs.php';
require_once SLS_DIR . 'core.php';
if ( is_admin() ) {
	require_once SLS_DIR . 'editor.php';
}

register_activation_hook( __FILE__, 'sls_activate' );
function sls_activate() {
	update_option( 'img-slider-v', SLS_VERSION );
	update_option( 'img-slider-type', 'FREE' );
	delete_option( 'sls_has_old' );
}
