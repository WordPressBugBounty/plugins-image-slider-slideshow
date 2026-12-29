<?php
/**
 * The edit screen of a slider.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sls_is_editor() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	return $screen && 'post' === $screen->base && 'img_slider' === $screen->post_type;
}

add_action(
	'admin_enqueue_scripts',
	function () {
		if ( ! sls_is_editor() ) {
			return;
		}
		global $post;
		wp_enqueue_media( array( 'post' => $post ? $post->ID : 0 ) );
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'sls-editor', SLS_URL . 'editor.css', array(), SLS_VERSION );
		wp_enqueue_script( 'sls-editor', SLS_URL . 'editor.js', array( 'jquery', 'jquery-ui-sortable', 'wp-color-picker' ), SLS_VERSION, true );
		wp_localize_script(
			'sls-editor',
			'slsEditor',
			array(
				'slides' => $post ? sls_editor_slides( get_post_meta( $post->ID, 'slider-images', true ) ) : array(),
				'home'   => home_url( '/' ),
				'id'     => $post ? $post->ID : 0,
				'words'  => array(
					'pick'     => __( 'Pick photos for the slider', 'image-slider-slideshow' ),
					'use'      => __( 'Add to the slider', 'image-slider-slideshow' ),
					'change'   => __( 'Pick another photo', 'image-slider-slideshow' ),
					'title'    => __( 'Title', 'image-slider-slideshow' ),
					'text'     => __( 'Text', 'image-slider-slideshow' ),
					'btn'      => __( 'Text on the button', 'image-slider-slideshow' ),
					'link'     => __( 'Address of the button', 'image-slider-slideshow' ),
					'btn2'     => __( 'Text on the second button', 'image-slider-slideshow' ),
					'link2'    => __( 'Address of the second button', 'image-slider-slideshow' ),
					'alt'      => __( 'Describe the photo for blind visitors', 'image-slider-slideshow' ),
					'new'      => __( 'Open in a new tab', 'image-slider-slideshow' ),
					'more'     => __( 'More', 'image-slider-slideshow' ),
					'remove'   => __( 'Remove', 'image-slider-slideshow' ),
					'up'       => __( 'Move up', 'image-slider-slideshow' ),
					'down'     => __( 'Move down', 'image-slider-slideshow' ),
					'undo'     => __( 'Photo removed.', 'image-slider-slideshow' ),
					'undoit'   => __( 'Put it back', 'image-slider-slideshow' ),
					'copied'   => __( 'Copied', 'image-slider-slideshow' ),
				),
			)
		);
	}
);

/** Photos with a small picture for the list. A photo that was deleted stays in the list with a note. */
function sls_editor_slides( $images ) {
	$out = array();
	foreach ( is_array( $images ) ? $images : array() as $i ) {
		if ( ! is_array( $i ) || empty( $i['id'] ) ) {
			continue;
		}
		$i          = array_filter( $i, 'is_scalar' );
		$i['thumb'] = (string) wp_get_attachment_image_url( $i['id'], 'medium' );
		if ( ! isset( $i['btn'] ) && ! empty( $i['link'] ) ) {
			$i['btn'] = __( 'Read more', 'image-slider-slideshow' );
		}
		$out[] = $i;
	}
	return $out;
}

add_action(
	'add_meta_boxes_img_slider',
	function () {
		add_meta_box(
			'sls-use',
			__( 'Show this slider', 'image-slider-slideshow' ),
			function ( $post ) {
				if ( 'auto-draft' === $post->post_status ) {
					echo '<p>' . esc_html__( 'Publish the slider first. The shortcode then appears here.', 'image-slider-slideshow' ) . '</p>';
					return;
				}
				$code = '[img-slider id="' . $post->ID . '"]';
				echo '<p>' . esc_html__( 'Paste this in a page, a post or a widget:', 'image-slider-slideshow' ) . '</p><p class="sls-code"><input type="text" class="widefat code" readonly value="' . esc_attr( $code ) . '" aria-label="' . esc_attr__( 'Shortcode', 'image-slider-slideshow' ) . '"><button type="button" class="button sls-copy">' . esc_html__( 'Copy', 'image-slider-slideshow' ) . '</button></p>';
				echo '<p>' . esc_html__( 'Or add the block "Slider Slideshow", or the Elementor widget with the same name.', 'image-slider-slideshow' ) . '</p>';
			},
			null,
			'side'
		);
	}
);

