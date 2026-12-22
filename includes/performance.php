<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function desheelabs_editor_switch_is_block_theme_active() {
    if ( function_exists( 'wp_is_block_theme' ) ) {
        return (bool) wp_is_block_theme();
    }

    return false;
}

function desheelabs_editor_switch_optimize_block_assets_setup() {
    if ( is_admin() || desheelabs_editor_switch_is_block_theme_active() ) {
        return;
    }

    $enabled = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_optimize_block_css', 0 );
    if ( $enabled !== 1 ) {
        return;
    }

    add_filter( 'should_load_separate_core_block_assets', '__return_true', 100 );
}
add_action( 'init', 'desheelabs_editor_switch_optimize_block_assets_setup' );

// Do not dequeue global styles: widgets, shortcodes and dynamic blocks may need them.
function desheelabs_editor_switch_widgets_toggle( $use_widgets_block_editor ) {
    $status = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_status', 0 );

    $mode = desheelabs_editor_switch_sanitize_widgets_mode( desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_widgets_mode', 'inherit' ) );
    if ( 'classic' === $mode || ( 'inherit' === $mode && $status === 1 ) ) {
        return false;
    }

    return $use_widgets_block_editor;
}
add_filter( 'use_widgets_block_editor', 'desheelabs_editor_switch_widgets_toggle', 10 );
