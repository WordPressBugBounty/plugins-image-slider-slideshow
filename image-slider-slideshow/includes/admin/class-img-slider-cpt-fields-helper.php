<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 *
 */
class Img_Slider_WP_CPT_Fields_Helper {

	public static function get_tabs() {

		//$src = IMG_SLIDER_IMAGES. 'title.jpg';


		/*$general_description = '<p>' . esc_html__( 'Select General Settings of the Image Slider', 'image-slider-slideshow' ) . '</p>';*/
		/*$design_description = '<p>' . esc_html__( 'Select One of the Image Slider design', 'image-slider-slideshow' ) . '</p>';*/
		/*$caption_description = '<p>' . esc_html__( 'The settings shown below adjust how the image title/description will appear on the front-end Image Slider', 'image-slider-slideshow' ) . '</p>';*/
		/*$phpcode_description = '<p>' . esc_html__( 'Find PHP Code Here', 'image-slider-slideshow' ) . '</p>';*/
		/*$customizations_description = '<p>' . esc_html__( 'Add custom CSS to Image Slider for advanced modifications', 'image-slider-slideshow' ) . '</p>';*/
		
		return apply_filters( 'img_slider_gallery_tabs', array(
			'general' => array(
				'label'       => esc_html__( 'General', 'image-slider-slideshow' ),
				'title'       => esc_html__( 'General Settings', 'image-slider-slideshow' ),
				'description' => /*'<img src="'. $src .'">',*/ 
								'Select General Settings of the Image Slider',
				"icon"        => "dashicons dashicons-admin-generic",
				'priority'    => 10,
			),

			'design' => array(
				'label'       => esc_html__( 'Design', 'image-slider-slideshow' ),
				'title'       => esc_html__( 'Design Settings', 'image-slider-slideshow' ),
				'description' => 'Select One of the Image Slider design',
				"icon"        => "dashicons dashicons-admin-customizer",
				'priority'    => 10,
			),
			
			'captions' => array(
				'label'       => esc_html__( 'Captions', 'image-slider-slideshow' ),
				'title'       => esc_html__( 'Caption Settings', 'image-slider-slideshow' ),
				'description' => 'The settings shown below adjust how the image title/description will appear on the front-end Image Slider',
				"icon"        => "dashicons dashicons-menu-alt3",
				'priority'    => 20,
			),

			'sliderControls' => array(
				'label'       => esc_html__( 'Slider Controls', 'image-slider-slideshow' ),
				'title'       => esc_html__( 'Slider Controls', 'image-slider-slideshow' ),
				'description' => 'The settings shown below change the color and size of the slider controls',
				"icon"        => "dashicons dashicons-editor-code",
				'priority'    => 30,
			),
			
			'phpcode' => array(
				'label'       => esc_html__( 'PHP Code', 'image-slider-slideshow' ),
				'title'       => '',
				/*'description' => $phpcode_description,*/
				"icon"        => "dashicons dashicons-media-code",
				'priority'    => 70,
			),
			
			'customizations' => array(
				'label'       => esc_html__( 'Custom CSS', 'image-slider-slideshow' ),
				'title'       => esc_html__( 'Custom CSS', 'image-slider-slideshow' ),
				'description' => 'Add custom CSS to Image Slider for advanced modifications',
				"icon"        => "dashicons dashicons-admin-tools",
				'priority'    => 90,
			),
            
		) );

	}

