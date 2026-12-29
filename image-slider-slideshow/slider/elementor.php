<?php
/**
 * Elementor widget. Loaded only when Elementor asks for its widgets.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

class SLS_Elementor_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'slider-slideshow';
	}

	public function get_title() {
		return __( 'Slider Slideshow', 'image-slider-slideshow' );
	}

	public function get_icon() {
		return 'eicon-slides';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'slider', 'carousel', 'slideshow', 'image', 'photo', 'testimonial', 'before after' );
	}

	public function get_style_depends() {
		return array( 'sls-designs' );
	}

	public function get_script_depends() {
		return array( 'sls-designs' );
	}

	private function toggle( $name, $label, $on, $condition = array() ) {
		$this->add_control( $name, array( 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => $on ? 'yes' : '', 'return_value' => 'yes', 'condition' => $condition ) );
	}

	protected function register_controls() {
		$designs = array();
		foreach ( sls_designs() as $k => $d ) {
			$designs[ $k ] = $d[0];
		}
		$saved = sls_choices();
		$here  = array( 'source' => 'here' );
		$box   = \Elementor\Utils::get_placeholder_image_src();

		$this->start_controls_section( 'sec_design', array( 'label' => __( 'Slider', 'image-slider-slideshow' ) ) );
		$this->add_control( 'source', array( 'label' => __( 'Show', 'image-slider-slideshow' ), 'type' => Controls_Manager::SELECT, 'default' => 'here', 'options' => array( 'here' => __( 'Photos picked here', 'image-slider-slideshow' ), 'saved' => __( 'A saved slider', 'image-slider-slideshow' ) ) ) );
		$this->add_control( 'slider', array( 'label' => __( 'Saved slider', 'image-slider-slideshow' ), 'type' => Controls_Manager::SELECT, 'options' => array( '' => __( 'Pick a slider', 'image-slider-slideshow' ) ) + $saved, 'default' => '', 'description' => __( 'Change it under the slider menu in the dashboard.', 'image-slider-slideshow' ), 'condition' => array( 'source' => 'saved' ) ) );
		$this->add_control( 'design', array( 'label' => __( 'Design', 'image-slider-slideshow' ), 'type' => Controls_Manager::SELECT, 'default' => 'cinema', 'options' => $designs, 'condition' => $here ) );
		$this->add_control( 'size', array( 'label' => __( 'Height', 'image-slider-slideshow' ), 'type' => Controls_Manager::SELECT, 'default' => 'normal', 'options' => array( 'small' => __( 'Low', 'image-slider-slideshow' ), 'normal' => __( 'Normal', 'image-slider-slideshow' ), 'tall' => __( 'Tall', 'image-slider-slideshow' ), 'screen' => __( 'As high as the screen', 'image-slider-slideshow' ) ), 'condition' => $here ) );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_slides', array( 'label' => __( 'Photos and texts', 'image-slider-slideshow' ), 'condition' => $here ) );
		$r = new \Elementor\Repeater();
		$r->add_control( 'image', array( 'label' => __( 'Photo', 'image-slider-slideshow' ), 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => $box ), 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 'title', array( 'label' => __( 'Title', 'image-slider-slideshow' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 'text', array( 'label' => __( 'Text', 'image-slider-slideshow' ), 'type' => Controls_Manager::TEXTAREA, 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 'btn', array( 'label' => __( 'Button', 'image-slider-slideshow' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 'link', array( 'label' => __( 'Address of the button', 'image-slider-slideshow' ), 'type' => Controls_Manager::URL, 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 'btn2', array( 'label' => __( 'Second button', 'image-slider-slideshow' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'link2', array( 'label' => __( 'Address of the second button', 'image-slider-slideshow' ), 'type' => Controls_Manager::URL, 'condition' => array( 'btn2!' => '' ) ) );
		$this->add_control(
			'slides',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array( 'title' => __( 'Your first title', 'image-slider-slideshow' ), 'text' => __( 'Say in one or two sentences what this photo is about.', 'image-slider-slideshow' ) ),
					array( 'title' => __( 'A second photo', 'image-slider-slideshow' ), 'text' => __( 'Short texts work best on phones.', 'image-slider-slideshow' ) ),
					array( 'title' => __( 'And one more', 'image-slider-slideshow' ), 'text' => __( 'Add as many photos as you like.', 'image-slider-slideshow' ) ),
				),
			)
		);
		$this->add_control( 'pairs', array( 'type' => Controls_Manager::RAW_HTML, 'raw' => esc_html__( 'Before and After uses two photos at a time: first before, then after.', 'image-slider-slideshow' ), 'content_classes' => 'elementor-descriptor', 'condition' => array( 'design' => 'compare' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_move', array( 'label' => __( 'Movement', 'image-slider-slideshow' ), 'condition' => $here ) );
		$this->toggle( 'autoplay', __( 'Changes by itself', 'image-slider-slideshow' ), true, array( 'design!' => 'wall' ) );
		$this->add_control( 'seconds', array( 'label' => __( 'Seconds for each photo', 'image-slider-slideshow' ), 'type' => Controls_Manager::NUMBER, 'default' => 6, 'min' => 2, 'max' => 60, 'condition' => array( 'autoplay' => 'yes', 'design!' => 'wall' ) ) );
		$this->toggle( 'arrows', __( 'Arrows', 'image-slider-slideshow' ), true, array( 'design!' => 'wall' ) );
		$this->toggle( 'dots', __( 'Dots or time bar', 'image-slider-slideshow' ), true, array( 'design' => array( 'cinema', 'blinds', 'story', 'voices', 'compare' ) ) );
		$this->add_control( 'order', array( 'label' => __( 'Order', 'image-slider-slideshow' ), 'type' => Controls_Manager::SELECT, 'default' => 'set', 'options' => array( 'set' => __( 'As in the list', 'image-slider-slideshow' ), 'reverse' => __( 'Last one first', 'image-slider-slideshow' ), 'random' => __( 'Random', 'image-slider-slideshow' ) ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_look', array( 'label' => __( 'Colours and text', 'image-slider-slideshow' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => $here ) );
		$this->add_control( 'accent', array( 'label' => __( 'Main colour', 'image-slider-slideshow' ), 'type' => Controls_Manager::COLOR, 'alpha' => false, 'description' => __( 'Empty: the colour of the design.', 'image-slider-slideshow' ) ) );
		$this->add_control( 'back', array( 'label' => __( 'Background', 'image-slider-slideshow' ), 'type' => Controls_Manager::COLOR, 'alpha' => false, 'condition' => array( 'design' => array( 'deck', 'flow', 'magazine', 'voices' ) ) ) );
		$this->add_control( 'ink', array( 'label' => __( 'Text colour', 'image-slider-slideshow' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .sls .sls-txt.sls-txt .sls-in' => 'color:{{VALUE}}' ) ) );
		$this->add_control( 'shade', array( 'label' => __( 'Shade behind the text', 'image-slider-slideshow' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( '%' ), 'range' => array( '%' => array( 'min' => 0, 'max' => 100 ) ), 'default' => array( 'unit' => '%', 'size' => 45 ), 'condition' => array( 'design' => array( 'cinema', 'peek', 'rail', 'index', 'circle', 'blinds', 'story' ) ) ) );
		$this->toggle( 'theme_font', __( 'Use the fonts of your theme', 'image-slider-slideshow' ), false );
		$this->add_control( 'tsize', array( 'label' => __( 'Title size', 'image-slider-slideshow' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( '%' ), 'range' => array( '%' => array( 'min' => 50, 'max' => 180 ) ), 'default' => array( 'unit' => '%', 'size' => 100 ) ) );
		$this->add_control( 'tag', array( 'label' => __( 'Kind of heading', 'image-slider-slideshow' ), 'type' => Controls_Manager::SELECT, 'default' => 'h3', 'options' => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'p' => __( 'Plain text', 'image-slider-slideshow' ) ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'title_type', 'label' => __( 'Title font', 'image-slider-slideshow' ), 'exclude' => array( 'font_size' ), 'selector' => '{{WRAPPER}} .sls.sls .sls-title' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'text_type', 'label' => __( 'Text font', 'image-slider-slideshow' ), 'selector' => '{{WRAPPER}} .sls.sls .sls-text' ) );
		$this->add_control( 'radius', array( 'label' => __( 'Round corners', 'image-slider-slideshow' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( 'px' ), 'range' => array( 'px' => array( 'min' => 0, 'max' => 60 ) ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( 'saved' === $s['source'] ) {
			$id = absint( $s['slider'] );
			echo $id ? sls_show( $id ) : ( current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'Pick a slider in the panel.', 'image-slider-slideshow' ) . '</p>' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sls_render().
			return;
		}
		$slides = array();
		foreach ( is_array( $s['slides'] ) ? $s['slides'] : array() as $i ) {
			$slides[] = array(
				'id'    => isset( $i['image']['id'] ) ? $i['image']['id'] : 0,
				'url'   => isset( $i['image']['url'] ) ? $i['image']['url'] : '',
				'title' => (string) $i['title'],
				'text'  => (string) $i['text'],
				'btn'   => (string) $i['btn'],
				'link'  => isset( $i['link']['url'] ) ? $i['link']['url'] : '',
				'new'   => empty( $i['link']['is_external'] ) ? 0 : 1,
				'btn2'  => (string) $i['btn2'],
				'link2' => isset( $i['link2']['url'] ) ? $i['link2']['url'] : '',
			);
		}
		$num = function ( $k, $d ) use ( $s ) {
			return isset( $s[ $k ]['size'] ) && '' !== $s[ $k ]['size'] ? $s[ $k ]['size'] : $d;
		};
		$o   = array(
			'design'   => $s['design'],
			'size'     => $s['size'],
			'order'    => $s['order'],
			'accent'   => $s['accent'],
			'back'     => $s['back'],
			'shade'    => $num( 'shade', 45 ),
			'tsize'    => $num( 'tsize', 100 ),
			'radius'   => $num( 'radius', '' ),
			'tag'      => $s['tag'],
			'font'     => 'yes' === $s['theme_font'] ? 'site' : 'design',
			'autoplay' => 'yes' === $s['autoplay'],
			'seconds'  => $s['seconds'] ? $s['seconds'] : 6,
			'arrows'   => 'yes' === $s['arrows'],
			'dots'     => 'yes' === $s['dots'],
		);
		echo sls_render( $slides, $o ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sls_render().
	}
}
