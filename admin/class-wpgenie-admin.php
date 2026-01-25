<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPGenie_Admin {

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
	}

	public function register_menu() {

		add_menu_page(
			'WPGenie',
			'WPGenie',
			'manage_options',
			'wpgenie',
			[ $this, 'render_general_page' ],
			'dashicons-book',
			30
		);

		add_submenu_page(
			'wpgenie',
			'기본 설정',
			'기본 설정',
			'manage_options',
			'wpgenie',
			[ $this, 'render_general_page' ]
		);
	}

	public function register_settings() {

		register_setting(
			'wpgenie_settings',
			'wpgenie_ttbkey',
			[
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'show_in_rest' => true,
			]
		);

		register_setting(
			'wpgenie_settings',
			'wpgenie_default_template',
			[
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => 'default',
				'show_in_rest' => true,
			]
		);
	}

	public function render_general_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		require WPGENIE_PATH . 'admin/views/settings-general.php';
	}
}
