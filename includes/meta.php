<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function desheelabs_editor_switch_add_meta_box( $post_type, $post ) {
    if ( ! $post instanceof WP_Post ) {
        return;
    }

    if ( ! post_type_supports( $post_type, 'editor' ) ) {
        return;
    }

    add_meta_box(
        'desheelabs-editor-override',
        esc_html__( 'DesheeLabs Editor Switch', 'desheelabs-editor-switch' ),
        'desheelabs_editor_switch_render_meta_box',
        null,
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'desheelabs_editor_switch_add_meta_box', 10, 2 );

function desheelabs_editor_switch_render_meta_box( $post ) {
    $current = desheelabs_editor_switch_get_per_post_override( $post->ID );
    wp_nonce_field( 'desheelabs_editor_save_override', 'desheelabs_editor_override_nonce' );
    ?>
    <p>
        <label for="desheelabs-editor-override-select" class="screen-reader-text"><?php echo esc_html__( 'Editor Override', 'desheelabs-editor-switch' ); ?></label>
        <select id="desheelabs-editor-override-select" name="desheelabs_editor_override" class="widefat">
            <option value="" <?php selected( '', $current, true ); ?>><?php echo esc_html__( 'Inherit', 'desheelabs-editor-switch' ); ?></option>
            <option value="classic" <?php selected( 'classic', $current, true ); ?>><?php echo esc_html__( 'Force Classic', 'desheelabs-editor-switch' ); ?></option>
            <option value="block" <?php selected( 'block', $current, true ); ?>><?php echo esc_html__( 'Force Block', 'desheelabs-editor-switch' ); ?></option>
        </select>
    </p>
    <?php
}

function desheelabs_editor_switch_save_meta_box( $post_id, $post ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! $post instanceof WP_Post ) {
        return;
    }

    if ( ! isset( $_POST['desheelabs_editor_override_nonce'] ) || ! is_string( $_POST['desheelabs_editor_override_nonce'] ) ) {
        return;
    }

    $nonce = sanitize_text_field( wp_unslash( $_POST['desheelabs_editor_override_nonce'] ) );

    if ( ! wp_verify_nonce( $nonce, 'desheelabs_editor_save_override' ) ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! isset( $_POST['desheelabs_editor_override'] ) || ! is_string( $_POST['desheelabs_editor_override'] ) ) {
        return;
    }

    $val = strtolower( sanitize_text_field( wp_unslash( $_POST['desheelabs_editor_override'] ) ) );
    if ( ! in_array( $val, array( '', 'classic', 'block' ), true ) ) {
        return;
    }
    if ( $val === 'classic' || $val === 'block' ) {
        update_post_meta( $post_id, '_desheelabs_editor_override', $val );
    } else {
        delete_post_meta( $post_id, '_desheelabs_editor_override' );
    }
}
add_action( 'save_post', 'desheelabs_editor_switch_save_meta_box', 10, 2 );
