<?php
/*
 * Plugin Name: First Plugin
 * Description: My first plugin.
 * Version: 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// [hello name="Sara"]
function fp_hello( $atts ) {
	$atts = shortcode_atts( array( 'name' => 'friend' ), $atts );
	return '<p>Hello, ' . esc_html( $atts['name'] ) . '!</p>';
}
add_shortcode( 'hello', 'fp_hello' );

// message at the end of posts
function fp_after_post( $content ) {
	if ( is_single() ) {
		$content .= '<p><em>' . esc_html( get_option( 'fp_message', 'Thanks for reading!' ) ) . '</em></p>';
	}
	return $content;
}
add_filter( 'the_content', 'fp_after_post' );

// settings page
function fp_menu() {
	add_options_page( 'First Plugin', 'First Plugin', 'manage_options', 'first-plugin', 'fp_settings_page' );
}
add_action( 'admin_menu', 'fp_menu' );

function fp_settings() {
	register_setting( 'fp_settings', 'fp_message', array( 'sanitize_callback' => 'sanitize_text_field' ) );
}
add_action( 'admin_init', 'fp_settings' );

function fp_settings_page() {
	?>
	<div class="wrap">
		<h1>First Plugin</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'fp_settings' ); ?>
			<p>
				<label>Message after posts</label><br>
				<input type="text" name="fp_message" value="<?php echo esc_attr( get_option( 'fp_message', 'Thanks for reading!' ) ); ?>">
			</p>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
