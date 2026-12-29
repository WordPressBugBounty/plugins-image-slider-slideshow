<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$iss_set   = $data->settings;
$iss_uid   = wp_unique_id( 'iss-' );
$iss_split = true;
$iss_text  = function ( $size, $color, $bg ) use ( $iss_set ) {
	return 'font-size:' . absint( $size ) . 'px;font-family:' . $iss_set['font_family'] . ', sans-serif;' . ( $color ? 'color:' . $color . ';' : '' ) . ( $bg ? 'background-color:' . $bg . ';' : '' );
};
$iss_vars  = '--iss-panel:' . ( $iss_set['sliderColor'] ? $iss_set['sliderColor'] : '#15171c' ) . ';--iss-ctl:' . $iss_set['controlsColor'] . ';--iss-ctl-hover:' . $iss_set['controlsColorOnHover'] . ';--iss-ctl-bg-hover:' . $iss_set['controlsBgColorOnHover'] . ';';
?>
<div id="<?php echo esc_attr( $iss_uid ); ?>" class="swiper-container iss iss-<?php echo $iss_split ? 'split' : 'modern'; ?>" style="<?php echo esc_attr( $iss_vars ); ?>">
	<div class="swiper-wrapper">
		<?php
		foreach ( $data->images as $image ) :
			$url = wp_get_attachment_image_src( $image['id'], 'rpg_image_slider', false );
			if ( ! $url ) {
				continue;
			}
			$iss_title = $iss_set['hide_title'] ? '' : Img_Slider_Helper::get_title( $image, $iss_set['wp_field_title'] );
			$iss_desc  = $iss_set['hide_description'] ? '' : Img_Slider_Helper::get_description( $image, $iss_set['wp_field_caption'] );
			$iss_link  = isset( $image['link'] ) ? $image['link'] : '';
			?>
			<div class="swiper-slide iss-slide">
				<div class="iss-media"><img src="<?php echo esc_url( $url[0] ); ?>" width="<?php echo absint( $url[1] ); ?>" height="<?php echo absint( $url[2] ); ?>" alt="<?php echo esc_attr( Img_Slider_Helper::get_alt( $image ) ); ?>"></div>
				<?php if ( $iss_title || $iss_desc ) : ?>
					<div class="iss-text">
						<?php if ( $iss_title ) : ?>
							<h3 class="iss-title" style="<?php echo esc_attr( $iss_text( $iss_set['titleFontSize'], $iss_set['titleColor'], $iss_set['titleBgColor'] ) ); ?>"><?php echo wp_kses_post( $iss_title ); ?></h3>
						<?php endif; ?>
						<?php if ( $iss_desc ) : ?>
							<p class="iss-desc" style="<?php echo esc_attr( $iss_text( $iss_set['captionFontSize'], $iss_set['captionColor'], $iss_set['captionBgColor'] ) ); ?>"><?php echo wp_kses_post( $iss_desc ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $iss_link ) : ?>
					<a class="iss-link" href="<?php echo esc_url( $iss_link ); ?>"<?php echo empty( $image['target'] ) ? '' : ' target="_blank" rel="noopener"'; ?>><span class="screen-reader-text"><?php echo esc_html( Img_Slider_Helper::get_alt( $image ) ); ?></span></a>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( ! $iss_set['hide_navigation'] ) : ?>
		<div class="iss-nav">
			<button type="button" class="iss-prev" aria-label="<?php esc_attr_e( 'Previous slide', 'image-slider-slideshow' ); ?>"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button>
			<button type="button" class="iss-next" aria-label="<?php esc_attr_e( 'Next slide', 'image-slider-slideshow' ); ?>"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
		</div>
		<div class="iss-dots"></div>
	<?php endif; ?>
</div>
<script>
( function () {
	var root = document.getElementById( <?php echo wp_json_encode( $iss_uid ); ?> );
	if ( ! root || typeof Swiper === 'undefined' ) {
		return;
	}
	var calm = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	new Swiper( root, {
		loop: root.querySelectorAll( '.swiper-slide' ).length > 1,
		speed: calm ? 0 : 700,
		effect: 'fade',
		fadeEffect: { crossFade: true },
		autoplay: <?php echo '1' === (string) $iss_set['auto_play'] ? 'calm ? false : { delay: ' . absint( $iss_set['slide_duration'] ? $iss_set['slide_duration'] : 3000 ) . ', disableOnInteraction: true }' : 'false'; ?>,
		keyboard: { enabled: true },
		navigation: { nextEl: root.querySelector( '.iss-next' ), prevEl: root.querySelector( '.iss-prev' ) },
		pagination: { el: root.querySelector( '.iss-dots' ), clickable: true, bulletElement: 'button' }
	} );
}() );
</script>
