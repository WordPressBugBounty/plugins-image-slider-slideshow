<?php
/**
 * Sliders: post type, shortcode, block, preview. Sliders made before this version keep their own design.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sls_post_type() {
	register_post_type(
		'img_slider',
		array(
			'labels'              => array(
				'name'               => __( 'Sliders', 'image-slider-slideshow' ),
				'singular_name'      => __( 'Slider', 'image-slider-slideshow' ),
				'menu_name'          => SLS_PRO ? __( 'Slider Slideshow Pro', 'image-slider-slideshow' ) : __( 'Image Slider', 'image-slider-slideshow' ),
				'name_admin_bar'     => __( 'Slider', 'image-slider-slideshow' ),
				'all_items'          => __( 'All sliders', 'image-slider-slideshow' ),
				'add_new'            => __( 'Add slider', 'image-slider-slideshow' ),
				'add_new_item'       => __( 'New slider', 'image-slider-slideshow' ),
				'new_item'           => __( 'New slider', 'image-slider-slideshow' ),
				'edit_item'          => __( 'Edit slider', 'image-slider-slideshow' ),
				'search_items'       => __( 'Search sliders', 'image-slider-slideshow' ),
				'not_found'          => __( 'No sliders yet. Add your first one.', 'image-slider-slideshow' ),
				'not_found_in_trash' => __( 'No sliders in the trash.', 'image-slider-slideshow' ),
			),
			'supports'            => array( 'title' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-images-alt2',
			'show_in_nav_menus'   => false,
			'can_export'          => true,
			'has_archive'         => false,
			'exclude_from_search' => true,
			'rewrite'             => false,
			'show_in_rest'        => true,
		)
	);
}
add_action( 'init', 'sls_post_type' );

/** Settings of a slider. "old" means: made before the new designs, show it as it was. */
function sls_options( $id ) {
	$o = get_post_meta( $id, 'sls-settings', true );
	if ( is_array( $o ) ) {
		return sls_clean( $o );
	}
	return array( 'design' => 'old' );
}

/** Slides of a saved slider in the shape the designs need. */
function sls_from_saved( $images ) {
	$out = array();
	foreach ( is_array( $images ) ? $images : array() as $i ) {
		if ( ! is_array( $i ) || empty( $i['id'] ) ) {
			continue;
		}
		$get   = function ( $k ) use ( $i ) {
			return isset( $i[ $k ] ) && is_scalar( $i[ $k ] ) ? (string) $i[ $k ] : '';
		};
		$link  = $get( 'link' );
		$out[] = array(
			'id'    => absint( $i['id'] ),
			'alt'   => $get( 'alt' ),
			'title' => $get( 'title' ),
			'text'  => $get( 'description' ),
			'link'  => $link,
			'btn'   => isset( $i['btn'] ) ? $get( 'btn' ) : ( $link ? __( 'Read more', 'image-slider-slideshow' ) : '' ),
			'btn2'  => $get( 'btn2' ),
			'link2' => $get( 'link2' ),
			'new'   => empty( $i['target'] ) ? 0 : 1,
		);
	}
	return $out;
}

/** Show a slider by its number. */
function sls_show( $id, $atts = array() ) {
	$pre = apply_filters( 'sls_pre_render', '' );
	if ( $pre ) {
		return $pre;
	}
	$id   = absint( $id );
	$post = $id ? get_post( $id ) : null;
	if ( ! $post || 'img_slider' !== $post->post_type ) {
		// Very old shortcodes carry the number that was saved with the slider.
		$found = $id ? get_posts( array( 'post_type' => 'img_slider', 'post_status' => 'publish', 'numberposts' => 1, 'meta_query' => array( array( 'key' => 'slider-id', 'value' => $id ) ) ) ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		if ( ! $found ) {
			return current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'Slider not found.', 'image-slider-slideshow' ) . '</p>' : '';
		}
		$post = $found[0];
	}
	if ( 'publish' !== $post->post_status && ! current_user_can( 'edit_post', $post->ID ) ) {
		return '';
	}
	$o = sls_options( $post->ID );
	if ( 'old' === $o['design'] ) {
		return sls_old_shortcode()->img_slider_shortcode_handler( array( 'id' => $post->ID, 'align' => isset( $atts['align'] ) ? sanitize_html_class( $atts['align'] ) : '' ) );
	}
	return sls_render( sls_from_saved( get_post_meta( $post->ID, 'slider-images', true ) ), $o, $post->post_title );
}

