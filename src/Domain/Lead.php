<?php
/**
 * Lead domain object.
 *
 * @package Leads
 */

namespace Leads\Domain;

/**
 * Represents a single lead.
 */
class Lead {
	public const STATUS_NEW  = 'new';
	public const STATUS_DONE = 'done';
	public const STATUS_SPAM = 'spam';

	/**
	 * Lead ID, or null for an unsaved lead.
	 *
	 * @var int|null
	 */
	public ?int $id;

	/**
	 * Lead name.
	 *
	 * @var string
	 */
	public string $name;

	/**
	 * Lead email address.
	 *
	 * @var string
	 */
	public string $email;

	/**
	 * Lead status.
	 *
	 * @var string
	 */
	public string $status;

	/**
	 * Constructor.
	 *
	 * @param int|null $id     Lead ID, or null for an unsaved lead.
	 * @param string   $name   Lead name.
	 * @param string   $email  Lead email address.
	 * @param string   $status Lead status.
	 */
	public function __construct(
		?int $id,
		string $name,
		string $email,
		string $status = self::STATUS_NEW,
	) {
		$this->id     = $id;
		$this->name   = $name;
		$this->email  = $email;
		$this->status = $status;
	}

	/**
	 * Build a lead from a database row.
	 *
	 * @param array $row Database row.
	 * @return Lead
	 */
	public static function from_row( array $row ): Lead {
		return new self(
			(int) $row['id'],
			$row['name'],
			$row['email'],
			$row['status'],
		);
	}

	/**
	 * Get the human-readable label for the current status.
	 *
	 * @return string
	 */
	public function status_label(): string {
		$labels = array(
			self::STATUS_NEW  => 'New',
			self::STATUS_DONE => 'Done',
			self::STATUS_SPAM => 'Spam',
		);

		return $labels[ $this->status ] ?? 'Unknown';
	}
}
