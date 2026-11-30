<?php

namespace Leads\Admin;  
use Leads\Repository\LeadRepositoryInterface;

class LeadsPage {
    private LeadRepositoryInterface $leadRepository;

    public function __construct( LeadRepositoryInterface $leadRepository ) {
        $this->leadRepository = $leadRepository;
    }

    public function register(): void {
        add_action( 'admin_menu', [ $this, 'add_menu_page' ] );
    }

    public function add_menu_page(): void {
        add_menu_page(
            'Заявки',
            'Заявки',
            'manage_options',
            'leads',
            [ $this, 'render_page' ],
            'dashicons-email',
            26
        );
        add_submenu_page(
            'leads',
            'Заявки',
            'Все заявки',
            'manage_options',
            'leads'
        );
    }

    public function render_page(): void {
        $leads = $this->leadRepository->latest();
        echo '<div class="wrap">';
        echo '<h1>Заявки</h1>';
        echo '<table class="wp-list-table widefat striped">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>Имя</th>';
        echo '<th>Email</th>';
        echo '<th>Статус</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        foreach ( $leads as $lead ) {
            echo '<tr>';
            echo '<td>' . esc_html( $lead->name ) . '</td>';
            echo '<td>' . esc_html( $lead->email ) . '</td>';
            echo '<td>' . esc_html( $lead->status_label() ) . '</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }
}