function sls_field( $key, $label, $html, $only = '', $help = '' ) {
	echo '<div class="sls-f"' . ( $only ? ' data-only="' . esc_attr( $only ) . '"' : '' ) . '><label for="sls-o-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label><div>' . $html . ( $help ? '<p class="description">' . esc_html( $help ) . '</p>' : '' ) . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built below from escaped parts.
}
function sls_f_select( $key, $value, $list ) {
	$h = '<select id="sls-o-' . esc_attr( $key ) . '" name="sls_o[' . esc_attr( $key ) . ']">';
	foreach ( $list as $k => $v ) {
		$h .= '<option value="' . esc_attr( $k ) . '"' . selected( $value, $k, false ) . '>' . esc_html( $v ) . '</option>';
	}
	return $h . '</select>';
}
function sls_f_check( $key, $value, $text ) {
	return '<input type="hidden" name="sls_o[' . esc_attr( $key ) . ']" value="0"><label class="sls-check"><input type="checkbox" id="sls-o-' . esc_attr( $key ) . '" name="sls_o[' . esc_attr( $key ) . ']" value="1"' . checked( $value, 1, false ) . '> ' . esc_html( $text ) . '</label>';
}
function sls_f_range( $key, $value, $min, $max, $unit, $step = 1 ) {
	return '<span class="sls-rangebox"><input type="range" id="sls-o-' . esc_attr( $key ) . '" name="sls_o[' . esc_attr( $key ) . ']" min="' . esc_attr( $min ) . '" max="' . esc_attr( $max ) . '" step="' . esc_attr( $step ) . '" value="' . esc_attr( $value ) . '"><output>' . esc_html( $value ) . '</output> ' . esc_html( $unit ) . '</span>';
}

