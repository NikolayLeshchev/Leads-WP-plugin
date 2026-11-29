<?php 

namespace Leads;
use Leads\Admin\SettingsPage;
use Leads\Repository\LeadRepositoryInterface;
use Leads\Rest\LeadsController;

class Plugin {
    private LeadRepositoryInterface $leadRepository;
    private LeadsController $leadsController;

    public function __construct( LeadRepositoryInterface $leadRepository ) {
        $this->leadRepository = $leadRepository;
        $this->leadsController = new LeadsController( $this->leadRepository );
    }

    public function register(): void {
        add_action( 'rest_api_init', array( $this->leadsController, 'register_routes' ) );

        $settingsPage = new SettingsPage();
        $settingsPage->register();
    }
    
}