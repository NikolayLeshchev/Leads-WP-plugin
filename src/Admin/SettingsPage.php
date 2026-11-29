<?php

namespace Leads\Admin;

class SettingsPage {
    public function register(): void {
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_action( 'admin_menu', [ $this, 'add_menu_page' ] );
    }

    public function register_settings(): void {
        register_setting( 'leads', 'leads_settings', [
            'type'              => 'array',
            'sanitize_callback' => [ $this, 'sanitize_settings' ],
        ] );
    }

    public function sanitize_settings( $value ): array {
        $email = is_array( $value ) ? ( $value['notify_email'] ?? '' ) : '';

        return [
            'notify_email' => sanitize_email( $email ),
        ];
    }

    public function add_menu_page(): void {
        add_options_page( 'Leads', 'Leads', 'manage_options', 'leads', [ $this, 'render_page' ] );
    }

    public function render_page(): void {
        $settings = get_option( 'leads_settings', [] );
        $email    = is_array( $settings ) ? ( $settings['notify_email'] ?? '' ) : '';

        echo '<form method="post" action="options.php">';
        settings_fields( 'leads' );
        echo '<input type="email" name="leads_settings[notify_email]" value="' . esc_attr( $email ) . '" />';
        submit_button();
        echo '</form>';
    }
}
