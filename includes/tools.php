<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function desheelabs_editor_switch_tools_authorize( $action ) {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You do not have permission to manage these settings.', 'desheelabs-editor-switch' ), '', array( 'response' => 403 ) );
    }
    check_admin_referer( $action );
}

function desheelabs_editor_switch_tools_redirect( $notice ) {
    set_transient( 'desheelabs_editor_notice_' . get_current_user_id(), $notice, 60 );
    wp_safe_redirect( admin_url( 'options-general.php?page=desheelabs-editor' ) );
    exit;
}

function desheelabs_editor_switch_tools_notice() {
    $key = 'desheelabs_editor_notice_' . get_current_user_id();
    $notice = get_transient( $key );
    if ( ! $notice ) {
        return;
    }
    delete_transient( $key );
    if ( 'imported' === $notice ) {
        $message = __( 'Settings imported successfully.', 'desheelabs-editor-switch' );
    } elseif ( 'log_cleared' === $notice ) {
        $message = __( 'Activity log cleared.', 'desheelabs-editor-switch' );
    } elseif ( 'reset' === $notice ) {
        $message = __( 'Global settings reset successfully. Post overrides were preserved.', 'desheelabs-editor-switch' );
    } else {
        $message = __( 'Settings were not changed. Check the JSON format and confirm the action.', 'desheelabs-editor-switch' );
    }
    printf( '<div class="notice %1$s is-dismissible"><p>%2$s</p></div>', esc_attr( in_array( $notice, array( 'imported', 'reset', 'log_cleared' ), true ) ? 'notice-success' : 'notice-error' ), esc_html( $message ) );
}

function desheelabs_editor_switch_export() {
    desheelabs_editor_switch_tools_authorize( 'desheelabs_editor_export' );
    nocache_headers();
    header( 'Content-Disposition: attachment; filename="desheelabs-editor-switch-settings.json"' );
    wp_send_json( array(
        'format' => 'desheelabs-editor-switch',
        'schema' => 3,
        'settings' => desheelabs_editor_switch_settings_snapshot(),
    ) );
}
add_action( 'admin_post_desheelabs_editor_export', 'desheelabs_editor_switch_export' );

/**
 * Validate all settings before any database writes.
 * Returns false if the file contains unknown or malformed settings.
 */
function desheelabs_editor_switch_validate_import( $data ) {
    $defaults = desheelabs_editor_switch_option_defaults();
    if ( ! is_array( $data ) || ! isset( $data['format'], $data['schema'], $data['settings'] ) ||
        'desheelabs-editor-switch' !== $data['format'] || ! in_array( $data['schema'], array( 1, 2, 3 ), true ) ||
        ! is_array( $data['settings'] ) ) {
        return false;
    }
    if ( 1 === $data['schema'] && ! array_key_exists( 'desheelabs_editor_widgets_mode', $data['settings'] ) ) {
        $data['settings']['desheelabs_editor_widgets_mode'] = 'inherit';
    }
    if ( $data['schema'] < 3 && ! array_key_exists( 'desheelabs_editor_audit_enabled', $data['settings'] ) ) {
        $data['settings']['desheelabs_editor_audit_enabled'] = 0;
    }
    if ( count( $defaults ) !== count( $data['settings'] ) ) {
        return false;
    }
    $clean = array();
    foreach ( $defaults as $name => $default ) {
        if ( ! array_key_exists( $name, $data['settings'] ) ) {
            return false;
        }
        $value = $data['settings'][ $name ];
        if ( is_array( $default ) ) {
            if ( ! is_array( $value ) ) {
                return false;
            }
            $normalized = desheelabs_editor_switch_clean_map( $value, 'desheelabs_editor_role_rules' === $name );
            if ( count( $normalized ) !== count( $value ) ) {
                return false;
            }
            $clean[ $name ] = $normalized;
        } elseif ( 'desheelabs_editor_widgets_mode' === $name ) {
            if ( ! in_array( $value, array( 'inherit', 'classic', 'default' ), true ) ) {
                return false;
            }
            $clean[ $name ] = $value;
        } else {
            if ( ! in_array( $value, array( 0, 1, '0', '1', false, true ), true ) ) {
                return false;
            }
            $clean[ $name ] = desheelabs_editor_switch_sanitize_status( $value );
        }
    }
    return $clean;
}

function desheelabs_editor_switch_import() {
    desheelabs_editor_switch_tools_authorize( 'desheelabs_editor_import' );
    if ( ! isset( $_POST['desheelabs_editor_confirm'] ) || ! is_string( $_POST['desheelabs_editor_confirm'] ) || '1' !== sanitize_text_field( wp_unslash( $_POST['desheelabs_editor_confirm'] ) ) ||
        ! isset( $_POST['desheelabs_editor_import_json'] ) || ! is_string( $_POST['desheelabs_editor_import_json'] ) ) {
        desheelabs_editor_switch_tools_redirect( 'invalid' );
    }
    // JSON must be parsed before sanitization; each decoded field is validated against the schema.
    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    $raw = wp_unslash( $_POST['desheelabs_editor_import_json'] );
    if ( strlen( $raw ) > 65536 ) {
        desheelabs_editor_switch_tools_redirect( 'invalid' );
    }
    $clean = desheelabs_editor_switch_validate_import( json_decode( $raw, true, 8 ) );
    if ( false === $clean ) {
        desheelabs_editor_switch_tools_redirect( 'invalid' );
    }
    foreach ( $clean as $name => $value ) {
        update_option( $name, $value );
    }
    desheelabs_editor_switch_tools_redirect( 'imported' );
}
add_action( 'admin_post_desheelabs_editor_import', 'desheelabs_editor_switch_import' );

function desheelabs_editor_switch_reset() {
    desheelabs_editor_switch_tools_authorize( 'desheelabs_editor_reset' );
    if ( ! isset( $_POST['desheelabs_editor_confirm'] ) || ! is_string( $_POST['desheelabs_editor_confirm'] ) || '1' !== sanitize_text_field( wp_unslash( $_POST['desheelabs_editor_confirm'] ) ) ) {
        desheelabs_editor_switch_tools_redirect( 'invalid' );
    }
    foreach ( desheelabs_editor_switch_option_defaults() as $name => $default ) {
        delete_option( $name );
    }
    desheelabs_editor_switch_tools_redirect( 'reset' );
}
add_action( 'admin_post_desheelabs_editor_reset', 'desheelabs_editor_switch_reset' );
