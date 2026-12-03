<?php
namespace Tests\Unit;

use Leads\Domain\Lead;
use PHPUnit\Framework\TestCase;

class LeadTest extends TestCase {
	public function test_from_row_fills_fields(): void {
		$lead = Lead::from_row( array( 'id' => '17', 'name' => 'Анна', 'email' => 'anna@example.com', 'status' => 'done' ) );
		$this->assertSame( 17, $lead->id );
		$this->assertSame( 'Анна', $lead->name );
		$this->assertSame( 'anna@example.com', $lead->email );
		$this->assertSame( 'done', $lead->status );
	}

	public function test_new_lead_has_status_new(): void {
		$lead = new Lead( null, 'Олег', 'oleg@example.com' ); 
		$this->assertSame( Lead::STATUS_NEW, $lead->status );
	}

	public function test_unknown_status_label_returns_unknown(): void {
		$lead = new Lead( null, 'Олег', 'oleg@example.com' );
		$lead->status = 'archived';
		$this->assertSame( 'Unknown', $lead->status_label() );
	}
}