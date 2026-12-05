<?php
/**
 * Database-backed lead repository.
 *
 * @package Leads
 */

namespace Leads\Repository;

use Leads\Domain\Lead;
use Leads\Repository\LeadRepositoryInterface;

/**
 * Stores leads in a custom WordPress database table.
 */
class WpdbLeadRepository implements LeadRepositoryInterface {
	/**
	 * WordPress database connection.
	 *
	 * @var \wpdb
	 */
	private \wpdb $wpdb;

	/**
	 * Fully-prefixed leads table name.
	 *
	 * @var string
	 */
	private string $table;

	/**
	 * Constructor.
	 *
	 * @param \wpdb  $wpdb  WordPress database connection.
	 * @param string $table Unprefixed table name.
	 */
	public function __construct( \wpdb $wpdb, string $table ) {
		$this->wpdb  = $wpdb;
		$this->table = $wpdb->prefix . $table;
	}

	/**
	 * Find a lead by ID.
	 *
	 * @param int $id Lead ID.
	 * @return Lead|null
	 */
	public function find( int $id ): ?Lead {
		$cache_key = 'lead_' . $id;
		$row       = wp_cache_get( $cache_key, LeadRepositoryInterface::CACHE_GROUP );
		if ( false === $row ) {
			$wpdb = $this->wpdb;
			$row  = $wpdb->get_row(
				$wpdb->prepare( 'SELECT * FROM %i WHERE id = %d', $this->table, $id ),
				ARRAY_A
			);
			if ( ! is_array( $row ) ) {
				return null;
			}
			wp_cache_set( $cache_key, $row, LeadRepositoryInterface::CACHE_GROUP, HOUR_IN_SECONDS );
		}

		return Lead::from_row( $row );
	}

	/**
	 * Get the latest leads.
	 *
	 * @param int $limit Maximum number of leads to return.
	 * @return Lead[]
	 */
	public function latest( int $limit = 10 ): array {
		$wpdb = $this->wpdb;
		$rows = wp_cache_get( LeadRepositoryInterface::CACHE_KEY, LeadRepositoryInterface::CACHE_GROUP );
		if ( ! is_array( $rows ) ) {
			$rows = $wpdb->get_results(
				$wpdb->prepare( 'SELECT * FROM %i ORDER BY created_at DESC LIMIT %d', $this->table, 50 ),
				ARRAY_A
			);
			if ( ! is_array( $rows ) ) {
				return array();
			}
			wp_cache_set( LeadRepositoryInterface::CACHE_KEY, $rows, LeadRepositoryInterface::CACHE_GROUP, HOUR_IN_SECONDS );
		}

		return array_map( fn( $row ) => Lead::from_row( $row ), array_slice( $rows, 0, $limit ) );
	}

	/**
	 * Persist a lead.
	 *
	 * @param Lead $lead Lead to save.
	 * @return int
	 */
	public function save( Lead $lead ): int {
		$this->wpdb->insert(
			$this->table,
			array(
				'name'       => $lead->name,
				'email'      => $lead->email,
				'status'     => $lead->status,
				'created_at' => current_time( 'mysql', true ),
			),
			array( '%s', '%s', '%s', '%s' )
		);
		$id = (int) $this->wpdb->insert_id;
		wp_cache_delete( 'lead_' . $id, LeadRepositoryInterface::CACHE_GROUP );
		wp_cache_delete( LeadRepositoryInterface::CACHE_KEY, LeadRepositoryInterface::CACHE_GROUP );
		wp_cache_set_last_changed( LeadRepositoryInterface::CACHE_GROUP );
		return $id;
	}

	/**
	 * Delete a lead.
	 *
	 * @param int $id Lead ID.
	 * @return bool
	 */
	public function delete( int $id ): bool {
		$result = $this->wpdb->delete( $this->table, array( 'id' => $id ), array( '%d' ) );
		wp_cache_delete( 'lead_' . $id, LeadRepositoryInterface::CACHE_GROUP );
		wp_cache_delete( LeadRepositoryInterface::CACHE_KEY, LeadRepositoryInterface::CACHE_GROUP );
		wp_cache_set_last_changed( LeadRepositoryInterface::CACHE_GROUP );
		return $result > 0;
	}
}
