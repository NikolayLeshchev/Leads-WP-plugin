<?php 

namespace Leads;
use Leads\Repository\LeadRepositoryInterface;

class Plugin {
    private LeadRepositoryInterface $leadRepository;

    public function __construct( LeadRepositoryInterface $leadRepository ) {
        $this->leadRepository = $leadRepository;
    }

    public function register(): void {}
    
}