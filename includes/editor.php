<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function desheelabs_editor_switch_is_classic_enabled_for_post_type( $post_type ) {
    $status = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_status', 0 );
    if ( $status !== 1 ) {
        return false;
    }

    $wc_smart  = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_wc_smart_mode', 0 );
    $wc_active = class_exists( 'WooCommerce' ) || function_exists( 'WC' );
    if ( $wc_smart === 1 && $wc_active ) {
        if ( $post_type === 'product' ) {
            return false;
        }
        if ( $post_type === 'post' ) {
            return true;
        }
    }

    $map = desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_post_type_status', array() );
    $map = is_array( $map ) ? $map : array();


    if ( ! is_string( $post_type ) || $post_type === '' ) {
        return true;
    }

    if ( isset( $map[ $post_type ] ) ) {
        return ( (int) $map[ $post_type ] ) === 1;
    }

    return true;
}

function desheelabs_editor_switch_user_override_editor() {
    $allow = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_allow_user_switch', 0 );
    if ( $allow !== 1 ) {
        return '';
    }

    if ( ! isset( $_GET['desheelabs-editor'] ) || ! is_string( $_GET['desheelabs-editor'] ) ) {
        return '';
    }

    if ( ! is_user_logged_in() ) {
        return '';
    }

    if ( ! isset( $_GET['desheelabs_editor_nonce'] ) || ! is_string( $_GET['desheelabs_editor_nonce'] ) ) {
        return '';
    }

    $nonce = sanitize_text_field( wp_unslash( $_GET['desheelabs_editor_nonce'] ) );
    if ( ! wp_verify_nonce( $nonce, 'desheelabs_editor_user_override' ) ) {
        return '';
    }

    $value = strtolower( sanitize_text_field( wp_unslash( $_GET['desheelabs-editor'] ) ) );
    if ( $value === 'classic' ) {
        return 'classic';
    }
    if ( $value === 'block' ) {
        return 'block';
    }

    return '';
}

function desheelabs_editor_switch_get_current_user_role_preference() {
    $user = wp_get_current_user();
    if ( ! $user || empty( $user->roles ) ) {
        return '';
    }

    $rules = desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_role_rules', array() );
    $rules = is_array( $rules ) ? $rules : array();

    foreach ( (array) $user->roles as $role ) {
        if ( isset( $rules[ $role ] ) && is_string( $rules[ $role ] ) ) {
            $val = strtolower( (string) $rules[ $role ] );
            if ( $val === 'classic' || $val === 'block' ) {
                return $val;
            }
        }
    }

    return '';
}

function desheelabs_editor_switch_get_per_post_override( $post_id ) {
    $val = get_post_meta( $post_id, '_desheelabs_editor_override', true );
    $val = is_string( $val ) ? strtolower( $val ) : '';
    if ( $val === 'classic' || $val === 'block' ) {
        return $val;
    }
    return '';
}

function desheelabs_editor_switch_decide_use_block_editor( $use_block_editor, $post_type = '', $post_id = 0 ) {
    // Never override core or third-party compatibility restrictions.
    if ( ! $use_block_editor ) {
        return false;
    }

    $override = $post_id && current_user_can( 'edit_post', $post_id ) ? desheelabs_editor_switch_user_override_editor() : '';
    if ( $override === 'classic' ) {
        return false;
    }
    if ( $override === 'block' ) {
        return true;
    }

    if ( $post_id ) {
        $per_post = desheelabs_editor_switch_get_per_post_override( $post_id );
        if ( $per_post === 'classic' ) {
            return false;
        }
        if ( $per_post === 'block' ) {
            return true;
        }
    }

    $role_pref = desheelabs_editor_switch_get_current_user_role_preference();
    if ( $role_pref === 'classic' ) {
        return false;
    }
    if ( $role_pref === 'block' ) {
        return true;
    }

    $personal = desheelabs_editor_switch_personal_preference();
    if ( 'classic' === $personal ) {
        return false;
    }
    if ( 'block' === $personal ) {
        return true;
    }

    if ( desheelabs_editor_switch_is_classic_enabled_for_post_type( $post_type ) ) {
        return false;
    }

    return $use_block_editor;
}

function desheelabs_editor_switch_toggle_for_post( $use_block_editor, $post ) {
    if ( $post instanceof WP_Post ) {
        $post_type = get_post_type( $post );
        return desheelabs_editor_switch_decide_use_block_editor( $use_block_editor, $post_type, $post->ID );
    }

    return $use_block_editor;
}

add_filter( 'use_block_editor_for_post', 'desheelabs_editor_switch_toggle_for_post', 10, 2 );
// Apply the final policy at the post level so core type checks remain authoritative.
