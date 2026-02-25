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
    if ( is_admin() ) {
        return;
    }

    $enabled = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_optimize_block_css', 0 );
    if ( $enabled !== 1 ) {
        return;
    }

    add_filter( 'should_load_separate_core_block_assets', '__return_true', 100 );
}
add_action( 'init', 'desheelabs_editor_switch_optimize_block_assets_setup' );

function desheelabs_editor_switch_maybe_dequeue_block_css() {
    if ( is_admin() ) {
        return;
    }

    $enabled = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_optimize_block_css', 0 );
    if ( $enabled !== 1 ) {
        return;
    }

    if ( desheelabs_editor_switch_is_block_theme_active() ) {
        return;
    }

    if ( is_singular() ) {
        $post = get_post();
        if ( $post instanceof WP_Post ) {
            if ( function_exists( 'has_blocks' ) && has_blocks( $post->post_content ) ) {
                return;
            }
        }

        wp_dequeue_style( 'wp-block-library' );
        wp_dequeue_style( 'wp-block-library-theme' );
        wp_dequeue_style( 'global-styles' );
    }
}
add_action( 'wp_enqueue_scripts', 'desheelabs_editor_switch_maybe_dequeue_block_css', 100 );

function desheelabs_editor_switch_widgets_toggle( $use_widgets_block_editor ) {
    $status = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_status', 0 );

    if ( $status === 1 ) {
        return false;
    }

    return $use_widgets_block_editor;
}
add_filter( 'use_widgets_block_editor', 'desheelabs_editor_switch_widgets_toggle', 10 );
