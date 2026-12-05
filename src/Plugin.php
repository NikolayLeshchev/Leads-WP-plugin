<?php
/**
 * Leads plugin bootstrap.
 *
 * @package Leads
 */

namespace Leads;

use Leads\Admin\SettingsPage;
use Leads\Admin\LeadsPage;
use Leads\Repository\LeadRepositoryInterface;
use Leads\Rest\LeadsController;

/**
 * Wires the plugin modules together.
 */
class Plugin {
	/**
	 * Lead repository.
	 *
	 * @var LeadRepositoryInterface
	 */
	private LeadRepositoryInterface $lead_repository;

	/**
	 * Leads REST controller.
	 *
	 * @var LeadsController
	 */
	private LeadsController $leads_controller;

	/**
	 * Constructor.
	 *
	 * @param LeadRepositoryInterface $lead_repository Lead repository.
	 */
	public function __construct( LeadRepositoryInterface $lead_repository ) {
		$this->lead_repository  = $lead_repository;
		$this->leads_controller = new LeadsController( $this->lead_repository );
	}

	/**
	 * Register plugin hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'rest_api_init', array( $this->leads_controller, 'register_routes' ) );

		$leads_page = new LeadsPage( $this->lead_repository );
		$leads_page->register();
		$settings_page = new SettingsPage();
		$settings_page->register();
		add_action( 'leads_created', array( $this, 'flush_leads_cache' ) );
		add_action( 'leads_deleted', array( $this, 'flush_leads_cache' ) );

		add_action( 'init', array( $this, 'register_blocks' ) );
	}

	/**
	 * Register blocks built into the plugin.
	 *
	 * @return void
	 */
	public function register_blocks(): void {
		$dirs = glob( dirname( __DIR__ ) . '/build/*', GLOB_ONLYDIR );
		foreach ( $dirs ? $dirs : array() as $dir ) {
			register_block_type( $dir );
		}
	}

	/**
	 * Flush the cached leads list.
	 *
	 * @return void
	 */
	public function flush_leads_cache(): void {
		wp_cache_delete( LeadRepositoryInterface::CACHE_KEY, LeadRepositoryInterface::CACHE_GROUP );
	}
}
