<?php
/**
 * Lead repository contract.
 *
 * @package Leads
 */

namespace Leads\Repository;

use Leads\Domain\Lead;

/**
 * Defines persistence operations for leads.
 */
interface LeadRepositoryInterface {
	public const CACHE_GROUP = 'leads';
	public const CACHE_KEY   = 'latest_50';

	/**
	 * Find a lead by ID.
	 *
	 * @param int $id Lead ID.
	 * @return Lead|null
	 */
	public function find( int $id ): ?Lead;

	/**
	 * Get the latest leads.
	 *
	 * @param int $limit Maximum number of leads to return.
	 * @return Lead[]
	 */
	public function latest( int $limit = 10 ): array;

	/**
	 * Persist a lead.
	 *
	 * @param Lead $lead Lead to save.
	 * @return int
	 */
	public function save( Lead $lead ): int;

	/**
	 * Delete a lead.
	 *
	 * @param int $id Lead ID.
	 * @return bool
	 */
	public function delete( int $id ): bool;
}
