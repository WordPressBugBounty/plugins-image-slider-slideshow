<?php
/**
 * Slider designs. One renderer for the shortcode, the block, the Elementor widget and the preview.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** All designs: name, what it looks like, main colour, is the free version allowed to use it. */
function sls_designs() {
	$all = array(
		'cinema'   => array( __( 'Cinema', 'image-slider-slideshow' ), __( 'One wide photo that slowly moves closer, with a very large title.', 'image-slider-slideshow' ), '#ff5a2b', 1 ),
		'split'    => array( __( 'Split Screen', 'image-slider-slideshow' ), __( 'Photo on one side, strong colour on the other.', 'image-slider-slideshow' ), '#0d6b5f', 1 ),
		'peek'     => array( __( 'Peek Carousel', 'image-slider-slideshow' ), __( 'The next and the last photo look in from the sides.', 'image-slider-slideshow' ), '#ffffff', 1 ),
		'deck'     => array( __( 'Card Deck', 'image-slider-slideshow' ), __( 'A pile of photos. The top one is thrown aside.', 'image-slider-slideshow' ), '#2f3bff', 1 ),
		'rail'     => array( __( 'Photo Rail', 'image-slider-slideshow' ), __( 'A large photo with small ones beside it to pick from.', 'image-slider-slideshow' ), '#ffc400', 1 ),
		'film'     => array( __( 'Film Strip', 'image-slider-slideshow' ), __( 'Photos in their own width. Drag the strip.', 'image-slider-slideshow' ), '#d7263d', 1 ),
		'index'    => array( __( 'Title Index', 'image-slider-slideshow' ), __( 'All titles in a large list. Point at one and its photo fills the slider.', 'image-slider-slideshow' ), '#e8ff5a', 0 ),
		'circle'   => array( __( 'Circle Reveal', 'image-slider-slideshow' ), __( 'The next photo waits in a circle and grows out of it.', 'image-slider-slideshow' ), '#ffffff', 0 ),
		'blinds'   => array( __( 'Blinds', 'image-slider-slideshow' ), __( 'The next photo opens in stripes, like blinds.', 'image-slider-slideshow' ), '#7cf5c8', 0 ),
		'flow'     => array( __( 'Cover Flow', 'image-slider-slideshow' ), __( 'Photos turned in space. The middle one faces you.', 'image-slider-slideshow' ), '#8f7bff', 0 ),
		'story'    => array( __( 'Stories', 'image-slider-slideshow' ), __( 'Tall cards with a time bar, like stories on a phone.', 'image-slider-slideshow' ), '#ff3d81', 0 ),
		'parallax' => array( __( 'Parallax Frames', 'image-slider-slideshow' ), __( 'Tall frames. The photos inside move slower than the frames.', 'image-slider-slideshow' ), '#12664f', 0 ),
		'magazine' => array( __( 'Magazine', 'image-slider-slideshow' ), __( 'A quiet page with a large number, a serif title and two photos.', 'image-slider-slideshow' ), '#b3261e', 0 ),
		'voices'   => array( __( 'Voices', 'image-slider-slideshow' ), __( 'What people say: a portrait and a large quote.', 'image-slider-slideshow' ), '#5a2a82', 0 ),
		'compare'  => array( __( 'Before and After', 'image-slider-slideshow' ), __( 'Two photos on top of each other with a handle to pull.', 'image-slider-slideshow' ), '#ffffff', 0 ),
		'wall'     => array( __( 'Moving Wall', 'image-slider-slideshow' ), __( 'Two rows of photos that glide past each other without a stop.', 'image-slider-slideshow' ), '#ffb000', 0 ),
	);
	if ( ! SLS_PRO ) {
		foreach ( $all as $k => $d ) {
			if ( ! $d[3] ) {
				unset( $all[ $k ] );
			}
		}
	}
	return $all;
}

