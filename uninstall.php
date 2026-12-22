<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

function desheelabs_editor_switch_uninstall_site() {
    global $wpdb;
    $options = array(
        'desheelabs_editor_status',
        'desheelabs_editor_allow_user_switch',
        'desheelabs_editor_optimize_block_css',
        'desheelabs_editor_wc_smart_mode',
        'desheelabs_editor_widgets_mode',
        'desheelabs_editor_audit_enabled',
        'desheelabs_editor_audit_log',
        'desheelabs_editor_role_rules',
        'desheelabs_editor_post_type_status',
    );
    foreach ( $options as $option_name ) {
        delete_option( $option_name );
    }
    delete_metadata( 'user', 0, $wpdb->get_blog_prefix() . 'desheelabs_editor_preference', '', true );
    delete_metadata( 'user', 0, $wpdb->get_blog_prefix() . 'desheelabs_editor_last_choice', '', true );
    delete_post_meta_by_key( '_desheelabs_editor_override' );
}

if ( is_multisite() ) {
    $desheelabs_editor_switch_offset = 0;
    do {
        $desheelabs_editor_switch_sites = get_sites( array( 'fields' => 'ids', 'number' => 100, 'offset' => $desheelabs_editor_switch_offset ) );
        foreach ( $desheelabs_editor_switch_sites as $desheelabs_editor_switch_blog_id ) {
            switch_to_blog( (int) $desheelabs_editor_switch_blog_id );
            desheelabs_editor_switch_uninstall_site();
            restore_current_blog();
        }
        $desheelabs_editor_switch_offset += count( $desheelabs_editor_switch_sites );
    } while ( count( $desheelabs_editor_switch_sites ) === 100 );
} else {
    desheelabs_editor_switch_uninstall_site();
}
