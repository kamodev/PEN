/**
 * Browser smoke test for the PEN theme.
 *
 * Runs against a local test site (bin/test-server.sh), with the demo content:
 *
 *   WITH_WOOCOMMERCE=1 bin/test-server.sh      # in one terminal
 *   npm run test:smoke                         # in another
 *
 * Settings (environment variables):
 *   PEN_URL     Site URL                 (default http://localhost:8080)
 *   PEN_USER    Admin user name          (default admin)
 *   PEN_PASS    Admin password           (default admin)
 *   PEN_CHROME  Chrome/Chromium binary   (default: Playwright's own browser)
 *
 * The admin checks save the Menus tab once and then restore the earlier value.
 */
import { chromium } from 'playwright';

const BASE = ( process.env.PEN_URL || 'http://localhost:8080' ).replace(
	/\/$/,
	''
);
const USER = process.env.PEN_USER || 'admin';
const PASS = process.env.PEN_PASS || 'admin';

const PAGES = [
	'/',
	'/classes/',
	'/classes/?when=past',
	'/instructors/',
	'/resources/',
	'/about/',
	'/?s=kit',
	'/this-page-does-not-exist/',
];
const PHP_ERROR =
	/<b>(Warning|Notice|Deprecated|Fatal error)<\/b>:|PHP (Warning|Notice|Deprecated|Fatal error)/;

let failures = 0;
function check( ok, label, detail = '' ) {
	console.log(
		`${ ok ? 'ok  ' : 'FAIL' }  ${ label }${ ! ok && detail ? ` — ${ detail }` : '' }`
	);
	if ( ! ok ) {
		failures++;
	}
}

const browser = await chromium.launch( {
	executablePath: process.env.PEN_CHROME || undefined,
} );

for ( const section of [ frontEnd, headerControls, shop, admin ] ) {
	try {
		await section();
	} catch ( e ) {
		check(
			false,
			`${ section.name } finished`,
			e.message.split( '\n' )[ 0 ]
		);
	}
}
await browser.close();

console.log(
	failures ? `\n${ failures } check(s) failed.` : '\nAll checks passed.'
);
process.exit( failures ? 1 : 0 );

/* Pages ---------------------------------------------------------------------- */

async function frontEnd() {
	const page = await browser.newPage( {
		viewport: { width: 390, height: 860 },
	} );
	const errors = [];
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );

	for ( const path of PAGES ) {
		const res = await page.goto( BASE + path, { waitUntil: 'load' } );
		const html = await page.content();
		const expected = path.includes( 'does-not-exist' ) ? 404 : 200;
		check(
			res.status() === expected,
			`${ path } returns ${ expected }`,
			`got ${ res.status() }`
		);
		check(
			! PHP_ERROR.test( html ),
			`${ path } has no PHP errors`,
			( html.match( PHP_ERROR ) || [] )[ 0 ]
		);
		const width = await page.evaluate(
			() => document.documentElement.scrollWidth
		);
		check(
			width <= 390,
			`${ path } fits a 390px phone`,
			`page is ${ width }px wide`
		);
	}
	check(
		errors.length === 0,
		'no script errors on the front end',
		errors.join( '; ' )
	);

	// Every "Find a Class" link goes to the same place.
	await page.setViewportSize( { width: 1440, height: 900 } );
	await page.goto( BASE + '/', { waitUntil: 'load' } );
	const targets = await page.evaluate( () =>
		[ ...document.querySelectorAll( 'a' ) ]
			.filter( ( a ) => /^\s*find a class\s*$/i.test( a.textContent ) )
			.map( ( a ) => a.href )
	);
	check(
		targets.length >= 2,
		'homepage has Find a Class links',
		`found ${ targets.length }`
	);
	check(
		new Set( targets ).size === 1,
		'all Find a Class links match',
		[ ...new Set( targets ) ].join( ', ' )
	);
	await page.close();
}

/* Mobile menu, search, announcement bar, back to top ------------------------- */

async function headerControls() {
	const page = await browser.newPage( {
		viewport: { width: 390, height: 860 },
	} );
	await page.goto( BASE + '/', { waitUntil: 'load' } );
	const toggle = page.locator( '.pen-menu-toggle' );

	await toggle.click();
	check(
		( await toggle.getAttribute( 'aria-expanded' ) ) === 'true',
		'menu button opens the mobile menu'
	);
	await page.keyboard.press( 'Escape' );
	check(
		( await toggle.getAttribute( 'aria-expanded' ) ) === 'false' &&
			( await page.evaluate( () =>
				document.activeElement.classList.contains( 'pen-menu-toggle' )
			) ),
		'Escape closes the menu and returns focus to its button'
	);

	await toggle.click();
	await page.setViewportSize( { width: 1440, height: 900 } );
	await page.waitForTimeout( 100 );
	check(
		! ( await page.evaluate( () =>
			document.body.classList.contains( 'pen-nav-open' )
		) ),
		'widening the window closes the mobile menu (page scrolls again)'
	);

	const search = page.locator( '.pen-search-toggle' );
	if ( await search.count() ) {
		await search.click();
		check(
			await page.evaluate( () =>
				document.activeElement.matches(
					'#pen-search-panel input[type="search"]'
				)
			),
			'search button opens the panel and focuses the field'
		);
		await page.keyboard.press( 'Escape' );
		check(
			await page.evaluate(
				() =>
					document.getElementById( 'pen-search-panel' ).hidden &&
					document.activeElement.classList.contains(
						'pen-search-toggle'
					)
			),
			'Escape closes search and returns focus to its button'
		);
	}

	const close = page.locator( '.pen-announcement__close' );
	if ( await close.count() ) {
		await close.click();
		// Load the next page without main.js: only the inline header check can hide the bar.
		await page.route( '**/assets/js/main.js*', ( route ) => route.abort() );
		await page.goto( BASE + '/about/', { waitUntil: 'load' } );
		check(
			await page.evaluate( () =>
				document
					.getElementById( 'pen-announcement' )
					.classList.contains( 'is-hidden' )
			),
			'a dismissed announcement stays hidden from the first paint'
		);
		await page.unroute( '**/assets/js/main.js*' );
	}

	await page.goto( BASE + '/', { waitUntil: 'load' } );
	await page.evaluate( () =>
		window.scrollTo( 0, document.body.scrollHeight )
	);
	const toTop = page.locator( '.pen-to-top' );
	if ( await toTop.count() ) {
		await toTop.waitFor( { state: 'visible' } );
		await toTop.focus();
		await page.keyboard.press( 'Enter' );
		check(
			await page.evaluate( () =>
				document.activeElement.classList.contains( 'pen-header' )
			),
			'back to top moves keyboard focus to the header'
		);
	}
	await page.close();
}