function sls_defaults() {
	return array(
		'design'   => 'cinema',
		'size'     => 'normal',
		'radius'   => '',
		'accent'   => '',
		'back'     => '',
		'tsize'    => 100,
		'font'     => 'design',
		'autoplay' => 1,
		'seconds'  => 6,
		'arrows'   => 1,
		'dots'     => 1,
		'title'    => 1,
		'text'     => 1,
		'button'   => 1,
		'shade'    => 45,
		'order'    => 'set',
		'tag'      => 'h3',
	);
}

/** Options from any source, checked. */
function sls_clean( $o ) {
	$d   = sls_defaults();
	$o   = array_merge( $d, array_intersect_key( is_array( $o ) ? $o : array(), $d ) );
	$all = sls_designs();
	$o['design'] = isset( $all[ $o['design'] ] ) ? $o['design'] : 'cinema';
	$o['size']   = in_array( $o['size'], array( 'small', 'normal', 'tall', 'screen' ), true ) ? $o['size'] : 'normal';
	$o['font']   = 'site' === $o['font'] ? 'site' : 'design';
	$o['order']  = in_array( $o['order'], array( 'set', 'reverse', 'random' ), true ) ? $o['order'] : 'set';
	$o['tag']    = in_array( $o['tag'], array( 'h2', 'h3', 'h4', 'p' ), true ) ? $o['tag'] : 'h3';
	foreach ( array( 'accent', 'back' ) as $k ) {
		$o[ $k ] = (string) sanitize_hex_color( (string) $o[ $k ] );
	}
	$o['radius']  = '' === $o['radius'] || null === $o['radius'] ? '' : min( 60, absint( $o['radius'] ) );
	$o['tsize']   = max( 50, min( 180, absint( $o['tsize'] ) ) );
	$o['shade']   = max( 0, min( 100, absint( $o['shade'] ) ) );
	$o['seconds'] = max( 2, min( 60, (float) $o['seconds'] ) );
	foreach ( array( 'autoplay', 'arrows', 'dots', 'title', 'text', 'button' ) as $k ) {
		$o[ $k ] = empty( $o[ $k ] ) || 'no' === $o[ $k ] ? 0 : 1;
	}
	return $o;
}

/** Black or white, whichever reads better on this colour. */
function sls_on( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$lum = 0;
	foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $w ) {
		$c    = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
		$lum += $w * ( $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 ) );
	}
	return $lum > 0.24 ? '#111318' : '#ffffff';
}

function sls_icon( $name ) {
	$p = array(
		'prev'  => '<path d="M15 5l-7 7 7 7"/>',
		'next'  => '<path d="M9 5l7 7-7 7"/>',
		'pause' => '<path d="M9 6v12M15 6v12"/>',
		'play'  => '<path d="M8 5.5v13l10.5-6.5z" fill="currentColor"/>',
		'pull'  => '<path d="M9 7l-5 5 5 5M15 7l5 5-5 5"/>',
	);
	return '<svg class="sls-i-' . $name . '" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>';
}

/** The picture of a slide. */
function sls_img( $slide, $size, $sizes, $eager = false ) {
	$attr = array(
		'alt'       => $slide['alt'],
		'sizes'     => $sizes,
		'loading'   => $eager ? 'eager' : 'lazy',
		'decoding'  => 'async',
		'draggable' => 'false',
		'class'     => 'sls-img',
	);
	if ( $eager ) {
		$attr['fetchpriority'] = 'high';
	}
	if ( $slide['id'] ) {
		$html = wp_get_attachment_image( $slide['id'], $size, false, $attr );
		if ( $html ) {
			return $html;
		}
	}
	return $slide['url'] ? '<img class="sls-img" src="' . esc_url( $slide['url'] ) . '" alt="' . esc_attr( $slide['alt'] ) . '" loading="' . $attr['loading'] . '" decoding="async" draggable="false">' : '';
}

/** Slides from the saved list, the Elementor list or the old Pro list, in one shape. */
function sls_slide( $s ) {
	$s = array_merge( array( 'id' => 0, 'url' => '', 'alt' => '', 'title' => '', 'text' => '', 'btn' => '', 'link' => '', 'btn2' => '', 'link2' => '', 'new' => 0 ), array_filter( (array) $s, 'is_scalar' ) );
	$s['id'] = absint( $s['id'] );
	if ( '' === $s['alt'] && $s['id'] ) {
		$s['alt'] = (string) get_post_meta( $s['id'], '_wp_attachment_image_alt', true );
	}
	return $s;
}

