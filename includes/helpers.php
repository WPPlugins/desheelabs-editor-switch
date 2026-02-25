<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function desheelabs_editor_switch_get_option_cached( $name, $default = false ) {
    static $cache = array();
    if ( array_key_exists( $name, $cache ) ) {
        return $cache[ $name ];
    }

    $cache[ $name ] = get_option( $name, $default );
    return $cache[ $name ];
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
