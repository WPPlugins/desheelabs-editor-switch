<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function desheelabs_editor_switch_get_option_cached( $name, $default = false ) {
    // WordPress already caches options and handles invalidation and blog switching.
    return get_option( $name, $default );
}

function desheelabs_editor_switch_get_supported_post_types() {
    $types = get_post_types( array( 'public' => true ), 'objects' );
    $out   = array();

    foreach ( $types as $type ) {
        if ( empty( $type->name ) ) {
            continue;
        }
        if ( ! post_type_supports( $type->name, 'editor' ) ) {
            continue;
        }

        $out[ $type->name ] = $type;
    }

    return $out;
}