/** Width divided by height, for the strip. */
function sls_ratio( $s ) {
	$m = $s['id'] ? wp_get_attachment_metadata( $s['id'] ) : array();
	$r = ! empty( $m['width'] ) && ! empty( $m['height'] ) ? $m['width'] / $m['height'] : 1.5;
	return number_format( max( 0.55, min( 2.4, $r ) ), 3, '.', '' );
}

function sls_text( $s, $o ) {
	$out = '';
	if ( $o['title'] && '' !== trim( $s['title'] ) ) {
		$out .= '<' . $o['tag'] . ' class="sls-title">' . wp_kses( $s['title'], array( 'br' => array(), 'em' => array(), 'strong' => array() ) ) . '</' . $o['tag'] . '>';
	}
	if ( $o['text'] && '' !== trim( $s['text'] ) ) {
		$out .= '<div class="sls-text">' . wpautop( wp_kses_post( $s['text'] ) ) . '</div>';
	}
	if ( $o['button'] ) {
		$btn = '';
		foreach ( array( array( 'btn', 'link', 'sls-btn' ), array( 'btn2', 'link2', 'sls-btn sls-btn2' ) ) as $b ) {
			if ( '' !== trim( $s[ $b[0] ] ) && $s[ $b[1] ] ) {
				$btn .= '<a class="' . $b[2] . '" href="' . esc_url( $s[ $b[1] ] ) . '"' . ( $s['new'] ? ' target="_blank" rel="noopener"' : '' ) . '>' . esc_html( $s[ $b[0] ] ) . '</a>';
			}
		}
		$out .= $btn ? '<div class="sls-btns">' . $btn . '</div>' : '';
	}
	return $out ? '<div class="sls-txt"><div class="sls-in">' . $out . '</div></div>' : '';
}

function sls_assets() {
	wp_enqueue_style( 'sls-designs' );
	wp_enqueue_script( 'sls-designs' );
}

function sls_register() {
	wp_register_style( 'sls-designs', SLS_URL . 'designs.css', array(), SLS_VERSION );
	wp_register_script( 'sls-designs', SLS_URL . 'designs.js', array(), SLS_VERSION, true );
}
add_action( 'init', 'sls_register' );

