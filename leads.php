<?php
/*
Plugin Name: Leads
Description: Plugin for leads
Version: 1.0.1
Author: Mikalai
Text Domain: leads
Requires at least: 6.0
Requires PHP: 8.2
*/

if(!defined('ABSPATH')) exit;

require_once __DIR__ . '/vendor/autoload.php';

function leads_install() {
    global $wpdb;
    $table = $wpdb->prefix . 'leads';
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
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    update_option( 'leads_db_version', '1.0.0' );
}

register_activation_hook( __FILE__, 'leads_install' );


function leads_insert( string $name, string $email ): int {
    global $wpdb;
    $wpdb->insert( $wpdb->prefix . 'leads', [
        'name' => $name,
        'email' => $email,
        'status' => 'new',
        'created_at' => current_time( 'mysql', true ),
    ], [ '%s', '%s', '%s', '%s' ] );
    return $wpdb->insert_id;
}

function leads_latest( int $limit = 10 ): array {
    global $wpdb;
    $leads = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}leads ORDER BY created_at DESC LIMIT %d", $limit ), ARRAY_A );
    return $leads;
}