<?php
/**
 * Leads REST API controller.
 *
 * @package Leads
 */

namespace Leads\Rest;

use Leads\Repository\LeadRepositoryInterface;
use Leads\Domain\Lead;

/**
 * Registers and handles the leads REST routes.
 */
class LeadsController {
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
	 * Register the leads REST routes.
	 *
	 * @return void
	 */
	public function register_routes() {
		register_rest_route(
			'leads/v1',
			'/leads',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( $this, 'index' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'args'                => array(
					'per_page' => array(
						'type'    => 'integer',
						'default' => 10,
						'minimum' => 1,
						'maximum' => 100,
					),
				),
			)
		);

		register_rest_route(
			'leads/v1',
			'/leads',
			array(
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'store' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'name'  => array(
						'type'              => 'string',
						'required'          => true,
						'minLength'         => 2,
						'maxLength'         => 30,
						'validate_callback' => 'rest_validate_request_arg',
						'sanitize_callback' => 'sanitize_text_field',
					),
					'email' => array(
						'type'              => 'string',
						'required'          => true,
						'format'            => 'email',
						'validate_callback' => 'rest_validate_request_arg',
						'sanitize_callback' => 'sanitize_email',
					),
				),
			)
		);
	}

	/**
	 * Return the latest leads.
	 *
	 * @param \WP_REST_Request $request REST request.
	 * @return \WP_REST_Response
	 */
	public function index( $request ) {
		$leads = $this->lead_repository->latest( (int) $request->get_param( 'per_page' ) );

		$items = array();
		foreach ( $leads as $lead ) {
			$items[] = array(
				'id'     => $lead->id,
				'name'   => $lead->name,
				'status' => $lead->status,
			);
		}

		return new \WP_REST_Response( $items, 200 );
	}

	/**
	 * Create a new lead.
	 *
	 * @param \WP_REST_Request $request REST request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function store( $request ) {
		$name  = trim( (string) $request['name'] );
		$email = sanitize_email( $request['email'] );

		if ( mb_strlen( $name ) < 2 ) {
			return new \WP_Error( 'invalid_name', 'Name must be at least 2 characters long', array( 'status' => 422 ) );
		}

		if ( ! is_email( $email ) ) {
			return new \WP_Error( 'invalid_email', 'Invalid email address', array( 'status' => 422 ) );
		}

		$lead = new Lead( null, $name, $email );
		$id   = $this->lead_repository->save( $lead );

		do_action( 'leads_created', $id );

		return new \WP_REST_Response( array( 'id' => $id ), 201 );
	}
}
