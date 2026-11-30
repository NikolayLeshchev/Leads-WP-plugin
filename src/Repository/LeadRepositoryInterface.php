<?php

namespace Leads\Repository;

use Leads\Domain\Lead;

interface LeadRepositoryInterface {
    public const CACHE_GROUP = 'leads';
    public const CACHE_KEY = 'latest_50';

    public function find( int $id ): ?Lead;
    public function latest( int $limit = 10 ): array;
    public function save( Lead $lead ): int;
    public function delete( int $id ): bool;
}