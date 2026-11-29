<?php

namespace Leads\Rest;

use Leads\Repository\LeadRepositoryInterface;
use Leads\Domain\Lead;

class LeadsController {
    private LeadRepositoryInterface $leadRepository;

    public function __construct( LeadRepositoryInterface $leadRepository ) {
        $this->leadRepository = $leadRepository;
    }

    public function register_routes() {
        register_rest_route( 'leads/v1', '/leads', [
            'methods' => \WP_REST_Server::READABLE,
            'callback' => [ $this, 'index' ],   
            'permission_callback' => function() {
                return current_user_can( 'manage_options' );
            },
            'args' => [
                'per_page' => [
                    'type' => 'integer',
                    'default' => 10,
                    'minimum' => 1,
                    'maximum' => 50,
                ]
            ],
        ] );

        register_rest_route( 'leads/v1', '/leads', [
            'methods' => \WP_REST_Server::CREATABLE,
            'callback' => [ $this, 'store' ],
            'permission_callback' => '__return_true',
            'args' => [
                'name' => [
                    'type' => 'string',
                    'required' => true,
                    'minLength' => 2,
                    'sanitize_callback' => 'sanitize_text_field',
                ],
                'email' => [
                    'type' => 'string',
                    'required' => true,
                    'format' => 'email',
                    'sanitize_callback' => 'sanitize_email',
                ]
            ],
        ] );
    }

    public function index( $request ) {
        $leads = $this->leadRepository->latest( (int) $request->get_param( 'per_page' ) );

        $items = [];
        foreach ( $leads as $lead ) {
            $items[] = [
                'id'     => $lead->id,
                'name'   => $lead->name,
                'status' => $lead->status,
            ];
        }

        return new \WP_REST_Response( $items, 200 );
    }

    public function store( $request ) {
        $email = sanitize_email( $request['email'] );

        if ( ! is_email( $email ) ) {
            return new \WP_Error( 'invalid_email', 'Invalid email address', [ 'status' => 422 ] );
        }

        $lead = new Lead( null, $request['name'], $email );
        $id = $this->leadRepository->save( $lead );

        do_action( 'leads_created', $id );

        return new \WP_REST_Response( [ 'id' => $id ], 201 );
    }
}
