/* Slider designs. No libraries. */
( function () {
	'use strict';
	var calm = window.matchMedia && matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function start( box ) {
		if ( box.slsOn ) { return; }
		box.slsOn = true;
		var conf = JSON.parse( box.getAttribute( 'data-sls' ) || '{}' ),
			has = function ( n ) { return box.classList.contains( 'sls-' + n ); },
			all = function ( q ) { return [].slice.call( box.querySelectorAll( q ) ); },
			stage = box.querySelector( '.sls-stage' ),
			slides = all( '.sls-slide' ), dots = all( '.sls-dot' ), n = slides.length,
			play = box.querySelector( '.sls-play' ), next = box.querySelector( '.sls-next' ), prev = box.querySelector( '.sls-prev' ),
			cur = 0, timer = 0, stopped = calm, wait = {}, seen = true, left = 0, begun = 0;

		box.style.setProperty( '--n', n );
		if ( stopped ) { box.classList.add( 'is-stop' ); label(); }

		function label() {
			if ( ! play ) { return; }
			var a = play.getAttribute( 'data-now' ) || play.getAttribute( 'aria-label' );
			play.setAttribute( 'data-now', a );
			play.setAttribute( 'aria-label', stopped ? play.getAttribute( 'data-alt' ) : a );
		}
		function flip() {
			stopped = ! stopped;
			box.classList.toggle( 'is-stop', stopped );
			label();
			tick( true );
		}
		if ( play ) { play.addEventListener( 'click', flip ); }

		/* two rows that never stop */
		if ( has( 'wall' ) ) {
			all( '.sls-row' ).forEach( function ( row ) {
				var run = row.firstElementChild, k, c;
				run.style.setProperty( '--n', run.children.length );
				for ( k = 0; k < Math.max( 1, Math.ceil( 9 / run.children.length ) ); k++ ) {
					c = run.cloneNode( true );
					c.setAttribute( 'aria-hidden', 'true' );
					c.inert = true;
					[].forEach.call( c.querySelectorAll( 'a' ), function ( a ) { a.tabIndex = -1; } );
					row.appendChild( c );
				}
				[].forEach.call( row.querySelectorAll( 'img' ), function ( i ) { i.loading = 'eager'; } );
			} );
			return;
		}

		/* a strip that scrolls */
		if ( has( 'film' ) || has( 'parallax' ) ) { strip(); return; }

		function off( i ) {
			var d = ( ( i - cur ) % n + n ) % n;
			return has( 'deck' ) ? d : ( d > n / 2 ? d - n : d );
		}
		function paint( from ) {
			slides.forEach( function ( s, i ) {
				var d = off( i ), was = parseFloat( s.style.getPropertyValue( '--d' ) ) || 0, on = i === cur, reach = has( 'deck' ) ? 3 : 2;
				s.classList.toggle( 'is-jump', Math.abs( d - was ) > 1.5 && ! has( 'deck' ) && ( has( 'peek' ) || has( 'story' ) || has( 'flow' ) ) );
				s.classList.toggle( 'is-gone', has( 'deck' ) && i === from && from !== cur );
				s.style.setProperty( '--d', d );
				s.style.setProperty( '--s', d > 0 ? 1 : d < 0 ? -1 : 0 );
				s.classList.toggle( 'is-on', on );
				s.classList.toggle( 'is-prev', i === from && ! on );
				s.classList.toggle( 'is-far', Math.abs( d ) > reach );
				s.setAttribute( 'aria-hidden', on ? 'false' : 'true' );
				[].forEach.call( s.querySelectorAll( 'a,input,button' ), function ( e ) { e.tabIndex = on ? 0 : -1; } );
			} );
			if ( has( 'deck' ) && from !== cur && from !== undefined ) {
				var g = slides[ from ];
				setTimeout( function () {
					var p = g.querySelector( '.sls-pic' );
					p.style.transition = 'none'; g.classList.remove( 'is-gone' ); p.offsetWidth; p.style.transition = '';
				}, calm ? 0 : 720 );
			}
			dots.forEach( function ( b, i ) {
				b.classList.toggle( 'is-past', i < cur );
				if ( i === cur ) {
					b.setAttribute( 'aria-current', 'true' );
					if ( has( 'rail' ) && from !== undefined ) {
						var p = b.parentNode;
						p.scrollTo( { top: b.offsetTop - ( p.clientHeight - b.offsetHeight ) / 2, left: b.offsetLeft - p.offsetLeft - ( p.clientWidth - b.offsetWidth ) / 2, behavior: calm ? 'auto' : 'smooth' } );
					}
				} else { b.removeAttribute( 'aria-current' ); }
			} );
			if ( has( 'circle' ) && next && n > 1 ) {
				var pic = slides[ ( cur + 1 ) % n ].querySelector( '.sls-img' ).cloneNode(), o = next.querySelector( '.sls-img' );
				pic.alt = ''; pic.loading = 'eager'; pic.sizes = '180px';
				if ( o ) { o.remove(); }
				next.insertBefore( pic, next.firstChild );
			}
			var ahead = slides[ ( cur + 1 ) % n ].querySelector( '.sls-img' );
			if ( ahead && from !== undefined ) { ahead.loading = 'eager'; }
		}
		function go( i, user ) {
			i = ( i % n + n ) % n;
			if ( i === cur ) { return; }
			var from = cur;
			cur = i;
			box.classList.add( 'is-ready' );
			paint( from );
			tick( true );
			if ( user ) { stage.setAttribute( 'aria-live', 'polite' ); }
		}
		/* time left is kept while the mouse is on the slider */
		function tick( fresh ) {
			clearTimeout( timer );
			var hold = stopped || ! seen || document.hidden || wait.mouse || wait.key || wait.drag;
			box.classList.toggle( 'is-wait', !! hold );
			if ( ! conf.auto || n < 2 ) { return; }
			if ( fresh ) { left = conf.auto * 1000; } else if ( begun ) { left -= Date.now() - begun; }
			begun = 0;
			if ( hold ) { return; }
			begun = Date.now();
			timer = setTimeout( function () { stage.removeAttribute( 'aria-live' ); go( cur + 1 ); }, Math.max( 300, left ) );
		}
		if ( n > 1 ) {
			if ( next ) { next.addEventListener( 'click', function () { go( cur + 1, 1 ); } ); }
			if ( prev ) { prev.addEventListener( 'click', function () { go( cur - 1, 1 ); } ); }
			dots.forEach( function ( b, i ) {
				b.addEventListener( 'click', function () { go( i, 1 ); } );
				if ( has( 'index' ) ) { b.addEventListener( 'pointerenter', function ( e ) { if ( 'mouse' === e.pointerType ) { go( i ); } } ); }
			} );
			slides.forEach( function ( s, i ) {
				s.addEventListener( 'click', function ( e ) { if ( i !== cur && ! box.slsMoved && ! e.target.closest( 'a' ) ) { go( i, 1 ); } } );
			} );
			box.addEventListener( 'keydown', function ( e ) {
				if ( 'range' === e.target.type ) { return; }
				if ( 'ArrowRight' === e.key ) { go( cur + 1, 1 ); e.preventDefault(); }
				if ( 'ArrowLeft' === e.key ) { go( cur - 1, 1 ); e.preventDefault(); }
			} );
			swipe();
		}
		function swipe() {
			var x = null, y = 0;
			stage.addEventListener( 'pointerdown', function ( e ) {
				if ( e.button || 'range' === e.target.type || e.target.closest( 'button' ) ) { return; }
				x = e.clientX; y = e.clientY; box.slsMoved = false;
			} );
			window.addEventListener( 'pointerup', function ( e ) {
				if ( null === x ) { return; }
				var d = e.clientX - x, v = e.clientY - y;
				x = null;
				if ( Math.abs( d ) > 45 && Math.abs( d ) > Math.abs( v ) * 1.3 ) {
					box.slsMoved = true;
					setTimeout( function () { box.slsMoved = false; }, 50 );
					go( cur + ( d < 0 ? 1 : -1 ), 1 );
				}
			} );
			window.addEventListener( 'pointercancel', function () { x = null; } );
			stage.addEventListener( 'click', function ( e ) { if ( box.slsMoved ) { e.preventDefault(); } }, true );
			stage.style.touchAction = 'pan-y';
			/* touch: the browser may take over the pointer, so listen to touch as well */
			var tx = 0, ty = 0;
			stage.addEventListener( 'touchstart', function ( e ) { tx = e.touches[0].clientX; ty = e.touches[0].clientY; }, { passive: true } );
		}
		all( '.sls-range' ).forEach( function ( r ) {
			var s = r.parentNode, f = function () { s.style.setProperty( '--x', r.value + '%' ); };
			r.addEventListener( 'input', f );
			f();
		} );
		if ( conf.auto && n > 1 ) {
			box.classList.add( 'is-auto' );
			hold();
		}
		paint();
		tick( true );

		function hold() {
			box.addEventListener( 'pointerenter', function ( e ) { if ( 'mouse' === e.pointerType ) { wait.mouse = 1; tick(); } } );
			box.addEventListener( 'pointerleave', function () { wait.mouse = 0; tick(); } );
			box.addEventListener( 'focusin', function ( e ) { if ( e.target.matches( ':focus-visible' ) ) { wait.key = 1; tick(); } } );
			box.addEventListener( 'focusout', function () { wait.key = 0; tick(); } );
			document.addEventListener( 'visibilitychange', function () { tick(); } );
			if ( window.IntersectionObserver ) {
				new IntersectionObserver( function ( e ) { seen = e[ e.length - 1 ].isIntersecting; tick(); }, { threshold: 0.25 } ).observe( box );
			}
		}

		function strip() {
			var down = null, from = 0, speed = 0, lastX = 0, raf = 0, moved = 0;
			function max() { return stage.scrollWidth - stage.clientWidth; }
			function draw() {
				raf = 0;
				var m = max();
				box.style.setProperty( '--v', m > 0 ? Math.max( 0.08, stage.clientWidth / stage.scrollWidth ) : 1 );
				box.style.setProperty( '--p', m > 0 ? Math.abs( stage.scrollLeft ) / m : 0 );
				if ( has( 'parallax' ) && ! calm ) {
					var w = stage.clientWidth, a = stage.getBoundingClientRect().left;
					slides.forEach( function ( s ) {
						var r = s.getBoundingClientRect(), c = ( r.left - a + r.width / 2 - w / 2 ) / ( ( w + r.width ) / 2 );
						s.style.setProperty( '--x', Math.max( -1, Math.min( 1, c ) ).toFixed( 3 ) );
					} );
				}
			}
			function soon() { if ( ! raf ) { raf = requestAnimationFrame( draw ); } }
			function step( d ) {
				var a = stage.getBoundingClientRect().left, at = 0, best = 1e9;
				slides.forEach( function ( s, i ) { var b = Math.abs( s.getBoundingClientRect().left - a ); if ( b < best ) { best = b; at = i; } } );
				var to = at + d, end = Math.abs( stage.scrollLeft ) >= max() - 4;
				if ( d > 0 && end ) { to = 0; }
				if ( to < 0 ) { stage.scrollTo( { left: max(), behavior: calm ? 'auto' : 'smooth' } ); return; }
				to = Math.min( n - 1, to );
				stage.scrollBy( { left: slides[ to ].getBoundingClientRect().left - a, behavior: calm ? 'auto' : 'smooth' } );
			}
			stage.addEventListener( 'scroll', soon, { passive: true } );
			window.addEventListener( 'resize', soon );
			window.addEventListener( 'load', soon );
			all( 'img' ).forEach( function ( i ) { i.addEventListener( 'load', soon ); } );
			if ( next ) { next.addEventListener( 'click', function () { step( 1 ); tick( true ); } ); }
			if ( prev ) { prev.addEventListener( 'click', function () { step( -1 ); tick( true ); } ); }
			stage.addEventListener( 'pointerdown', function ( e ) {
				if ( 'mouse' !== e.pointerType || e.button ) { return; }
				down = e.clientX; from = stage.scrollLeft; lastX = down; speed = 0; moved = 0;
			} );
			window.addEventListener( 'pointermove', function ( e ) {
				if ( null === down ) { return; }
				speed = e.clientX - lastX; lastX = e.clientX; moved = Math.abs( e.clientX - down );
				if ( moved > 5 ) { box.classList.add( 'is-drag' ); }
				stage.scrollLeft = from - ( e.clientX - down );
			} );
			window.addEventListener( 'pointerup', function () {
				if ( null === down ) { return; }
				down = null;
				setTimeout( function () { box.classList.remove( 'is-drag' ); moved = 0; }, 30 );
				if ( calm ) { return; }
				( function glide() {
					if ( null !== down || Math.abs( speed ) < 0.6 ) { return; }
					stage.scrollLeft -= speed; speed *= 0.94;
					requestAnimationFrame( glide );
				}() );
			} );
			stage.addEventListener( 'click', function ( e ) { if ( moved > 5 ) { e.preventDefault(); e.stopPropagation(); } }, true );
			stage.addEventListener( 'dragstart', function ( e ) { e.preventDefault(); } );
			go = function () { step( 1 ); tick( true ); };
			if ( conf.auto && n > 1 ) { hold(); stage.addEventListener( 'touchstart', function () { wait.key = 1; tick(); }, { passive: true } ); }
			draw();
			tick( true );
		}
	}

	function scan( root ) { [].forEach.call( ( root || document ).querySelectorAll( '.sls' ), start ); }
	if ( 'loading' === document.readyState ) { document.addEventListener( 'DOMContentLoaded', function () { scan(); } ); } else { scan(); }
	window.slsScan = scan;
	window.addEventListener( 'elementor/frontend/init', function () {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/slider-slideshow.default', function ( $e ) { scan( $e[0] ); } );
	} );
}() );