function sls_shortcode( $atts ) {
	$atts = is_array( $atts ) ? $atts : array();
	return sls_show( isset( $atts['id'] ) ? $atts['id'] : 0, $atts );
}

/* ---- sliders made before the new designs ---- */

function sls_old_shortcode() {
	static $old = null;
	if ( null === $old ) {
		require_once IMG_SLIDER_INCLUDES . 'admin/class-img-slider-cpt-fields-helper.php';
		require_once IMG_SLIDER_INCLUDES . 'helper/class-img-slider-helper.php';
		require_once IMG_SLIDER_INCLUDES . 'libraries/class-gamajo-template-loader.php';
		require_once IMG_SLIDER_INCLUDES . 'libraries/class-img-slider-template-loader.php';
		require_once IMG_SLIDER_INCLUDES . 'public/class-img-slider-shortcode.php';
		$old = new Img_Slider_Shortcode();
	}
	return $old;
}

/** Is there any slider with an older design? Its files load only then. */
function sls_has_old() {
	$has = get_option( 'sls_has_old' );
	if ( false === $has ) {
		$ids = get_posts(
			array(
				'post_type'   => 'img_slider',
				'post_status' => array( 'publish', 'private', 'draft', 'future', 'pending' ),
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_query'  => array( array( 'key' => 'slider-images', 'compare' => 'EXISTS' ), array( 'key' => 'sls-settings', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			)
		);
		$has = $ids ? 'yes' : 'no';
		update_option( 'sls_has_old', $has );
	}
	return 'yes' === $has;
}
function sls_forget_old() {
	delete_option( 'sls_has_old' );
}
add_action( 'save_post_img_slider', 'sls_forget_old', 99 );
add_action( 'deleted_post', 'sls_forget_old' );

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( sls_has_old() ) {
			sls_old_shortcode()->img_slider_scripts();
		}
	}
);

/* ---- block ---- */

function sls_choices() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'img_slider', 'post_status' => 'publish', 'numberposts' => 300, 'orderby' => 'title', 'order' => 'ASC' ) ) as $p ) {
		/* translators: %d: number of the slider. */
		$out[ $p->ID ] = '' !== $p->post_title ? $p->post_title : sprintf( __( 'Slider %d', 'image-slider-slideshow' ), $p->ID );
	}
	return $out;
}

add_action(
	'init',
	function () {
		add_shortcode( 'img-slider', 'sls_shortcode' );
		add_shortcode( 'Img-Slider', 'sls_shortcode' );
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		wp_register_script( 'sls-block', SLS_URL . 'block.js', array( 'wp-blocks', 'wp-element', 'wp-i18n', 'wp-components', 'wp-block-editor', 'wp-server-side-render' ), SLS_VERSION, true );
		register_block_type(
			'slider-slideshow/slider',
			array(
				'api_version'     => 2,
				'editor_script'   => 'sls-block',
				'editor_style'    => 'sls-designs',
				'attributes'      => array( 'id' => array( 'type' => 'number', 'default' => 0 ), 'align' => array( 'type' => 'string', 'default' => '' ) ),
				'supports'        => array( 'align' => array( 'wide', 'full' ), 'html' => false ),
				'render_callback' => function ( $a ) {
					$id = isset( $a['id'] ) ? absint( $a['id'] ) : 0;
					if ( ! $id ) {
						return '';
					}
					$html = sls_show( $id );
					return ! empty( $a['align'] ) && in_array( $a['align'], array( 'wide', 'full' ), true ) ? '<div class="align' . $a['align'] . '">' . $html . '</div>' : $html;
				},
			)
		);
	}
);
add_action(
	'enqueue_block_editor_assets',
	function () {
		$list = array( array( 'value' => 0, 'label' => __( 'Pick a slider', 'image-slider-slideshow' ) ) );
		foreach ( sls_choices() as $id => $name ) {
			$list[] = array( 'value' => $id, 'label' => $name );
		}
		wp_localize_script( 'sls-block', 'slsBlock', array( 'list' => $list, 'add' => admin_url( 'post-new.php?post_type=img_slider' ), 'edit' => admin_url( 'post.php?action=edit&post=' ) ) );
	}
);

