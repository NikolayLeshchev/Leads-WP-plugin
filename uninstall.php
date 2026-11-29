<?php

if(!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('leads_settings');    
delete_option('leads_db_version');    

global $wpdb;
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}leads" );