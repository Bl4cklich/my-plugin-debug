<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function() {
    add_role( 'employee', 'کارمند', [ 'read' => true ] );
    add_role( 'sales_rep', 'تیم فروش', [ 'read' => true ] );
} );
