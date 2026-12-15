<?php
/**
 * Built-in newsletter sign-up, used when no newsletter plugin shortcode is
 * set (Customize > SHIPA front page > Newsletter). Addresses are kept in the
 * option shipa_newsletter_subscribers and can be exported from
 * Tools > Export Personal Data and erased from Tools > Erase Personal Data.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

const SHIPA_SUBSCRIBERS_OPTION = 'shipa_newsletter_subscribers';

/**
 * Stored subscribers: email => subscription time (GMT, MySQL format).
 *
 * @return array<string, string>
 */
function shipa_newsletter_subscribers() {
	$list = get_option( SHIPA_SUBSCRIBERS_OPTION, array() );
	return is_array( $list ) ? $list : array();
}

/**
 * Handle the sign-up form (logged-in and logged-out visitors).
 */
function shipa_newsletter_subscribe() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'shipa_newsletter', $back );

	$result = 'invalid';
	// The "website" field is hidden from people; bots that fill it are ignored.
	$is_bot = ! empty( $_POST['website'] ); // phpcs:ignore WordPress.Security.NonceVerification -- checked below.
	if ( isset( $_POST['shipa_newsletter_nonce'] )
		&& wp_verify_nonce( sanitize_key( wp_unslash( $_POST['shipa_newsletter_nonce'] ) ), 'shipa_newsletter' )
	) {
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		if ( $is_bot ) {
			$result = 'subscribed';
		} elseif ( is_email( $email ) ) {
			$list = shipa_newsletter_subscribers();
			$key  = strtolower( $email );
			if ( ! isset( $list[ $key ] ) ) {
				$list[ $key ] = current_time( 'mysql', true );
				update_option( SHIPA_SUBSCRIBERS_OPTION, $list, false );
			}
			$result = 'subscribed';
		}
	}

	wp_safe_redirect( add_query_arg( 'shipa_newsletter', $result, $back ) . '#newsletter-signup' );
	exit;
}
add_action( 'admin_post_shipa_subscribe', 'shipa_newsletter_subscribe' );
add_action( 'admin_post_nopriv_shipa_subscribe', 'shipa_newsletter_subscribe' );

/**
 * Print the built-in sign-up form.
 */
function shipa_newsletter_form() {
	// phpcs:ignore WordPress.Security.NonceVerification -- display only.
	$status = isset( $_GET['shipa_newsletter'] ) ? sanitize_key( $_GET['shipa_newsletter'] ) : '';
	if ( 'subscribed' === $status ) {
		echo '<p class="newsletter-message" role="status">' . esc_html__( "You're on the list. Watch your inbox for the next drop.", 'shipa' ) . '</p>';
		return;
	}
	?>
	<form class="newsletter-form row g-3 justify-content-center" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="shipa_subscribe">
		<?php wp_nonce_field( 'shipa_newsletter', 'shipa_newsletter_nonce', false ); ?>
		<div class="newsletter-honeypot" aria-hidden="true">
			<label for="shipa-newsletter-website"><?php esc_html_e( 'Leave this field empty', 'shipa' ); ?></label>
			<input type="text" id="shipa-newsletter-website" name="website" tabindex="-1" autocomplete="off">
		</div>
		<div class="col-md-6 col-lg-5">
			<label for="shipa-newsletter-email" class="visually-hidden"><?php esc_html_e( 'Email address', 'shipa' ); ?></label>
			<input type="email" class="form-control form-control-lg newsletter-input" id="shipa-newsletter-email" name="email"
				placeholder="<?php esc_attr_e( 'Enter your email', 'shipa' ); ?>" autocomplete="email" required
				<?php echo 'invalid' === $status ? 'aria-invalid="true" aria-describedby="shipa-newsletter-error"' : ''; ?>>
			<?php if ( 'invalid' === $status ) : ?>
				<p id="shipa-newsletter-error" class="newsletter-error"><?php esc_html_e( 'Please enter a valid email address.', 'shipa' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="col-md-auto">
			<button type="submit" class="btn btn-lg btn-accent newsletter-submit"><?php esc_html_e( 'Subscribe', 'shipa' ); ?></button>
		</div>
	</form>
	<?php
}

/**
 * Personal data export: the subscription for this email, if any.
 *
 * @param string $email Email address.
 * @return array
 */
function shipa_newsletter_export( $email ) {
	$list = shipa_newsletter_subscribers();
	$key  = strtolower( $email );
	$data = array();
	if ( isset( $list[ $key ] ) ) {
		$data[] = array(
			'group_id'    => 'shipa-newsletter',
			'group_label' => __( 'Newsletter', 'shipa' ),
			'item_id'     => 'shipa-newsletter-' . md5( $key ),
			'data'        => array(
				array( 'name' => __( 'Email', 'shipa' ), 'value' => $key ),
				array( 'name' => __( 'Subscribed (UTC)', 'shipa' ), 'value' => $list[ $key ] ),
			),
		);
	}
	return array( 'data' => $data, 'done' => true );
}

/**
 * Personal data erasure: remove this email from the list.
 *
 * @param string $email Email address.
 * @return array
 */
function shipa_newsletter_erase( $email ) {
	$list    = shipa_newsletter_subscribers();
	$key     = strtolower( $email );
	$removed = isset( $list[ $key ] );
	if ( $removed ) {
		unset( $list[ $key ] );
		update_option( SHIPA_SUBSCRIBERS_OPTION, $list, false );
	}
	return array( 'items_removed' => $removed, 'items_retained' => false, 'messages' => array(), 'done' => true );
}

add_filter(
	'wp_privacy_personal_data_exporters',
	static function ( $exporters ) {
		$exporters['shipa-newsletter'] = array( 'exporter_friendly_name' => __( 'SHIPA newsletter', 'shipa' ), 'callback' => 'shipa_newsletter_export' );
		return $exporters;
	}
);
add_filter(
	'wp_privacy_personal_data_erasers',
	static function ( $erasers ) {
		$erasers['shipa-newsletter'] = array( 'eraser_friendly_name' => __( 'SHIPA newsletter', 'shipa' ), 'callback' => 'shipa_newsletter_erase' );
		return $erasers;
	}
);
