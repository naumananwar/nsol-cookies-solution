<?php
namespace NSOL_Cookie_Solution;

defined( 'ABSPATH' ) || exit;

class Gutenberg {

	public function register_block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		wp_register_script(
			'nsol-cookies-block-editor',
			NSOL_COOKIES_URL . 'admin/js/block.js',
			array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-i18n', 'wp-components' ),
			NSOL_COOKIES_VERSION
		);

		wp_register_style(
			'nsol-cookies-block-editor',
			NSOL_COOKIES_URL . 'admin/css/block-editor.css',
			array( 'wp-edit-blocks' ),
			NSOL_COOKIES_VERSION
		);

		register_block_type( 'nsol-cookies/cookie-declaration', array(
			'editor_script'   => 'nsol-cookies-block-editor',
			'editor_style'    => 'nsol-cookies-block-editor',
			'render_callback' => array( $this, 'render_cookie_declaration' ),
			'attributes'      => array(
				'show_categories' => array( 'type' => 'boolean', 'default' => true ),
				'searchable'      => array( 'type' => 'boolean', 'default' => true ),
				'compact'         => array( 'type' => 'boolean', 'default' => false ),
			),
		) );

		register_block_type( 'nsol-cookies/consent-preferences', array(
			'editor_script'   => 'nsol-cookies-block-editor',
			'editor_style'    => 'nsol-cookies-block-editor',
			'render_callback' => array( $this, 'render_consent_preferences' ),
			'attributes'      => array(),
		) );

		register_block_type( 'nsol-cookies/consent-status', array(
			'editor_script'   => 'nsol-cookies-block-editor',
			'editor_style'    => 'nsol-cookies-block-editor',
			'render_callback' => array( $this, 'render_consent_status' ),
			'attributes'      => array(
				'show_details' => array( 'type' => 'boolean', 'default' => true ),
			),
		) );

		register_block_type( 'nsol-cookies/privacy-shortcuts', array(
			'editor_script'   => 'nsol-cookies-block-editor',
			'editor_style'    => 'nsol-cookies-block-editor',
			'render_callback' => array( $this, 'render_privacy_shortcuts' ),
			'attributes'      => array(
				'show_preferences' => array( 'type' => 'boolean', 'default' => true ),
				'show_policy'      => array( 'type' => 'boolean', 'default' => true ),
				'show_declaration' => array( 'type' => 'boolean', 'default' => true ),
			),
		) );
	}

	public function render_cookie_declaration( $atts ) {
		$shortcode = new Shortcodes();
		return $shortcode->render_cookie_declaration( $atts );
	}

	public function render_consent_preferences( $atts ) {
		$shortcode = new Shortcodes();
		return $shortcode->render_consent_preferences( $atts );
	}

	public function render_consent_status( $atts ) {
		$shortcode = new Shortcodes();
		return $shortcode->render_consent_status( $atts );
	}

	public function render_privacy_shortcuts( $atts ) {
		$shortcode = new Shortcodes();
		return $shortcode->render_privacy_shortcuts( $atts );
	}
}
