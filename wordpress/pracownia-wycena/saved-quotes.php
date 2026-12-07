<?php
/** Private saved estimates for signed-in WordPress users. */

add_action( 'init', function () {
	register_post_type( 'prw_saved_quote', array(
		'public'       => false,
		'show_ui'      => false,
		'show_in_rest' => false,
		'supports'     => array( 'title', 'author' ),
	) );
} );

function prw_quote_total( $pages, $settings ) {
	return (int) $settings['base_price'] + max( 0, $pages - (int) $settings['included_pages'] ) * (int) $settings['extra_page_price'];
}

function prw_pages_label( $pages ) {
	if ( 1 === $pages ) { return 'podstrona'; }
	if ( $pages % 10 >= 2 && $pages % 10 <= 4 && ( $pages % 100 < 12 || $pages % 100 > 14 ) ) { return 'podstrony'; }
	return 'podstron';
}

function prw_quote_owned_by( $quote, $user_id ) {
	return $quote && 'prw_saved_quote' === $quote->post_type && (int) $quote->post_author === (int) $user_id;
}

function prw_saved_quote_redirect() {
	wp_safe_redirect( ( wp_get_referer() ?: home_url( '/' ) ) . '#wycena' );
	exit;
}

function prw_require_quote_user( $nonce_action ) {
	if ( ! is_user_logged_in() || ! check_admin_referer( $nonce_action ) ) {
		wp_die( 'Brak dostępu do zapisanych wycen.', '', array( 'response' => 403 ) );
	}
	return get_current_user_id();
}

add_action( 'admin_post_prw_save_quote', function () {
	$user_id  = prw_require_quote_user( 'prw_save_quote' );
	$settings = prw_quote_settings();
	$pages    = absint( wp_unslash( $_POST['pages'] ?? 0 ) );
	$quote_id = absint( wp_unslash( $_POST['quote_id'] ?? 0 ) );
	if ( $pages < 1 || $pages > (int) $settings['max_pages'] ) {
		wp_die( 'Niepoprawna liczba podstron.', '', array( 'response' => 400 ) );
	}
	if ( $quote_id ) {
		if ( ! prw_quote_owned_by( get_post( $quote_id ), $user_id ) ) {
			wp_die( 'Ta wycena nie należy do Ciebie.', '', array( 'response' => 403 ) );
		}
		wp_update_post( array( 'ID' => $quote_id, 'post_title' => 'Wycena: ' . $pages . ' podstron' ) );
	} else {
		$quote_id = wp_insert_post( array(
			'post_type'   => 'prw_saved_quote',
			'post_status' => 'publish',
			'post_author' => $user_id,
			'post_title'  => 'Wycena: ' . $pages . ' podstron',
		), true );
	}
	if ( ! is_wp_error( $quote_id ) && $quote_id ) {
		update_post_meta( $quote_id, '_prw_pages', $pages );
	}
	prw_saved_quote_redirect();
} );

add_action( 'admin_post_prw_delete_quote', function () {
	$user_id  = prw_require_quote_user( 'prw_delete_quote' );
	$quote_id = absint( wp_unslash( $_POST['quote_id'] ?? 0 ) );
	if ( ! prw_quote_owned_by( get_post( $quote_id ), $user_id ) ) {
		wp_die( 'Ta wycena nie należy do Ciebie.', '', array( 'response' => 403 ) );
	}
	wp_trash_post( $quote_id );
	prw_saved_quote_redirect();
} );

function prw_render_saved_quotes( $settings ) {
	if ( ! is_user_logged_in() ) {
		return '';
	}
	$quotes = get_posts( array(
		'post_type'      => 'prw_saved_quote',
		'post_status'    => 'publish',
		'author'         => get_current_user_id(),
		'posts_per_page' => -1,
	) );
	ob_start();
	?>
	<section class="prw-saved-quotes" aria-label="Moje wyceny">
		<h3>Moje wyceny</h3>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="prw_save_quote">
			<?php wp_nonce_field( 'prw_save_quote' ); ?>
			<input class="prw-save-pages" type="hidden" name="pages" value="<?php echo esc_attr( $settings['included_pages'] ); ?>">
			<button class="button" type="submit">Zapisz bieżącą wycenę</button>
		</form>
		<?php if ( ! $quotes ) : ?>
			<p>Nie masz jeszcze zapisanych wycen.</p>
		<?php endif; ?>
		<?php foreach ( $quotes as $quote ) : ?>
			<?php $pages = (int) get_post_meta( $quote->ID, '_prw_pages', true ); ?>
			<div class="prw-saved-item">
				<p><?php echo esc_html( $pages . ' ' . prw_pages_label( $pages ) ); ?> — <?php echo esc_html( number_format( prw_quote_total( $pages, $settings ), 0, ',', ' ' ) ); ?> zł</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="prw_save_quote"><input type="hidden" name="quote_id" value="<?php echo esc_attr( $quote->ID ); ?>">
					<?php wp_nonce_field( 'prw_save_quote' ); ?>
					<label>Liczba podstron <input type="number" name="pages" min="1" max="<?php echo esc_attr( $settings['max_pages'] ); ?>" value="<?php echo esc_attr( $pages ); ?>" required></label>
					<button type="submit">Zmień</button>
				</form>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="prw_delete_quote"><input type="hidden" name="quote_id" value="<?php echo esc_attr( $quote->ID ); ?>">
					<?php wp_nonce_field( 'prw_delete_quote' ); ?>
					<button type="submit">Usuń</button>
				</form>
			</div>
		<?php endforeach; ?>
		<p class="calculator-footnote">Kwoty zapisanych wycen są przeliczane według bieżących cen studia.</p>
	</section>
	<?php
	return ob_get_clean();
}
