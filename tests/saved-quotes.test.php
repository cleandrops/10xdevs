<?php
// Isolated checks for the ownership boundary and server-side quote calculation.
define( 'ABSPATH', __DIR__ );
function add_action() {}
require __DIR__ . '/../wordpress/pracownia-wycena/saved-quotes.php';

$own   = (object) array( 'post_type' => 'prw_saved_quote', 'post_author' => 7 );
$other = (object) array( 'post_type' => 'prw_saved_quote', 'post_author' => 8 );
$wrong = (object) array( 'post_type' => 'post', 'post_author' => 7 );
if ( ! prw_quote_owned_by( $own, 7 ) || prw_quote_owned_by( $other, 7 ) || prw_quote_owned_by( $wrong, 7 ) || prw_quote_owned_by( null, 7 ) ) {
	throw new RuntimeException( 'Odczyt lub zmiana cudzej wyceny nie może przejść sprawdzenia właściciela.' );
}
$settings = array( 'base_price' => 1500, 'included_pages' => 1, 'extra_page_price' => 300 );
if ( 1500 !== prw_quote_total( 1, $settings ) || 2100 !== prw_quote_total( 3, $settings ) ) {
	throw new RuntimeException( 'Zapisana wycena musi stosować tę samą regułę co kalkulator.' );
}
if ( 'podstrona' !== prw_pages_label( 1 ) || 'podstrony' !== prw_pages_label( 3 ) || 'podstron' !== prw_pages_label( 12 ) ) {
	throw new RuntimeException( 'Liczba podstron musi mieć poprawną odmianę.' );
}
echo "OK: tylko właściciel ma dostęp; zapisane wyceny mają właściwą kwotę\n";