/* WooCommerce affiliate products --------------------------------------------- */

async function shop() {
	const page = await browser.newPage();
	const res = await page.goto( BASE + '/shop/', { waitUntil: 'load' } );
	if ( res.status() !== 200 ) {
		console.log( 'skip  WooCommerce checks (no /shop/ page)' );
		await page.close();
		return;
	}
	const affiliate = await page.evaluate( () => {
		const link = [
			...document.querySelectorAll(
				'li.product a.woocommerce-LoopProduct-link'
			),
		].find( ( a ) => a.target === '_blank' );
		return link && { href: link.href, rel: link.rel };
	} );
	if ( ! affiliate ) {
		console.log( 'skip  affiliate product checks (none in the shop)' );
		await page.close();
		return;
	}
	check(
		/sponsored/.test( affiliate.rel ),
		'affiliate products link out with rel="sponsored"',
		affiliate.rel
	);
	check(
		! affiliate.href.startsWith( BASE ),
		'affiliate products link to the partner store',
		affiliate.href
	);
	await page.close();
}

/* Admin: Menus tab ------------------------------------------------------------ */

async function admin() {
	const page = await browser.newPage( {
		viewport: { width: 1440, height: 1000 },
	} );
	const errors = [];
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );

	await page.goto( BASE + '/wp-login.php' );
	await page.fill( '#user_login', USER );
	await page.fill( '#user_pass', PASS );
	await Promise.all( [
		page.waitForURL( /wp-admin/, { waitUntil: 'commit', timeout: 120000 } ),
		page.click( '#wp-submit' ),
	] );

	for ( const tab of [
		'layout',
		'colors',
		'menus',
		'display',
		'integrations',
	] ) {
		await page.goto(
			`${ BASE }/wp-admin/themes.php?page=pen-settings&tab=${ tab }`,
			{ waitUntil: 'load' }
		);
		check(
			! PHP_ERROR.test( await page.content() ),
			`Theme Settings → ${ tab } has no PHP errors`
		);
	}

	// Menu editor: add, move and remove keep the input names numbered in order.
	await page.goto(
		`${ BASE }/wp-admin/themes.php?page=pen-settings&tab=menus`,
		{
			waitUntil: 'load',
		}
	);
	const editor = page.locator( '.pen-menu-editor' ).first();
	const names = () =>
		editor.evaluate( ( el ) =>
			[ ...el.querySelectorAll( 'tbody tr' ) ].map(
				( tr ) => tr.querySelector( 'input[type="text"]' ).name
			)
		);
	const before = ( await names() ).length;
	await editor.locator( '.pen-menu-add' ).click();
	await editor.locator( 'tbody tr' ).last().locator( '.pen-menu-up' ).click();
	await editor
		.locator( 'tbody tr' )
		.first()
		.locator( '.pen-menu-remove' )
		.click();
	const after = await names();
	check( after.length === before, 'menu rows can be added and removed' );
	check(
		after.every( ( name, i ) => name.includes( `][${ i }][label]` ) ),
		'menu rows stay numbered in screen order',
		after.join( ' ' )
	);
	check(
		await page.evaluate( () =>
			document.activeElement.classList.contains( 'pen-menu-remove' )
		),
		'removing a row keeps keyboard focus in the table'
	);

	// "A WordPress menu" saves and shows as selected (a stored value, not display text).
	const source = page.locator( '#pen-source-primary' );
	const original = await source.inputValue();
	await page.reload( { waitUntil: 'load' } );
	await source.selectOption( 'wordpress' );
	await Promise.all( [ page.waitForNavigation(), page.click( '#submit' ) ] );
	check(
		( await source.inputValue() ) === 'wordpress',
		'header menu can be set to a WordPress menu'
	);
	await source.selectOption( original );
	await Promise.all( [ page.waitForNavigation(), page.click( '#submit' ) ] );
	check(
		( await source.inputValue() ) === original,
		'header menu setting restored'
	);

	check(
		errors.length === 0,
		'no script errors in Theme Settings',
		errors.join( '; ' )
	);
	await page.close();
}
