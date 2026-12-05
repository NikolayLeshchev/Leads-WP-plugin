<?php
/**
 * Plugin installation routines.
 *
 * @package Leads
 */

namespace Leads;

const DB_VERSION = '1.0.0';

/**
 * Handles plugin activation and database schema.
 */
class Installer {
	/**
	 * Create or update the leads database table.
	 *
	 * @return void
	 */
	public static function activate(): void {
		global $wpdb;
		$table           = $wpdb->prefix . 'leads';
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(191) NOT NULL,
            email VARCHAR(191) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY status_created (status, created_at)
        ) $charset_collate;";
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
		update_option( 'leads_db_version', DB_VERSION );
	}
}