/** The whole slider. */
function sls_render( $slides, $o, $label = '' ) {
	$pre = apply_filters( 'sls_pre_render', '' );
	if ( $pre ) {
		return $pre;
	}
	$o      = sls_clean( $o );
	$slides = array_map( 'sls_slide', is_array( $slides ) ? array_values( $slides ) : array() );
	$slides = array_values(
		array_filter(
			$slides,
			function ( $s ) {
				return $s['url'] || ( $s['id'] && wp_attachment_is_image( $s['id'] ) );
			}
		)
	);
	if ( ! $slides ) {
		return current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'This slider has no photos yet.', 'image-slider-slideshow' ) . '</p>' : '';
	}
	if ( 'reverse' === $o['order'] ) {
		$slides = array_reverse( $slides );
	} elseif ( 'random' === $o['order'] && 'compare' !== $o['design'] ) {
		shuffle( $slides );
	}
	sls_assets();
	static $n = 0;
	$n++;
	$id     = 'sls-' . $n . '-' . substr( md5( wp_json_encode( $slides ) ), 0, 5 );
	$k      = $o['design'];
	$all    = sls_designs();
	$accent = $o['accent'] ? $o['accent'] : $all[ $k ][2];
	$style  = '--sls-a:' . $accent . ';--sls-on:' . sls_on( $accent ) . ';--sls-shade:' . ( $o['shade'] / 100 ) . ';--sls-tk:' . ( $o['tsize'] / 100 ) . ';--sls-sec:' . $o['seconds'] . 's;';
	if ( $o['back'] ) {
		$style .= '--sls-bg:' . $o['back'] . ';--sls-ink:' . sls_on( $o['back'] ) . ';';
	}
	if ( '' !== $o['radius'] ) {
		$style .= '--sls-r:' . $o['radius'] . 'px;';
	}
	$pairs = array();
	if ( 'compare' === $k ) {
		$pairs  = array_chunk( $slides, 2 );
		$pairs  = array_values( array_filter( $pairs, function ( $p ) { return 2 === count( $p ); } ) );
		$slides = $pairs ? wp_list_pluck( $pairs, 0 ) : $slides;
	}
	$count = count( $slides );
	$one   = $count < 2;
	$cls   = 'sls sls-' . $k . ' sls-s-' . $o['size'] . ( 'site' === $o['font'] ? ' sls-own' : '' ) . ( $one ? ' sls-one' : '' );
	$conf  = array( 'auto' => $o['autoplay'] && ! $one ? $o['seconds'] : 0 );
	$widths = array( 'split' => '(max-width:700px) 100vw, 55vw', 'peek' => '(max-width:700px) 84vw, 66vw', 'deck' => '(max-width:700px) 80vw, 44vw', 'film' => '(max-width:700px) 90vw, 60vw', 'flow' => '(max-width:700px) 70vw, 36vw', 'story' => '360px', 'parallax' => '(max-width:700px) 90vw, 46vw', 'magazine' => '(max-width:700px) 90vw, 46vw', 'voices' => '(max-width:700px) 60vw, 34vw', 'wall' => '420px' );
	$sizes = isset( $widths[ $k ] ) ? $widths[ $k ] : '100vw';
	$big   = in_array( $k, array( 'story', 'wall' ), true ) ? 'large' : 'full';

	$h  = '<div id="' . $id . '" class="' . esc_attr( $cls ) . '" style="' . esc_attr( $style ) . '" data-sls="' . esc_attr( wp_json_encode( $conf ) ) . '" role="region" aria-roledescription="' . esc_attr__( 'carousel', 'image-slider-slideshow' ) . '" aria-label="' . esc_attr( $label ? $label : __( 'Slider', 'image-slider-slideshow' ) ) . '">';

	if ( 'wall' === $k ) {
		$half = (int) ceil( $count / 2 );
		$rows = $count > 3 ? array( array_slice( $slides, 0, $half ), array_slice( $slides, $half ) ) : array( $slides, array_reverse( $slides ) );
		$h   .= '<div class="sls-stage">';
		foreach ( $rows as $r => $row ) {
			$h .= '<div class="sls-row"><div class="sls-run">';
			foreach ( $row as $s ) {
				$in = '<span class="sls-pic">' . sls_img( $s, $big, $sizes ) . '</span>' . ( $o['title'] && $s['title'] ? '<span class="sls-name">' . esc_html( wp_strip_all_tags( $s['title'] ) ) . '</span>' : '' );
				$h .= '<div class="sls-slide">' . ( $s['link'] ? '<a href="' . esc_url( $s['link'] ) . '"' . ( $s['new'] ? ' target="_blank" rel="noopener"' : '' ) . '>' . $in . '</a>' : $in ) . '</div>';
			}
			$h .= '</div></div>';
		}
		return $h . '</div><div class="sls-nav"><button type="button" class="sls-b sls-play" aria-label="' . esc_attr__( 'Stop the movement', 'image-slider-slideshow' ) . '" data-alt="' . esc_attr__( 'Start the movement', 'image-slider-slideshow' ) . '">' . sls_icon( 'pause' ) . sls_icon( 'play' ) . '</button></div></div>';
	}

	$h .= '<div class="sls-stage"' . ( in_array( $k, array( 'film', 'parallax' ), true ) ? ' tabindex="0"' : '' ) . '><div class="sls-track">';
	foreach ( $slides as $i => $s ) {
		/* translators: 1: number of the slide, 2: number of slides. */
		$h .= '<div class="sls-slide' . ( 0 === $i ? ' is-on' : '' ) . '" role="group" aria-roledescription="' . esc_attr__( 'slide', 'image-slider-slideshow' ) . '" aria-label="' . esc_attr( sprintf( __( '%1$d of %2$d', 'image-slider-slideshow' ), $i + 1, $count ) ) . '" style="--i:' . $i . ';--d:' . $i . ( 'film' === $k ? ';--ar:' . sls_ratio( $s ) : '' ) . '">';
		if ( 'compare' === $k && $pairs ) {
			$h .= '<div class="sls-pic">' . sls_img( $pairs[ $i ][1], $big, $sizes, 0 === $i && 1 === $n ) . '</div><div class="sls-pic sls-top">' . sls_img( $s, $big, $sizes, 0 === $i && 1 === $n ) . '</div>';
			$h .= '<input class="sls-range" type="range" min="0" max="100" value="50" step="0.5" aria-label="' . esc_attr__( 'Show more of the first or the second photo', 'image-slider-slideshow' ) . '"><span class="sls-pull">' . sls_icon( 'pull' ) . '</span>';
			foreach ( array( $s, $pairs[ $i ][1] ) as $side => $p ) {
				$h .= $o['title'] && $p['title'] ? '<span class="sls-tag sls-tag' . $side . '">' . esc_html( wp_strip_all_tags( $p['title'] ) ) . '</span>' : '';
			}
		} else {
			$h .= '<div class="sls-pic">' . sls_img( $s, $big, $sizes, 0 === $i && 1 === $n ) . '</div>';
			if ( 'magazine' === $k ) {
				$next = $slides[ ( $i + 1 ) % $count ];
				$h   .= '<div class="sls-pic2" aria-hidden="true">' . sls_img( array_merge( $next, array( 'alt' => '' ) ), 'medium_large', '20vw' ) . '</div><span class="sls-num" aria-hidden="true">' . ( $i + 1 ) . '</span>';
			}
			$h .= sls_text( $s, $o );
		}
		$h .= '</div>';
	}
	$h .= '</div></div>';

	if ( ! $one ) {
		$thumbs = in_array( $k, array( 'rail' ), true );
		$names  = 'index' === $k;
		if ( $o['dots'] || $thumbs || $names ) {
			$h .= '<div class="sls-dots" role="group" aria-label="' . esc_attr__( 'Pick a slide', 'image-slider-slideshow' ) . '">';
			foreach ( $slides as $i => $s ) {
				/* translators: %d: number of the slide. */
				$name = wp_strip_all_tags( $s['title'] ) ? wp_strip_all_tags( $s['title'] ) : sprintf( __( 'Slide %d', 'image-slider-slideshow' ), $i + 1 );
				$h   .= '<button type="button" class="sls-dot"' . ( 0 === $i ? ' aria-current="true"' : '' ) . ( $names ? '' : ' aria-label="' . esc_attr( $name ) . '"' ) . '>' . ( $thumbs ? sls_img( array_merge( $s, array( 'alt' => '' ) ), 'medium', '160px' ) : ( $names ? '<span>' . esc_html( $name ) . '</span>' : '' ) ) . '<i></i></button>';
			}
			$h .= '</div>';
		}
		$h .= '<div class="sls-nav">';
		if ( $o['arrows'] ) {
			$h .= '<button type="button" class="sls-b sls-prev" aria-label="' . esc_attr__( 'Previous slide', 'image-slider-slideshow' ) . '">' . sls_icon( 'prev' ) . '</button><button type="button" class="sls-b sls-next" aria-label="' . esc_attr__( 'Next slide', 'image-slider-slideshow' ) . '">' . sls_icon( 'next' ) . '</button>';
		}
		if ( $conf['auto'] ) {
			$h .= '<button type="button" class="sls-b sls-play" aria-label="' . esc_attr__( 'Stop the slides', 'image-slider-slideshow' ) . '" data-alt="' . esc_attr__( 'Start the slides', 'image-slider-slideshow' ) . '">' . sls_icon( 'pause' ) . sls_icon( 'play' ) . '</button>';
		}
		$h .= '</div>';
	}
	return $h . '</div>';
}
