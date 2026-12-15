<?php
/**
 * Customizer settings for the front page and footer
 * (Appearance > Customize > SHIPA front page).
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function shipa_customize_register( $wp_customize ) {
	$defaults = shipa_defaults();

	$wp_customize->add_panel(
		'shipa_front',
		array(
			'title'    => __( 'SHIPA front page', 'shipa' ),
			'priority' => 30,
		)
	);

	$text = function ( $section, $key, $label, $type = 'text' ) use ( $wp_customize, $defaults ) {
		$wp_customize->add_setting(
			'shipa_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'url' === $type ? 'esc_url_raw' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			)
		);
		$wp_customize->add_control(
			'shipa_' . $key,
			array(
				'label'   => $label,
				'section' => $section,
				'type'    => $type,
			)
		);
	};

	$image = function ( $section, $key, $label ) use ( $wp_customize ) {
		$wp_customize->add_setting(
			'shipa_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'shipa_' . $key,
				array(
					'label'     => $label,
					'section'   => $section,
					'mime_type' => 'image',
				)
			)
		);
	};

	// Hero.
	$wp_customize->add_section( 'shipa_hero', array( 'title' => __( 'Hero', 'shipa' ), 'panel' => 'shipa_front' ) );
	$text( 'shipa_hero', 'hero_heading', __( 'Heading', 'shipa' ) );
	$text( 'shipa_hero', 'hero_text', __( 'Text', 'shipa' ), 'textarea' );
	$text( 'shipa_hero', 'hero_button_label', __( 'Button label', 'shipa' ) );
	$text( 'shipa_hero', 'hero_button_url', __( 'Button link (empty: the shop)', 'shipa' ), 'url' );
	$image( 'shipa_hero', 'hero_image', __( 'Background image', 'shipa' ) );

	// Collections.
	$wp_customize->add_section(
		'shipa_collections',
		array(
			'title'       => __( 'Collections', 'shipa' ),
			'panel'       => 'shipa_front',
			'description' => __( 'Three promo cards. Clear a card\'s title to hide it; clear all three to hide the section.', 'shipa' ),
		)
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: %d: collection card number. */
		$card = sprintf( __( 'Card %d', 'shipa' ), $i );
		$text( 'shipa_collections', "collection_{$i}_title", $card . ': ' . __( 'title', 'shipa' ) );
		$text( 'shipa_collections', "collection_{$i}_tagline", $card . ': ' . __( 'tagline', 'shipa' ) );
		$text( 'shipa_collections', "collection_{$i}_cta", $card . ': ' . __( 'link text', 'shipa' ) );
		$text( 'shipa_collections', "collection_{$i}_url", $card . ': ' . __( 'link (empty: the shop)', 'shipa' ), 'url' );
		$image( 'shipa_collections', "collection_{$i}_image", $card . ': ' . __( 'image', 'shipa' ) );
	}

	// Newsletter.
	$wp_customize->add_section(
		'shipa_newsletter',
		array(
			'title'       => __( 'Newsletter', 'shipa' ),
			'panel'       => 'shipa_front',
			'description' => __( 'To use a newsletter plugin (for example MailPoet or Mailchimp for WP), paste its sign-up form shortcode. Without one, the theme\'s own form saves addresses to the site; export or erase them under Tools > Export / Erase Personal Data.', 'shipa' ),
		)
	);
	$text( 'shipa_newsletter', 'newsletter_heading', __( 'Heading', 'shipa' ) );
	$text( 'shipa_newsletter', 'newsletter_text', __( 'Text', 'shipa' ), 'textarea' );
	$text( 'shipa_newsletter', 'newsletter_shortcode', __( 'Form shortcode', 'shipa' ) );

	// Footer.
	$wp_customize->add_section( 'shipa_footer', array( 'title' => __( 'Footer', 'shipa' ), 'panel' => 'shipa_front' ) );
	$text( 'shipa_footer', 'footer_tagline', __( 'Tagline under the logo', 'shipa' ) );
}
add_action( 'customize_register', 'shipa_customize_register', 20 );
