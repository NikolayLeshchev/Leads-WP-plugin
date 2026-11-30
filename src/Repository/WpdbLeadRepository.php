<?php

namespace Leads\Repository;

use Leads\Domain\Lead;
use Leads\Repository\LeadRepositoryInterface;

class WpdbLeadRepository implements LeadRepositoryInterface {
    private \wpdb $wpdb;
    private string $table;

    public function __construct( \wpdb $wpdb, string $table ) {
        $this->wpdb = $wpdb;
        $this->table = $wpdb->prefix . $table;
    }

    public function find( int $id ): ?Lead {
        $lead = $this->wpdb->get_row( $this->wpdb->prepare( "SELECT * FROM {$this->table} WHERE id = %d", $id ), ARRAY_A );
        return $lead ? Lead::from_row( $lead ) : null;
    }

    public function latest( int $limit = 10 ): array {
        $rows = $this->wpdb->get_results( $this->wpdb->prepare( "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT %d", $limit ), ARRAY_A );

        $leads = [];
        foreach ( $rows as $row ) {
            $leads[] = Lead::from_row( $row );
        }
        return $leads;
    }

    public function save( Lead $lead ): int {
        $this->wpdb->insert( $this->table, [
            'name' => $lead->name,
            'email' => $lead->email,
            'status' => $lead->status,
            'created_at' => current_time( 'mysql', true ),
        ], [ '%s', '%s', '%s', '%s' ] );
        return $this->wpdb->insert_id;
    }

    public function delete( int $id ): bool {
        $result = $this->wpdb->delete( $this->table, [ 'id' => $id ], [ '%d' ] );
        wp_cache_set_last_changed( 'leads' );
        return $result > 0;
    }

}