/* ---- Elementor ---- */

add_action(
	'elementor/widgets/register',
	function ( $widgets ) {
		require_once SLS_DIR . 'elementor.php';
		$widgets->register( new SLS_Elementor_Widget() );
	}
);

/* ---- preview for the editor ---- */

add_action(
	'template_redirect',
	function () {
		if ( ! isset( $_POST['sls_preview'], $_POST['sls_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sls_nonce'] ) ), 'sls_save' ) || ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		$id = absint( $_POST['sls_preview'] );
		if ( $id && ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$o = isset( $_POST['sls_o'] ) && is_array( $_POST['sls_o'] ) ? map_deep( wp_unslash( $_POST['sls_o'] ), 'sanitize_text_field' ) : array();
		add_filter( 'show_admin_bar', '__return_false' );
		nocache_headers();
		if ( isset( $o['design'] ) && 'old' === $o['design'] ) {
			sls_old_shortcode();
			$html = sls_show( $id );
		} else {
			$html = sls_render( sls_from_saved( sls_clean_slides( isset( $_POST['sls_slides'] ) ? wp_unslash( $_POST['sls_slides'] ) : '' ) ), $o ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned field by field in sls_clean_slides().
		}
		?>
<!DOCTYPE html><html <?php language_attributes(); ?>><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?><style>html,body{margin:0!important;padding:0!important;background:#fff!important;min-height:0!important}body::before,body::after{display:none!important}.sls-stagebox{max-width:1200px;margin:0 auto;padding:20px}</style></head><body><div class="sls-stagebox"><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where it is built. ?></div><?php wp_footer(); ?></body></html>
		<?php
		exit;
	},
	0
);

/** A plain "&" stays a plain "&" in the edit fields. Texts are checked again when they are shown. */
function sls_amp( $text ) {
	return preg_replace( '/&amp;(?!#?\w+;)/', '&', $text );
}

/** Slides from the editor, checked field by field. */
function sls_clean_slides( $json ) {
	$list = json_decode( (string) $json, true );
	$out  = array();
	foreach ( is_array( $list ) ? array_slice( $list, 0, 300 ) : array() as $s ) {
		if ( ! is_array( $s ) || empty( $s['id'] ) ) {
			continue;
		}
		$get   = function ( $k, $d = '' ) use ( $s ) {
			return isset( $s[ $k ] ) && is_scalar( $s[ $k ] ) ? (string) $s[ $k ] : $d;
		};
		$out[] = array(
			'id'          => absint( $s['id'] ),
			'alt'         => sanitize_text_field( $get( 'alt' ) ),
			'title'       => sls_amp( wp_kses( $get( 'title' ), array( 'br' => array(), 'em' => array(), 'strong' => array(), 'b' => array(), 'i' => array(), 'span' => array( 'style' => array(), 'class' => array() ), 'a' => array( 'href' => array(), 'target' => array() ) ) ) ),
			'description' => sls_amp( wp_kses_post( $get( 'description' ) ) ),
			'halign'      => in_array( $get( 'halign' ), array( 'left', 'right', 'center' ), true ) ? $get( 'halign' ) : 'center',
			'valign'      => in_array( $get( 'valign' ), array( 'top', 'bottom', 'middle' ), true ) ? $get( 'valign' ) : 'middle',
			'link'        => esc_url_raw( $get( 'link' ) ),
			'target'      => absint( $get( 'target', '0' ) ),
			'width'       => absint( $get( 'width', '2' ) ),
			'height'      => absint( $get( 'height', '2' ) ),
			'btn'         => sanitize_text_field( $get( 'btn' ) ),
			'btn2'        => sanitize_text_field( $get( 'btn2' ) ),
			'link2'       => esc_url_raw( $get( 'link2' ) ),
		);
	}
	return $out;
}
