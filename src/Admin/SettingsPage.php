<?php
/**
 * Leads settings page.
 *
 * @package Leads
 */

namespace Leads\Admin;

/**
 * Registers the leads settings page.
 */
class SettingsPage {
	/**
	 * Register settings hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
	}

	/**
	 * Register the leads settings option.
	 *
	 * @return void
	 */
	public function register_settings(): void {
		register_setting(
			'leads-options',
			'leads_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
			)
		);
	}

	/**
	 * Sanitize the leads settings option.
	 *
	 * @param mixed $value Submitted option value.
	 * @return array
	 */
	public function sanitize_settings( $value ): array {
		$email = is_array( $value ) ? ( $value['notify_email'] ?? '' ) : '';

		return array(
			'notify_email' => sanitize_email( $email ),
		);
	}

	/**
	 * Register the settings submenu page.
	 *
	 * @return void
	 */
	public function add_menu_page(): void {
		add_submenu_page(
			'leads',
			'Leads Options',
			'Настройки',
			'manage_options',
			'leads-options',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public function render_page(): void {
		$settings = get_option( 'leads_settings', array() );
		$email    = is_array( $settings ) ? ( $settings['notify_email'] ?? '' ) : '';

		echo '<form method="post" action="options.php">';
		settings_fields( 'leads-options' );
		echo '<input type="email" name="leads_settings[notify_email]" value="' . esc_attr( $email ) . '" />';
		submit_button();
		echo '</form>';
	}
}
