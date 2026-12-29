( function ( w ) {
	var el = w.element.createElement, __ = w.i18n.__, D = 'image-slider-slideshow', data = window.slsBlock || { list: [] };
	w.blocks.registerBlockType( 'slider-slideshow/slider', {
		apiVersion: 2,
		title: __( 'Slider Slideshow', D ),
		description: __( 'Show one of your sliders.', D ),
		icon: 'images-alt2',
		category: 'media',
		keywords: [ 'slider', 'carousel', 'slideshow' ],
		attributes: { id: { type: 'number', 'default': 0 }, align: { type: 'string', 'default': '' } },
		supports: { align: [ 'wide', 'full' ], html: false },
		edit: function ( p ) {
			var C = w.components, pick = el( C.SelectControl, {
				label: __( 'Slider', D ), value: p.attributes.id, options: data.list, __nextHasNoMarginBottom: true, __next40pxDefaultSize: true,
				onChange: function ( v ) { p.setAttributes( { id: parseInt( v, 10 ) || 0 } ); }
			} );
			return el( 'div', w.blockEditor.useBlockProps(),
				el( w.blockEditor.InspectorControls, {}, el( C.PanelBody, { title: __( 'Slider', D ) }, pick,
					p.attributes.id ? el( C.ExternalLink, { href: data.edit + p.attributes.id }, __( 'Edit this slider', D ) ) : null ) ),
				p.attributes.id
					? el( C.Disabled, {}, el( w.serverSideRender, { block: 'slider-slideshow/slider', attributes: p.attributes } ) )
					: el( C.Placeholder, { icon: 'images-alt2', label: __( 'Slider Slideshow', D ), instructions: data.list.length > 1 ? __( 'Which slider do you want to show here?', D ) : __( 'You have no sliders yet.', D ) },
						data.list.length > 1 ? pick : el( C.ExternalLink, { href: data.add }, __( 'Add your first slider', D ) ) )
			);
		},
		save: function () { return null; }
	} );
}( window.wp ) );
