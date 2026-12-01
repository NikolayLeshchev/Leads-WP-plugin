<?php 

namespace Leads;
use Leads\Admin\SettingsPage;
use Leads\Admin\LeadsPage;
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

        $leadsPage = new LeadsPage( $this->leadRepository );
        $leadsPage->register();
        $settingsPage = new SettingsPage();
        $settingsPage->register();
        add_action( 'leads_created', [ $this, 'flush_leads_cache' ] );
        add_action( 'leads_deleted', [ $this, 'flush_leads_cache' ] );

        add_action( 'init', [ $this, 'register_blocks' ]);
    }

    public function register_blocks(): void {
        $dirs = glob( dirname( __DIR__ ) . '/build/*', GLOB_ONLYDIR );
        foreach ( $dirs ? $dirs : array() as $dir ) {
            register_block_type( $dir );
        }
    }
    
    public function flush_leads_cache(): void {
        wp_cache_delete( LeadRepositoryInterface::CACHE_KEY, LeadRepositoryInterface::CACHE_GROUP );
    }
}