<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Add optional support and review links to this plugin only. */
function desheelabs_editor_switch_support_links( $links ) {
    $links['desheelabs_support'] = '<a href="mailto:desheelabs@gmail.com">' . esc_html__( 'Support', 'desheelabs-editor-switch' ) . '</a>';
    $links['desheelabs_rate'] = '<a href="https://wordpress.org/support/plugin/desheelabs-editor-switch/reviews/#new-post" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Rate this plugin', 'desheelabs-editor-switch' ) . '</a>';
    return $links;
}
add_filter( 'plugin_action_links_desheelabs-editor-switch/desheelabs-editor-switch.php', 'desheelabs_editor_switch_support_links' );
add_filter( 'network_admin_plugin_action_links_desheelabs-editor-switch/desheelabs-editor-switch.php', 'desheelabs_editor_switch_support_links' );

function desheelabs_editor_switch_support_meta( $links, $plugin_file ) {
    if ( 'desheelabs-editor-switch/desheelabs-editor-switch.php' === $plugin_file ) {
        $links[] = '<a href="mailto:desheelabs@gmail.com">desheelabs@gmail.com</a>';
    }
    return $links;
}
add_filter( 'plugin_row_meta', 'desheelabs_editor_switch_support_meta', 10, 2 );

function desheelabs_editor_switch_list_assets( $hook ) {
    if ( 'plugins.php' !== $hook || ! current_user_can( 'activate_plugins' ) ) {
        return;
    }
    $file = dirname( __DIR__ ) . '/desheelabs-editor-switch.php';
    wp_enqueue_style( 'desheelabs-editor-switch-list', plugins_url( 'assets/plugin-list.css', $file ), array(), '1.5.2' );
    wp_enqueue_script( 'desheelabs-editor-switch-list', plugins_url( 'assets/plugin-list.js', $file ), array(), '1.5.2', true );
    wp_localize_script( 'desheelabs-editor-switch-list', 'desheelabsEditorList', array(
        'plugin' => plugin_basename( $file ),
        'confirm' => __( 'Deactivate DesheeLabs Editor Switch? Your saved settings will be retained.', 'desheelabs-editor-switch' ),
    ) );
}
add_action( 'admin_enqueue_scripts', 'desheelabs_editor_switch_list_assets' );

function desheelabs_editor_switch_deactivate_dialog() {
    if ( ! current_user_can( 'activate_plugins' ) ) {
        return;
    }
    ?>
    <dialog id="desheelabs-deactivate-dialog" aria-labelledby="desheelabs-deactivate-title" aria-describedby="desheelabs-deactivate-description">
        <div class="desheelabs-dialog-head">
            <span class="dashicons dashicons-leftright" aria-hidden="true"></span>
            <strong>DesheeLabs Editor Switch</strong>
            <button type="button" class="desheelabs-dialog-close" aria-label="<?php esc_attr_e( 'Close', 'desheelabs-editor-switch' ); ?>" data-desheelabs-cancel>×</button>
        </div>
        <div class="desheelabs-dialog-body">
            <h2 id="desheelabs-deactivate-title"><?php esc_html_e( 'Deactivate this plugin?', 'desheelabs-editor-switch' ); ?></h2>
            <p id="desheelabs-deactivate-description"><?php esc_html_e( 'Editor Switch will stop managing editor preferences. Your saved settings will be retained.', 'desheelabs-editor-switch' ); ?></p>
            <div class="desheelabs-dialog-review">
                <span class="dashicons dashicons-star-empty" aria-hidden="true"></span>
                <div><strong><?php esc_html_e( 'Share your experience', 'desheelabs-editor-switch' ); ?></strong>
                <p><?php esc_html_e( 'Leaving a review is entirely optional.', 'desheelabs-editor-switch' ); ?></p>
                <a href="https://wordpress.org/support/plugin/desheelabs-editor-switch/reviews/#new-post" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Rate this plugin', 'desheelabs-editor-switch' ); ?></a>
                </div>
            </div>
            <p class="desheelabs-dialog-support"><?php esc_html_e( 'Need help?', 'desheelabs-editor-switch' ); ?> <a href="mailto:desheelabs@gmail.com">desheelabs@gmail.com</a></p>
        </div>
        <div class="desheelabs-dialog-actions">
            <button type="button" class="button" data-desheelabs-cancel autofocus><?php esc_html_e( 'No, keep active', 'desheelabs-editor-switch' ); ?></button>
            <button type="button" class="button desheelabs-dialog-confirm" data-desheelabs-confirm><?php esc_html_e( 'Yes, deactivate', 'desheelabs-editor-switch' ); ?></button>
        </div>
    </dialog>
    <?php
}
add_action( 'admin_footer-plugins.php', 'desheelabs_editor_switch_deactivate_dialog' );
