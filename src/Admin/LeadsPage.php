<?php
/**
 * Leads admin list page.
 *
 * @package Leads
 */

namespace Leads\Admin;

use Leads\Repository\LeadRepositoryInterface;

/**
 * Registers the leads admin menu and handles lead deletion.
 */
class LeadsPage {
	/**
	 * Lead repository.
	 *
	 * @var LeadRepositoryInterface
	 */
	private LeadRepositoryInterface $lead_repository;

	/**
	 * Constructor.
	 *
	 * @param LeadRepositoryInterface $lead_repository Lead repository.
	 */
	public function __construct( LeadRepositoryInterface $lead_repository ) {
		$this->lead_repository = $lead_repository;
	}

	/**
	 * Register admin hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'admin_post_leads_delete', array( $this, 'delete_lead' ) );
	}

	/**
	 * Register the leads admin menu and submenu.
	 *
	 * @return void
	 */
	public function add_menu_page(): void {
		add_menu_page(
			'Заявки',
			'Заявки',
			'manage_options',
			'leads',
			array( $this, 'render_page' ),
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

	/**
	 * Render the leads list page.
	 *
	 * @return void
	 */
	public function render_page(): void {
		$leads = $this->lead_repository->latest();
		echo '<div class="wrap">';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only flag set by the redirect after deletion.
		if ( isset( $_GET['deleted'] ) && '1' === $_GET['deleted'] ) {
			echo '<div class="notice notice-success is-dismissible"><p>Заявка удалена</p></div>';
		}
		echo '<h1>Заявки</h1>';
		echo '<table class="wp-list-table widefat striped">';
		echo '<thead>';
		echo '<tr>';
		echo '<th>Имя</th>';
		echo '<th>Email</th>';
		echo '<th>Статус</th>';
		echo '<th>Действия</th>';
		echo '</tr>';
		echo '</thead>';
		echo '<tbody>';
		foreach ( $leads as $lead ) {
			echo '<tr>';
			echo '<td>' . esc_html( $lead->name ) . '</td>';
			echo '<td>' . esc_html( $lead->email ) . '</td>';
			echo '<td>' . esc_html( $lead->status_label() ) . '</td>';
			echo '<td>';
			echo '<form action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post">';
			wp_nonce_field( 'leads_delete', 'leads_nonce' );
			echo '<input type="hidden" name="action" value="leads_delete">';
			echo '<input type="hidden" name="lead_id" value="' . esc_attr( $lead->id ) . '">';
			echo '<input type="submit" class="button button-danger" value="Удалить">';
			echo '</form>';
			echo '</td>';
			echo '</tr>';
		}
		echo '</tbody>';
		echo '</table>';
		echo '</div>';
	}

	/**
	 * Handle the lead deletion form submission.
	 *
	 * @return void
	 */
	public function delete_lead(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Недостаточно прав', 'leads' ), '', array( 'response' => 403 ) );
		}

		check_admin_referer( 'leads_delete', 'leads_nonce' );

		$id     = isset( $_POST['lead_id'] ) ? absint( wp_unslash( $_POST['lead_id'] ) ) : 0;
		$result = $this->lead_repository->delete( $id );
		if ( ! $result ) {
			wp_die( esc_html__( 'Не удалось удалить заявку', 'leads' ), '', array( 'response' => 400 ) );
		}

		do_action( 'leads_deleted', $id );
		wp_safe_redirect( admin_url( 'admin.php?page=leads&deleted=1' ) );
		exit;
	}
}