add_action(
	'edit_form_after_title',
	function ( $post ) {
		if ( 'img_slider' !== $post->post_type ) {
			return;
		}
		$saved = sls_options( $post->ID );
		$old   = 'old' === $saved['design'] && is_array( get_post_meta( $post->ID, 'slider-images', true ) );
		$o     = 'old' === $saved['design'] ? sls_defaults() : $saved;
		if ( $old ) {
			$o['design'] = 'old';
		}
		wp_nonce_field( 'sls_save', 'sls_nonce', false );
		$n = 0;
		?>
		<div class="sls-ed<?php echo $old ? ' is-old' : ''; ?>">
			<input type="hidden" name="sls_slides" value="">
			<input type="hidden" name="sls_ready" value="">

			<section class="sls-card">
				<h2><?php esc_html_e( 'Photos', 'image-slider-slideshow' ); ?></h2>
				<div class="sls-list" aria-live="polite"></div>
				<div class="sls-empty"><p><?php esc_html_e( 'Add a few photos to start. You can pick several at once.', 'image-slider-slideshow' ); ?></p></div>
				<p class="sls-undo" hidden></p>
				<p><button type="button" class="button button-primary button-large sls-add"><?php esc_html_e( 'Add photos', 'image-slider-slideshow' ); ?></button></p>
			</section>

			<section class="sls-card">
				<h2><?php esc_html_e( 'Design', 'image-slider-slideshow' ); ?></h2>
				<p><?php esc_html_e( 'You can change it at any time. Your photos and texts stay.', 'image-slider-slideshow' ); ?></p>
				<div class="sls-designs" role="radiogroup" aria-label="<?php esc_attr_e( 'Design', 'image-slider-slideshow' ); ?>">
					<?php if ( $old ) : ?>
						<label class="sls-pick"><input type="radio" name="sls_o[design]" value="old" checked><span class="sls-oldpic"><?php esc_html_e( 'As it is now', 'image-slider-slideshow' ); ?></span><strong><?php esc_html_e( 'Keep the current design', 'image-slider-slideshow' ); ?></strong><small><?php esc_html_e( 'This slider was made with an older version.', 'image-slider-slideshow' ); ?></small></label>
					<?php endif; ?>
					<?php foreach ( sls_designs() as $k => $d ) : ?>
						<label class="sls-pick"><input type="radio" name="sls_o[design]" value="<?php echo esc_attr( $k ); ?>" data-colour="<?php echo esc_attr( $d[2] ); ?>"<?php checked( $o['design'], $k ); ?>><img src="<?php echo esc_url( SLS_URL . 'thumbs/' . $k . '.jpg' ); ?>" alt="" width="480" height="270" loading="lazy"><strong><?php echo esc_html( $d[0] ); ?></strong><small><?php echo esc_html( $d[1] ); ?></small></label>
					<?php endforeach; ?>
				</div>
				<?php if ( ! SLS_PRO ) : ?>
					<p><?php /* translators: %s: link. */ printf( esc_html__( 'Ten more designs, such as Cover Flow, Stories and Before and After, are in the %s.', 'image-slider-slideshow' ), '<a href="' . esc_url( SLIDER_SLIDESHOW_PLUGIN_UPGRADE ) . '" target="_blank" rel="noopener">' . esc_html__( 'Pro version', 'image-slider-slideshow' ) . '</a>' ); ?></p>
				<?php endif; ?>
			</section>

			<section class="sls-card">
				<div class="sls-bar"><h2><?php esc_html_e( 'Preview', 'image-slider-slideshow' ); ?></h2>
					<div class="sls-width" role="group" aria-label="<?php esc_attr_e( 'Width of the preview', 'image-slider-slideshow' ); ?>"><button type="button" class="button is-on" data-w="1240"><?php esc_html_e( 'Computer', 'image-slider-slideshow' ); ?></button><button type="button" class="button" data-w="390"><?php esc_html_e( 'Phone', 'image-slider-slideshow' ); ?></button></div></div>
				<div class="sls-prev"><iframe name="sls-frame" title="<?php esc_attr_e( 'Preview of the slider', 'image-slider-slideshow' ); ?>"></iframe></div>
				<p class="description sls-oldnote"><?php esc_html_e( 'The older design is shown as it was last saved. Update the slider to see changes.', 'image-slider-slideshow' ); ?></p>
			</section>

			<section class="sls-card sls-new">
				<h2><?php esc_html_e( 'Settings', 'image-slider-slideshow' ); ?></h2>
				<div class="sls-cols">
					<div>
						<h3><?php esc_html_e( 'Look', 'image-slider-slideshow' ); ?></h3>
						<?php
						sls_field( 'size', __( 'Height', 'image-slider-slideshow' ), sls_f_select( 'size', $o['size'], array( 'small' => __( 'Low', 'image-slider-slideshow' ), 'normal' => __( 'Normal', 'image-slider-slideshow' ), 'tall' => __( 'Tall', 'image-slider-slideshow' ), 'screen' => __( 'As high as the screen', 'image-slider-slideshow' ) ) ) );
						sls_field( 'accent', __( 'Main colour', 'image-slider-slideshow' ), '<input type="text" class="sls-colour" id="sls-o-accent" name="sls_o[accent]" value="' . esc_attr( $o['accent'] ) . '">', '', __( 'Empty: the colour of the design.', 'image-slider-slideshow' ) );
						sls_field( 'back', __( 'Background', 'image-slider-slideshow' ), '<input type="text" class="sls-colour" id="sls-o-back" name="sls_o[back]" value="' . esc_attr( $o['back'] ) . '">', 'deck flow magazine voices' );
						sls_field( 'shade', __( 'Shade behind the text', 'image-slider-slideshow' ), sls_f_range( 'shade', $o['shade'], 0, 100, '%' ), 'cinema peek rail index circle blinds story' );
						sls_field( 'radius', __( 'Round corners', 'image-slider-slideshow' ), sls_f_range( 'radius', '' === $o['radius'] ? 22 : $o['radius'], 0, 60, 'px' ) );
						sls_field( 'tsize', __( 'Title size', 'image-slider-slideshow' ), sls_f_range( 'tsize', $o['tsize'], 50, 180, '%', 5 ) );
						sls_field( 'font', __( 'Fonts', 'image-slider-slideshow' ), sls_f_select( 'font', $o['font'], array( 'design' => __( 'The fonts of the design', 'image-slider-slideshow' ), 'site' => __( 'The fonts of your theme', 'image-slider-slideshow' ) ) ) );
						sls_field( 'tag', __( 'Kind of heading', 'image-slider-slideshow' ), sls_f_select( 'tag', $o['tag'], array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'p' => __( 'Plain text', 'image-slider-slideshow' ) ) ) );
						?>
					</div>
					<div>
						<h3><?php esc_html_e( 'Movement', 'image-slider-slideshow' ); ?></h3>
						<?php
						sls_field( 'autoplay', __( 'By itself', 'image-slider-slideshow' ), sls_f_check( 'autoplay', $o['autoplay'], __( 'Change photos by itself', 'image-slider-slideshow' ) ), '!wall', __( 'Visitors get a stop button. It also waits while the mouse is on the slider.', 'image-slider-slideshow' ) );
						sls_field( 'seconds', __( 'Time for each photo', 'image-slider-slideshow' ), sls_f_range( 'seconds', $o['seconds'], 2, 20, __( 'seconds', 'image-slider-slideshow' ), 0.5 ), '!wall' );
						sls_field( 'order', __( 'Order', 'image-slider-slideshow' ), sls_f_select( 'order', $o['order'], array( 'set' => __( 'As in the list', 'image-slider-slideshow' ), 'reverse' => __( 'Last one first', 'image-slider-slideshow' ), 'random' => __( 'Random', 'image-slider-slideshow' ) ) ) );
						?>
						<h3><?php esc_html_e( 'What to show', 'image-slider-slideshow' ); ?></h3>
						<?php
						sls_field( 'title', __( 'Title', 'image-slider-slideshow' ), sls_f_check( 'title', $o['title'], __( 'Show it', 'image-slider-slideshow' ) ) );
						sls_field( 'text', __( 'Text', 'image-slider-slideshow' ), sls_f_check( 'text', $o['text'], __( 'Show it', 'image-slider-slideshow' ) ), '!wall !compare' );
						sls_field( 'button', __( 'Buttons', 'image-slider-slideshow' ), sls_f_check( 'button', $o['button'], __( 'Show them', 'image-slider-slideshow' ) ), '!wall !compare' );
						sls_field( 'arrows', __( 'Arrows', 'image-slider-slideshow' ), sls_f_check( 'arrows', $o['arrows'], __( 'Show them', 'image-slider-slideshow' ) ), '!wall' );
						sls_field( 'dots', __( 'Dots or time bar', 'image-slider-slideshow' ), sls_f_check( 'dots', $o['dots'], __( 'Show them', 'image-slider-slideshow' ) ), 'cinema blinds story voices compare' );
						?>
					</div>
				</div>
			</section>
			<?php
			if ( $old ) {
				sls_old_fields( $post->ID );
			}
			?>
		</div>
		<?php
	}
);