	public static function get_fields( $tab ) {

		$fields = apply_filters( 'img_slider_gallery_fields', 
			array(
				'general' => array(
					'font_family' => array(
					"name"        => esc_html__( 'Font Family', 'image-slider-slideshow' ),
					"type"        => "select",
					"description" => esc_html__( 'Select the font family you want to use', 'image-slider-slideshow' ),
					'default'     => 'Arial',
					"values"      => array(
						'Times New Roman' => esc_html__( 'Default', 'image-slider-slideshow' ),
						'Arial' 		  => esc_html__( 'Arial', 'image-slider-slideshow' ),
						'Arial Black'     => esc_html__( 'Arial Black', 'image-slider-slideshow' ),
						'Calibri'	 	  => esc_html__( 'Calibri', 'image-slider-slideshow' ),
						'Candara'	 	  => esc_html__( 'Candara', 'image-slider-slideshow' ),
						'Courier New'	  => esc_html__( 'Courier New', 'image-slider-slideshow' ),
						'Georgia'		  => esc_html__( 'Georgia', 'image-slider-slideshow' ),
						'Grande'		  => esc_html__( 'Grande', 'image-slider-slideshow' ),
						'Helvetica'		  => esc_html__( 'Helvetica', 'image-slider-slideshow' ),
						'Impact' 		  => esc_html__( 'Impact', 'image-slider-slideshow' ),
						'Lucida' 		  => esc_html__( 'Lucida', 'image-slider-slideshow' ),
						'Lucida Grande'   => esc_html__( 'Lucida Grande', 'image-slider-slideshow' ),
						'Open Sans'       => esc_html__( 'Open Sans', 'image-slider-slideshow' ),
						'OpenSansBold'    => esc_html__( 'OpenSansBold', 'image-slider-slideshow' ),
						'Optima'  		  => esc_html__( 'Optima', 'image-slider-slideshow' ),
						'Palatino Linotype' => esc_html__( 'Palatino', 'image-slider-slideshow' ),
						'Sans' 			  => esc_html__( 'Sans', 'image-slider-slideshow' ),
						'sans-serif'	  => esc_html__( 'Sans-serif', 'image-slider-slideshow' ),
						'Tahom'           => esc_html__( 'Tahom', 'image-slider-slideshow' ),
						'Tahoma'          => esc_html__( 'Tahoma', 'image-slider-slideshow' ),
						'Tahoma'          => esc_html__( 'Tahoma', 'image-slider-slideshow' ),
						'Verdana' 		  => esc_html__( 'Verdana', 'image-slider-slideshow' ),
					),
					'priority' => 30,
				),

				"width"          => array(
					"name"        => esc_html__( 'Width', 'image-slider-slideshow' ),
					"type"        => "text",
					"description" => esc_html__( 'Set the width of the Image Slider, Can be in % or pixels.', 'image-slider-slideshow' ),
					'default'     => '100%',
					'priority' => 35,
				),

				"hide_navigation"        => array(
					"name"        => esc_html__( 'Hide Navigation', 'image-slider-slideshow' ),
					"type"        => "toggle",
					"default"     => 0,
					"description" => esc_html__( 'Hide/Show Image Slider Navigation', 'image-slider-slideshow' ),
					'priority'    => 40,
				),	

				"auto_play"        => array(
					"name"        => esc_html__( 'Autoplay', 'image-slider-slideshow' ),
					"type"        => "toggle",
					"default"     => 1,
					"description" => esc_html__( 'Auto Play Image Slider', 'image-slider-slideshow' ),
					'priority'    => 45,
				),

				"slide_duration"          => array(
					"name"        => esc_html__( 'Slide Duration', 'image-slider-slideshow' ),
					"type"        => "text",
					"description" => esc_html__( 'Set the Auto Play Time of the Image Slider, in ms', 'image-slider-slideshow' ),
					'default'     => '3000',
					'priority' => 50,
				),

				"numOfImages"    => array(
					"name"        => esc_html__( 'Number Of Image In Slider', 'image-slider-slideshow' ),
					"type"        => "ui-slider",
					"min"         => 1,
					"max"         => 4,
					"default"     => 3,
					"description" => esc_html__( 'Set the title font size in pixels', 'image-slider-slideshow' ),
					'priority'    => 60,
				),			
			),
			
			/*--------------layout settings-------------*/
				'design' => array(
					"designName"     => array(
						"name"        => '',
						"type"        => "custom_text",
						"default"     => "Boxed_Slider",
						'priority'    => 5,
					),
			),
			/*--------------End of layout settings-------------*/


			'captions' => array(
				"titleColor"     => array(
					"name"        => esc_html__( 'Title Color', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the title color', 'image-slider-slideshow' ),
					"default"     => "#ffffff",
					'priority'    => 5,
				),
				"titleBgColor"     => array(
					"name"        => esc_html__( 'Title Background Color', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the title background color', 'image-slider-slideshow' ),
					"default"     => "",
					'priority'    => 10,
				),
				"captionColor"     => array(
					"name"        => esc_html__( 'Caption Color', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the caption color', 'image-slider-slideshow' ),
					"default"     => "#ffffff",
					'priority'    => 15,
				),
				"captionBgColor"     => array(
					"name"        => esc_html__( 'Caption Background Color', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the caption background color', 'image-slider-slideshow' ),
					"default"     => "",
					'priority'    => 20,
				),

				
				"hide_title"        => array(
					"name"        => esc_html__( 'Hide Title', 'image-slider-slideshow' ),
					"type"        => "toggle",
					"default"     => 0,
					"description" => esc_html__( 'Hide/Show image title from Image Slider', 'image-slider-slideshow' ),
					'priority'    => 40,
				),
				"hide_description"        => array(
					"name"        => esc_html__( 'Hide Caption', 'image-slider-slideshow' ),
					"type"        => "toggle",
					"default"     => 0,
					"description" => esc_html__( 'Hide/Show image caption from Image Slider', 'image-slider-slideshow' ),
					'priority'    => 50,
				),
				"titleFontSize"    => array(
					"name"        => esc_html__( 'Title Font Size', 'image-slider-slideshow' ),
					"type"        => "ui-slider",
					"min"         => 0,
					"max"         => 50,
					"default"     => 18,
					"description" => esc_html__( 'Set the title font size in pixels', 'image-slider-slideshow' ),
					'priority'    => 60,
				),
				"captionFontSize"  => array(
					"name"        => esc_html__( 'Caption Font Size', 'image-slider-slideshow' ),
					"type"        => "ui-slider",
					"min"         => 0,
					"max"         => 50,
					"default"     => 14,
					"description" => esc_html__( 'Set the caption font size in pixels', 'image-slider-slideshow' ),
					'priority'    => 70,
				),


				"sliderColor"     => array(
					"name"        => esc_html__( 'Content Background Color', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the slider color', 'image-slider-slideshow' ),
					"default"     => "#fe1f4e",
					'priority'    => 80,
				),

				"sliderBgColor"     => array(
					"name"        => esc_html__( 'Content Background Color', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the slider color', 'image-slider-slideshow' ),
					"default"     => "#222733ba",
					'priority'    => 90,
				),
                
			),

			/*slider controls*/
			'sliderControls' => array(
				"contorlsFontSize"  => array(
					"name"        => esc_html__( 'Controls Font Size', 'image-slider-slideshow' ),
					"type"        => "ui-slider",
					"min"         => 0,
					"max"         => 60,
					"default"     => 32,
					"description" => esc_html__( 'Set the conrols font size in pixels', 'image-slider-slideshow' ),
					'priority'    => 10,
				),

				"controlsColor"     => array(
					"name"        => esc_html__( 'Controls Color', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the controls color', 'image-slider-slideshow' ),
					"default"     => "#107eb6",
					'priority'    => 20,
				),

				"controlsBgColor"     => array(
					"name"        => esc_html__( 'Controls Background Color', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the controls color', 'image-slider-slideshow' ),
					"default"     => "transparent",
					'priority'    => 30,
				),

				"contorlsBgBorderRadius"  => array(
					"name"        => esc_html__( 'Controls Background Border Radius', 'image-slider-slideshow' ),
					"type"        => "ui-slider",
					"min"         => 0,
					"max"         => 100,
					"default"     => 0,
					"description" => esc_html__( 'Set the conrols backgroud Border Radius in percent', 'image-slider-slideshow' ),
					'priority'    => 10,
				),

				"controlsColorOnHover"     => array(
					"name"        => esc_html__( 'Controls Color on Hover', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the controls color on Hover', 'image-slider-slideshow' ),
					"default"     => "#fff",
					'priority'    => 40,
				),

				"controlsBgColorOnHover"     => array(
					"name"        => esc_html__( 'Controls Background Color on Hover', 'image-slider-slideshow' ),
					"type"        => "color",
					"description" => esc_html__( 'Set the controls color on Hover', 'image-slider-slideshow' ),
					"default"     => "#107eb6",
					'priority'    => 50,
				),
                
			),

			'phpcode'  => array(
				"php_short"         => array(
					"name"        => esc_html__( 'Shortcode', 'image-slider-slideshow' ),
					"type"        => "text_short",
					"description" => esc_html__( 'Copy Shortcode from here', 'image-slider-slideshow' ),
					'priority' => 5,
				),

				"php_code"         => array(
					"name"        => esc_html__( 'PHP Code', 'image-slider-slideshow' ),
					"type"        => "text_php",
					"description" => esc_html__( 'Copy PHP Code from here', 'image-slider-slideshow' ),
					'priority' => 10,
				),
			),
			
			
			'customizations' => array(
				"style"  => array(
					"name"        => esc_html__( 'Custom CSS', 'image-slider-slideshow' ),
					"type"        => "custom_code",
					"syntax"      => 'css',
					"description" => '<strong>' . esc_html__( 'Just write the code without using the &lt;style&gt;&lt;/style&gt; tags', 'image-slider-slideshow' ) . '</strong>',
					'priority' => 20,
				),
			),
		) );

		

		if ( 'all' == $tab ) {
			return $fields;
		}

		if ( isset( $fields[ $tab ] ) ) {
			return $fields[ $tab ];
		} else {
			return array();
		}

	}

	public static function get_defaults() {
		return apply_filters( 'img_slider_lite_default_settings', array(
            'type'                      => 'custom-grid',
            'layout'					=> 'Boxed Slider',	
            'width'                     => '100%',
            'auto_play'					=> 1,
			'designName'				=> 'Boxed_Slider',
			'titleColor'                => '#ffffff',
			'slide_duration'			=> '3000',
            'captionColor'              => '#ffffff',
            'sliderColor' 				=> '#fe1f4e',
            'wp_field_caption'          => 'none',
            'wp_field_title'            => 'none',
            'hide_title'                => 0,
            'hide_description'          => 0,
            'captionFontSize'           => '14',
            'titleFontSize'             => '18',
            'style'                     => '',
            'gutter'                    => 8,
            'font_family'               => 'Arial',
            'hide_navigation'           => 0,
            'numOfImages'               => 3,
            'titleBgColor'              => '',
            'captionBgColor'            => '',
            'sliderBgColor'             => '#222733ba',
            'contorlsFontSize'          => '32',
            'controlsColor'             => '#107eb6',
            'controlsBgColor'           => 'transparent',
            'contorlsBgBorderRadius'    => '0',
            'controlsColorOnHover'      => '#fff',
            'controlsBgColorOnHover'    => '#107eb6',
        ) );
	}

	/**
	 * Values for a slider that has never been saved. Saved sliders keep get_defaults().
	 */
	public static function get_new_defaults() {
		return array_merge( self::get_defaults(), array(
			'designName'             => 'Modern_Slider',
			'titleFontSize'          => '34',
			'captionFontSize'        => '17',
			'sliderColor'            => '#1f3a5f',
			'controlsColor'          => '#15171c',
			'controlsBgColorOnHover' => '#1d4ed8',
		) );
	}

	/**
	 * Folder names of the designs in this plugin. Nothing else may be loaded.
	 */
	public static function get_designs() {
		return array( 'Modern_Slider', 'Split_Slider', 'Boxed_Slider', 'Content_Slider', 'Caption_Slider', 'Effect_Coverflow_Slider', 'Thumbnail_Slider', 'Pagination_Slider', 'Fullwidth_Slider', 'Carousel_Slider', 'Owl_Slider' );
	}

}
