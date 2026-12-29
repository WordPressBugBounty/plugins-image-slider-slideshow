<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$classes = apply_filters( 'img_slider_extra_classes', 'img-slider image-slider', $data->settings );
$items_attributes = apply_filters( 'img_slider_items_attributes', array(),$data->settings );

?>




<div id="<?php echo esc_attr($data->gallery_id) ?>" class="<?php echo esc_attr($classes); ?> <?php echo ( $data->settings['align'] != '' ) ? esc_attr( 'align' . $data->settings['align'] ) : ''; ?>" style="margin: 50px auto;" data-config="<?php echo esc_attr( wp_json_encode( $data->js_config ) ) ?>">

<?php


// Only designs that ship with the plugin can be loaded.
$layout = in_array( $data->settings['designName'], Img_Slider_WP_CPT_Fields_Helper::get_designs(), true ) ? $data->settings['designName'] : 'Boxed_Slider';

require __DIR__ . '/design/' . $layout . '/index.php';

?>
</div>





	

