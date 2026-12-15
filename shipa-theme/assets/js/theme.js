/**
 * SHIPA theme script. Bootstrap's bundle handles the navbar and dropdowns;
 * this only closes the mobile menu after a same-page link is followed.
 */
( function () {
	'use strict';

	const menu = document.getElementById( 'shipa-navbar' );
	if ( ! menu || ! window.bootstrap ) {
		return;
	}

	menu.addEventListener( 'click', function ( event ) {
		const link = event.target.closest( 'a[href^="#"]' );
		if ( link && ! link.matches( '[data-bs-toggle]' ) && menu.classList.contains( 'show' ) ) {
			window.bootstrap.Collapse.getOrCreateInstance( menu ).hide();
		}
	} );
}() );
