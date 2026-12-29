( function ( $ ) {
	'use strict';
	var E = window.slsEditor, W = E.words, slides = E.slides || [], box = $( '.sls-ed' ), list = box.find( '.sls-list' ), form = $( '#post' ),
		timer = 0, width = 1240, frame = box.find( 'iframe' ), last = null, seq = 0;

	slides.forEach( function ( s ) { s.uid = ++seq; } );

	function field( s, key, tag, cls ) {
		var id = 'sls-' + s.uid + '-' + key, i = $( tag ).attr( { id: id } ).val( s[ key ] || '' );
		i.on( 'input', function () { s[ key ] = this.value; soon(); } );
		return $( '<div>' ).addClass( cls || '' ).append( $( '<label>' ).attr( 'for', id ).text( W[ 'description' === key ? 'text' : key ] ), i );
	}
	function row( s ) {
		var el = $( '<div class="sls-row">' ).attr( 'data-uid', s.uid ),
			pic = $( '<button type="button" class="sls-thumb">' ).attr( 'aria-label', W.change ).append( s.thumb ? $( '<img alt="">' ).attr( 'src', s.thumb ) : '' ),
			more = $( '<details>' ).append( $( '<summary>' ).text( W.more ) ), chk = $( '<input type="checkbox">' ).prop( 'checked', !! parseInt( s.target, 10 ) );
		pic.on( 'click', function () { pick( false, function ( a ) { put( s, a[0], true ); draw(); } ); } );
		chk.on( 'change', function () { s.target = this.checked ? 1 : 0; soon(); } );
		more.append( $( '<div class="sls-two">' ).append( field( s, 'btn2', '<input type="text">' ), field( s, 'link2', '<input type="url" placeholder="https://">' ), field( s, 'alt', '<input type="text">' ), $( '<label class="sls-check">' ).append( chk, ' ' + W['new'] ) ) );
		if ( s.btn2 || s.link2 ) { more.prop( 'open', true ); }
		return el.append(
			$( '<span class="sls-grip dashicons dashicons-move" aria-hidden="true">' ), pic,
			$( '<div class="sls-fields">' ).append( $( '<div class="sls-two">' ).append( field( s, 'title', '<input type="text">', 'sls-wide' ), field( s, 'description', '<textarea rows="2">', 'sls-wide' ), field( s, 'btn', '<input type="text">' ), field( s, 'link', '<input type="url" placeholder="https://">' ) ), more ),
			$( '<div class="sls-acts">' ).append(
				act( 'arrow-up-alt2', W.up, function () { shift( s, -1 ); } ), act( 'arrow-down-alt2', W.down, function () { shift( s, 1 ); } ),
				act( 'trash', W.remove, function () { var i = slides.indexOf( s ); last = [ i, s ]; slides.splice( i, 1 ); draw(); undo(); } ) )
		);
	}
	function act( icon, label, fn ) { return $( '<button type="button" class="button">' ).attr( { 'aria-label': label, title: label } ).append( $( '<span class="dashicons">' ).addClass( 'dashicons-' + icon ) ).on( 'click', fn ); }
	function shift( s, d ) {
		var i = slides.indexOf( s ), j = i + d;
		if ( j < 0 || j >= slides.length ) { return; }
		slides.splice( j, 0, slides.splice( i, 1 )[0] );
		draw();
		list.children().eq( j ).find( '.sls-acts button' ).eq( d < 0 ? 0 : 1 ).trigger( 'focus' );
	}
	function undo() {
		var p = box.find( '.sls-undo' ).prop( 'hidden', false ).empty();
		p.append( W.undo + ' ', $( '<button type="button" class="button-link">' ).text( W.undoit ).on( 'click', function () { slides.splice( last[0], 0, last[1] ); p.prop( 'hidden', true ); draw(); } ) );
	}
	function draw() {
		list.empty().append( slides.map( row ) );
		box.find( '.sls-empty' ).toggle( ! slides.length );
		soon();
	}
	function put( s, a, keep ) {
		var z = a.sizes || {};
		s.id = a.id;
		s.thumb = ( z.medium || z.thumbnail || a ).url;
		if ( ! keep ) { s.title = a.caption || ''; s.description = a.description || ''; }
		s.alt = a.alt || '';
		return s;
	}
	function pick( many, done ) {
		var m = wp.media( { title: W.pick, button: { text: W.use }, library: { type: 'image' }, multiple: many ? 'add' : false } );
		m.on( 'select', function () { done( m.state().get( 'selection' ).toJSON() ); } );
		m.open();
	}
	box.find( '.sls-add' ).on( 'click', function () {
		pick( true, function ( all ) { all.forEach( function ( a ) { slides.push( put( { uid: ++seq, target: 0 }, a ) ); } ); draw(); } );
	} );
	list.sortable( { handle: '.sls-grip', axis: 'y', placeholder: 'sls-hole', forcePlaceholderSize: true, update: function () {
		var by = {};
		slides.forEach( function ( s ) { by[ s.uid ] = s; } );
		slides = list.children().map( function () { return by[ this.getAttribute( 'data-uid' ) ]; } ).get();
		soon();
	} } );

	function design() { return box.find( 'input[name="sls_o[design]"]:checked' ).val(); }
	function fit() {
		var d = design(), old = 'old' === d;
		box.toggleClass( 'is-old', old );
		box.find( '[data-only]' ).each( function () {
			var w = this.getAttribute( 'data-only' ).split( ' ' ), no = '!' === w[0][0];
			this.hidden = no ? w.indexOf( '!' + d ) > -1 : w.indexOf( d ) < 0;
		} );
	}
	function pack() { return JSON.stringify( slides.map( function ( s ) { var c = $.extend( {}, s ); delete c.thumb; delete c.uid; return c; } ) ); }

	/* preview: the same page code as on the site */
	function show() {
		var f = $( '<form method="post" target="sls-frame" style="display:none">' ).attr( 'action', E.home );
		function add( n, v ) { f.append( $( '<input type="hidden">' ).attr( 'name', n ).val( v ) ); }
		add( 'sls_preview', E.id );
		add( 'sls_nonce', form.find( '[name=sls_nonce]' ).val() );
		add( 'sls_slides', pack() );
		box.find( '[name^="sls_o"]' ).serializeArray().forEach( function ( x ) { add( x.name, x.value ); } );
		f.appendTo( document.body ).trigger( 'submit' ).remove();
	}
	function soon() { clearTimeout( timer ); box.find( '.sls-prev' ).closest( '.sls-card' ).toggle( !! slides.length ); if ( slides.length ) { timer = setTimeout( show, 700 ); } }
	function scale() {
		var room = box.find( '.sls-prev' ).width(), k = Math.min( 1, room / width ), h = 300;
		try { h = Math.max( 200, frame[0].contentDocument.querySelector( '.sls-stagebox' ).scrollHeight ); } catch ( e ) { h = 600; }
		frame.css( { width: width, height: h, transform: 'scale(' + k + ')', marginLeft: k === 1 ? ( room - width ) / 2 : 0 } );
		box.find( '.sls-prev' ).height( h * k );
	}
	frame.on( 'load', function () { scale(); setTimeout( scale, 800 ); } );
	$( window ).on( 'resize', scale );
	box.on( 'click', '.sls-width button', function () {
		width = parseInt( this.getAttribute( 'data-w' ), 10 );
		$( this ).addClass( 'is-on' ).siblings().removeClass( 'is-on' );
		scale(); setTimeout( scale, 400 );
	} );
	box.on( 'input change', '[name^="sls_o"]', function () {
		$( this ).siblings( 'output' ).text( this.value );
		if ( 'radio' === this.type ) { fit(); }
		soon();
	} );
	box.find( '.sls-colour' ).wpColorPicker( { change: function () { setTimeout( soon, 60 ); }, clear: soon } );
	form.on( 'submit', function () { box.find( '[name=sls_slides]' ).val( pack() ); } );
	box.find( '[name=sls_ready]' ).val( '1' );
	$( document ).on( 'click', '.sls-copy', function () {
		var b = $( this ), i = b.siblings( 'input' )[0], t = b.text();
		i.select();
		if ( navigator.clipboard ) { navigator.clipboard.writeText( i.value ); } else { document.execCommand( 'copy' ); }
		b.text( W.copied );
		setTimeout( function () { b.text( t ); }, 1600 );
	} );
	fit();
	draw();
}( jQuery ) );
