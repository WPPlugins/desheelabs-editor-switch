<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

$desheelabs_editor_switch_options = array(
    'desheelabs_editor_status',
    'desheelabs_editor_allow_user_switch',
    'desheelabs_editor_optimize_block_css',
    'desheelabs_editor_wc_smart_mode',
    'desheelabs_editor_role_rules',
    'desheelabs_editor_post_type_status',
);

$desheelabs_editor_switch_delete_data = static function () use ( $desheelabs_editor_switch_options ) {
    foreach ( $desheelabs_editor_switch_options as $option_name ) {
        delete_option( $option_name );
    }

    if ( function_exists( 'delete_post_meta_by_key' ) ) {
        delete_post_meta_by_key( '_desheelabs_editor_override' );
    }
};

if ( function_exists( 'is_multisite' ) && is_multisite() ) {
    $network_wide = false;
    if ( isset( $_REQUEST['networkwide'] ) ) {
        $network_wide = (int) sanitize_text_field( wp_unslash( $_REQUEST['networkwide'] ) ) === 1;
    }

    if ( $network_wide && function_exists( 'get_sites' ) ) {
        $site_ids = get_sites( array( 'fields' => 'ids' ) );
        foreach ( $site_ids as $blog_id ) {
            switch_to_blog( (int) $blog_id );
            $desheelabs_editor_switch_delete_data();
            restore_current_blog();
        }
    } else {
        $desheelabs_editor_switch_delete_data();
    }
} else {
    $desheelabs_editor_switch_delete_data();
}
