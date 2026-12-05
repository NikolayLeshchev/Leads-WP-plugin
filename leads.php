<?php
/**
 * Plugin Name: Leads
 * Description: Plugin for leads
 * Version: 1.0.1
 * Author: Mikalai
 * Text Domain: leads
 * Requires at least: 6.0
 * Requires PHP: 8.2
 *
 * @package Leads
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>Выполните composer install</p></div>';
		}
	);
	return;
}

require_once __DIR__ . '/vendor/autoload.php';

register_activation_hook( __FILE__, array( \Leads\Installer::class, 'activate' ) );

add_action(
	'plugins_loaded',
	function () {
		global $wpdb;
		$lead_repository = new \Leads\Repository\WpdbLeadRepository( $wpdb, 'leads' );
		$plugin          = new \Leads\Plugin( $lead_repository );
		$plugin->register();
	}
);

register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'leads_daily_cleanup' );
	}
);