/** The settings of the older designs, for sliders that still use one. */
function sls_old_fields( $id ) {
	require_once IMG_SLIDER_INCLUDES . 'admin/class-img-slider-cpt-fields-helper.php';
	require_once IMG_SLIDER_INCLUDES . 'helper/class-img-slider-helper.php';
	$s = get_post_meta( $id, 'img-slider-settings', true );
	$s = wp_parse_args( is_array( $s ) ? $s : array(), Img_Slider_WP_CPT_Fields_Helper::get_defaults() );
	echo '<section class="sls-card sls-old"><h2>' . esc_html__( 'Settings of the older design', 'image-slider-slideshow' ) . '</h2><p>' . esc_html__( 'They count only as long as you keep the current design.', 'image-slider-slideshow' ) . '</p><input type="hidden" name="img-slider-settings[designName]" value="' . esc_attr( isset( $s['designName'] ) ? $s['designName'] : '' ) . '"><div class="sls-cols">';
	foreach ( array( 'general', 'captions', 'sliderControls', 'customizations' ) as $tab ) {
		echo '<div>';
		foreach ( Img_Slider_WP_CPT_Fields_Helper::get_fields( $tab ) as $k => $f ) {
			if ( empty( $f['type'] ) || ! in_array( $f['type'], array( 'select', 'text', 'toggle', 'color', 'ui-slider', 'custom_code' ), true ) ) {
				continue;
			}
			$v    = isset( $s[ $k ] ) && is_scalar( $s[ $k ] ) ? (string) $s[ $k ] : ( isset( $f['default'] ) ? (string) $f['default'] : '' );
			$name = 'img-slider-settings[' . $k . ']';
			$a    = ' id="sls-x-' . esc_attr( $k ) . '" name="' . esc_attr( $name ) . '"';
			echo '<div class="sls-f"><label for="sls-x-' . esc_attr( $k ) . '">' . esc_html( $f['name'] ) . '</label><div>';
			if ( 'select' === $f['type'] ) {
				echo '<select' . $a . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
				foreach ( $f['values'] + ( isset( $f['values'][ $v ] ) ? array() : array( $v => $v ) ) as $x => $t ) {
					echo '<option value="' . esc_attr( $x ) . '"' . selected( $v, (string) $x, false ) . '>' . esc_html( $t ) . '</option>';
				}
				echo '</select>';
			} elseif ( 'toggle' === $f['type'] ) {
				echo '<input type="checkbox" value="1"' . $a . checked( $v, '1', false ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			} elseif ( 'custom_code' === $f['type'] ) {
				echo '<textarea rows="5" class="widefat code"' . $a . '>' . esc_textarea( $v ) . '</textarea>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			} else {
				echo '<input type="' . ( 'ui-slider' === $f['type'] ? 'number' : 'text' ) . '"' . ( 'color' === $f['type'] ? ' class="sls-colour"' : '' ) . $a . ' value="' . esc_attr( $v ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			}
			echo '</div></div>';
		}
		echo '</div>';
	}
	echo '</div></section>';
}

add_action(
	'save_post_img_slider',
	function ( $id ) {
		// Nothing is saved unless the editor had finished loading, so photos cannot get lost.
		if ( empty( $_POST['sls_ready'] ) || ! isset( $_POST['sls_nonce'], $_POST['sls_slides'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sls_nonce'] ) ), 'sls_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		update_post_meta( $id, 'slider-images', wp_slash( sls_clean_slides( wp_unslash( $_POST['sls_slides'] ) ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned field by field in sls_clean_slides().
		$o = isset( $_POST['sls_o'] ) && is_array( $_POST['sls_o'] ) ? map_deep( wp_unslash( $_POST['sls_o'] ), 'sanitize_text_field' ) : array();
		if ( isset( $o['design'] ) && 'old' === $o['design'] ) {
			delete_post_meta( $id, 'sls-settings' );
			if ( isset( $_POST['img-slider-settings'] ) && is_array( $_POST['img-slider-settings'] ) ) {
				require_once IMG_SLIDER_INCLUDES . 'admin/class-img-slider-cpt-fields-helper.php';
				require_once IMG_SLIDER_INCLUDES . 'helper/class-img-slider-helper.php';
				$in  = map_deep( wp_unslash( $_POST['img-slider-settings'] ), 'sanitize_text_field' );
				$css = isset( $_POST['img-slider-settings']['style'] ) ? sanitize_textarea_field( wp_unslash( $_POST['img-slider-settings']['style'] ) ) : null;
				$was = get_post_meta( $id, 'img-slider-settings', true );
				$was = is_array( $was ) ? $was : array();
				foreach ( array( 'general', 'design', 'captions', 'sliderControls', 'customizations' ) as $tab ) {
					foreach ( Img_Slider_WP_CPT_Fields_Helper::get_fields( $tab ) as $k => $f ) {
						if ( isset( $in[ $k ] ) && is_string( $in[ $k ] ) ) {
							$was[ $k ] = 'style' === $k ? $css : $in[ $k ];
						} elseif ( 'toggle' === $f['type'] ) {
							$was[ $k ] = '0';
						}
					}
				}
				if ( ! in_array( isset( $was['designName'] ) ? $was['designName'] : '', Img_Slider_WP_CPT_Fields_Helper::get_designs(), true ) ) {
					$was['designName'] = 'Boxed_Slider';
				}
				update_post_meta( $id, 'img-slider-settings', wp_slash( $was ) );
			}
			return;
		}
		update_post_meta( $id, 'sls-settings', sls_clean( $o ) );
	}
);

/* ---- list of sliders ---- */

add_filter(
	'manage_img_slider_posts_columns',
	function ( $c ) {
		$date = isset( $c['date'] ) ? $c['date'] : '';
		unset( $c['date'] );
		$c['sls_photo']  = __( 'Photos', 'image-slider-slideshow' );
		$c['sls_design'] = __( 'Design', 'image-slider-slideshow' );
		$c['shortcode']  = __( 'Shortcode', 'image-slider-slideshow' );
		$c['date']       = $date;
		return $c;
	}
);
add_action(
	'manage_img_slider_posts_custom_column',
	function ( $c, $id ) {
		if ( 'shortcode' === $c ) {
			echo '<input type="text" readonly class="code" style="width:170px" onclick="this.select()" value="' . esc_attr( '[img-slider id="' . $id . '"]' ) . '" aria-label="' . esc_attr__( 'Shortcode', 'image-slider-slideshow' ) . '">';
		} elseif ( 'sls_design' === $c ) {
			$o   = sls_options( $id );
			$all = sls_designs();
			echo esc_html( isset( $all[ $o['design'] ] ) ? $all[ $o['design'] ][0] : __( 'Older design', 'image-slider-slideshow' ) );
		} elseif ( 'sls_photo' === $c ) {
			$i = get_post_meta( $id, 'slider-images', true );
			$i = is_array( $i ) ? array_values( $i ) : array();
			foreach ( array_slice( $i, 0, 3 ) as $x ) {
				echo isset( $x['id'] ) ? wp_get_attachment_image( $x['id'], array( 44, 44 ), false, array( 'style' => 'width:44px;height:44px;object-fit:cover;border-radius:5px;margin-right:4px', 'alt' => '' ) ) : '';
			}
			echo count( $i ) > 3 ? esc_html( '+' . ( count( $i ) - 3 ) ) : '';
		}
	},
	10,
	2
);
add_filter(
	'post_updated_messages',
	function ( $m ) {
		$m['img_slider'] = array( 1 => __( 'Slider saved.', 'image-slider-slideshow' ), 4 => __( 'Slider saved.', 'image-slider-slideshow' ), 6 => __( 'Slider published. Copy the shortcode on the right.', 'image-slider-slideshow' ), 7 => __( 'Slider saved.', 'image-slider-slideshow' ), 10 => __( 'Draft saved.', 'image-slider-slideshow' ) );
		return $m;
	}
);
