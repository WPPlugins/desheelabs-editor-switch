<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function desheelabs_editor_switch_add_menu() {
    add_options_page(
        esc_html__( 'DesheeLabs Editor Switch Settings', 'desheelabs-editor-switch' ),
        esc_html__( 'DesheeLabs Editor Switch', 'desheelabs-editor-switch' ),
        'manage_options',
        'desheelabs-editor',
        'desheelabs_editor_switch_settings_page'
    );
}
add_action( 'admin_menu', 'desheelabs_editor_switch_add_menu' );

function desheelabs_editor_switch_admin_assets( $hook ) {
    if ( $hook !== 'settings_page_desheelabs-editor' ) {
        return;
    }

    $css = '
    .desheelabs-editor-wrap{max-width:980px}
    .desheelabs-editor-grid{display:grid;grid-template-columns:1fr;gap:16px;margin-top:16px}
    @media (min-width: 782px){.desheelabs-editor-grid{grid-template-columns:1.35fr .65fr}}
    .desheelabs-editor-card{background:#fff;border:1px solid #dcdcde;border-radius:12px;box-shadow:0 1px 2px rgba(0,0,0,.04);padding:18px}
    .desheelabs-editor-card h2{margin:0 0 10px 0;font-size:16px}
    .desheelabs-editor-muted{color:#646970;margin:6px 0 0 0}
    .desheelabs-editor-status{display:flex;align-items:center;gap:10px;margin-top:10px}
    .desheelabs-editor-dot{width:10px;height:10px;border-radius:999px;display:inline-block}
    .desheelabs-editor-badge{display:inline-flex;align-items:center;gap:8px;background:#f6f7f7;border:1px solid #dcdcde;border-radius:999px;padding:6px 10px;font-weight:600}
    .desheelabs-editor-badge.is-classic{background:#fff8e5;border-color:#f0d36c}
    .desheelabs-editor-badge.is-block{background:#eef7ff;border-color:#72aee6}
    .desheelabs-switch{display:flex;align-items:center;justify-content:space-between;gap:16px}
    .desheelabs-switch-label{display:flex;flex-direction:column;gap:4px}
    .desheelabs-switch-label strong{font-weight:600}
    .desheelabs-toggle{position:relative;display:inline-block;width:52px;height:30px;flex:0 0 auto}
    .desheelabs-toggle input{opacity:0;width:0;height:0}
    .desheelabs-slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:#dcdcde;transition:.2s;border-radius:999px}
    .desheelabs-slider:before{position:absolute;content:"";height:24px;width:24px;left:3px;top:3px;background:white;transition:.2s;border-radius:50%;box-shadow:0 1px 2px rgba(0,0,0,.18)}
    .desheelabs-toggle input:checked + .desheelabs-slider{background:#2271b1}
    .desheelabs-toggle input:focus + .desheelabs-slider{box-shadow:0 0 0 2px rgba(34,113,177,.25)}
    .desheelabs-toggle input:checked + .desheelabs-slider:before{transform:translateX(22px)}

    .desheelabs-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
    .desheelabs-card-head h2{margin:0}
    .desheelabs-row{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 0}
    .desheelabs-row + .desheelabs-row{border-top:1px solid #f0f0f1}
    .desheelabs-row-left{display:flex;align-items:center;gap:10px;min-width:0}
    .desheelabs-row-icon{width:22px;height:22px;border:1px solid #dcdcde;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;background:#f6f7f7;flex:0 0 auto}
    .desheelabs-row-icon .dashicons{font-size:16px;line-height:16px;width:16px;height:16px;color:#2271b1}
    .desheelabs-row-text{display:flex;flex-direction:column;gap:3px;min-width:0}
    .desheelabs-divider{margin-top:14px;padding-top:14px;border-top:1px solid #f0f0f1}
    .desheelabs-savebar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:16px}
    .desheelabs-savebar code{white-space:nowrap}
    .desheelabs-savebar .submit{margin:0;padding:0}
    .desheelabs-savebar .button.button-primary{min-width:140px}
    ';

    wp_register_style( 'desheelabs-editor-switch-admin', false );
    wp_enqueue_style( 'desheelabs-editor-switch-admin' );
    wp_add_inline_style( 'desheelabs-editor-switch-admin', $css );
}
add_action( 'admin_enqueue_scripts', 'desheelabs_editor_switch_admin_assets' );

function desheelabs_editor_switch_register_settings() {
    register_setting( 'desheelabs_editor_settings_group', 'desheelabs_editor_status', array(
        'type'              => 'integer',
        'sanitize_callback' => 'desheelabs_editor_switch_sanitize_status',
        'default'           => 0,
    ) );

    register_setting( 'desheelabs_editor_settings_group', 'desheelabs_editor_allow_user_switch', array(
        'type'              => 'integer',
        'sanitize_callback' => 'desheelabs_editor_switch_sanitize_status',
        'default'           => 0,
    ) );

    register_setting( 'desheelabs_editor_settings_group', 'desheelabs_editor_optimize_block_css', array(
        'type'              => 'integer',
        'sanitize_callback' => 'desheelabs_editor_switch_sanitize_status',
        'default'           => 0,
    ) );

    register_setting( 'desheelabs_editor_settings_group', 'desheelabs_editor_wc_smart_mode', array(
        'type'              => 'integer',
        'sanitize_callback' => 'desheelabs_editor_switch_sanitize_status',
        'default'           => 0,
    ) );

    register_setting( 'desheelabs_editor_settings_group', 'desheelabs_editor_role_rules', array(
        'type'              => 'array',
        'sanitize_callback' => 'desheelabs_editor_switch_sanitize_role_rules',
        'default'           => array(),
    ) );

    register_setting( 'desheelabs_editor_settings_group', 'desheelabs_editor_post_type_status', array(
        'type'              => 'array',
        'sanitize_callback' => 'desheelabs_editor_switch_sanitize_post_type_status',
        'default'           => array(),
    ) );
}
add_action( 'admin_init', 'desheelabs_editor_switch_register_settings' );

function desheelabs_editor_switch_sanitize_status( $value ) {
    return (int) ( ! empty( $value ) );
}

function desheelabs_editor_switch_sanitize_post_type_status( $value ) {
    $value = is_array( $value ) ? $value : array();
    $types = desheelabs_editor_switch_get_supported_post_types();

    $out = array();
    foreach ( $types as $type_name => $type_obj ) {
        $out[ $type_name ] = (int) ( ! empty( $value[ $type_name ] ) );
    }

    return $out;
}

function desheelabs_editor_switch_sanitize_role_rules( $value ) {
    $value = is_array( $value ) ? $value : array();

    $allowed_roles = array( 'administrator', 'author' );
    $allowed_vals  = array( 'classic', 'block', '' );
    $out           = array();

    foreach ( $allowed_roles as $role ) {
        $val = isset( $value[ $role ] ) ? strtolower( (string) $value[ $role ] ) : '';
        if ( ! in_array( $val, $allowed_vals, true ) ) {
            $val = '';
        }
        $out[ $role ] = $val;
    }

    return $out;
}

function desheelabs_editor_switch_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $status           = (int) get_option( 'desheelabs_editor_status' );
    $allow_user_switch = (int) get_option( 'desheelabs_editor_allow_user_switch' );
    $optimize_block_css = (int) get_option( 'desheelabs_editor_optimize_block_css' );
    $wc_smart_mode     = (int) get_option( 'desheelabs_editor_wc_smart_mode' );

    $role_rules = get_option( 'desheelabs_editor_role_rules', array() );
    $role_rules = is_array( $role_rules ) ? $role_rules : array();
    $role_rules = wp_parse_args( $role_rules, array( 'administrator' => '', 'author' => '' ) );

    $types = desheelabs_editor_switch_get_supported_post_types();

    $post_type_status = get_option( 'desheelabs_editor_post_type_status', array() );
    $post_type_status = is_array( $post_type_status ) ? $post_type_status : array();

    $defaults = array();
    foreach ( $types as $type_name => $type_obj ) {
        $defaults[ $type_name ] = 1;
    }
    $post_type_status = wp_parse_args( $post_type_status, $defaults );

    ?>
    <div class="wrap desheelabs-editor-wrap">
        <h1><?php echo esc_html__( 'DesheeLabs Editor Switch', 'desheelabs-editor-switch' ); ?></h1>

        <div class="desheelabs-editor-grid">
            <div class="desheelabs-editor-card">
                <div class="desheelabs-card-head">
                    <div>
                        <h2><?php echo esc_html__( 'Editor Toggle', 'desheelabs-editor-switch' ); ?></h2>
                        <p class="desheelabs-editor-muted"><?php echo esc_html__( 'Use the switch to force the Classic Editor. Turn it off to use the default Block Editor.', 'desheelabs-editor-switch' ); ?></p>
                    </div>
                    <div class="desheelabs-editor-status" style="margin-top:0;">
                        <?php if ( $status === 1 ) : ?>
                            <span class="desheelabs-editor-badge is-classic"><span class="desheelabs-editor-dot" style="background:#dba617"></span><?php echo esc_html__( 'Currently Active: Classic', 'desheelabs-editor-switch' ); ?></span>
                        <?php else : ?>
                            <span class="desheelabs-editor-badge is-block"><span class="desheelabs-editor-dot" style="background:#2271b1"></span><?php echo esc_html__( 'Currently Active: Block', 'desheelabs-editor-switch' ); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <form method="post" action="options.php">
                    <?php settings_fields( 'desheelabs_editor_settings_group' ); ?>

                    <div class="desheelabs-row">
                        <div class="desheelabs-row-left">
                            <span class="desheelabs-row-icon"><span class="dashicons dashicons-editor-kitchensink"></span></span>
                            <div class="desheelabs-row-text">
                                <strong><?php echo esc_html__( 'Enable Classic Editor', 'desheelabs-editor-switch' ); ?></strong>
                                <span class="desheelabs-editor-muted"><?php echo esc_html__( 'Applies to posts and post types via editor filters.', 'desheelabs-editor-switch' ); ?></span>
                            </div>
                        </div>

                        <label class="desheelabs-toggle" aria-label="<?php echo esc_attr__( 'Enable Classic Editor', 'desheelabs-editor-switch' ); ?>">
                            <input type="hidden" name="desheelabs_editor_status" value="0" />
                            <input type="checkbox" name="desheelabs_editor_status" value="1" <?php checked( 1, $status, true ); ?> />
                            <span class="desheelabs-slider"></span>
                        </label>
                    </div>

                    <div style="margin-top:16px;">
                        <div class="desheelabs-editor-card" style="padding:14px;border-radius:10px;">
                            <h2 style="margin:0 0 10px 0;"><?php echo esc_html__( 'Post Type Toggles', 'desheelabs-editor-switch' ); ?></h2>
                            <p class="desheelabs-editor-muted" style="margin-top:0;"><?php echo esc_html__( 'Choose where Classic Editor should apply when enabled.', 'desheelabs-editor-switch' ); ?></p>

                            <?php foreach ( $types as $type_name => $type_obj ) : ?>
                                <div class="desheelabs-row">
                                    <div class="desheelabs-row-left">
                                        <span class="desheelabs-row-icon"><span class="dashicons dashicons-admin-post"></span></span>
                                        <div class="desheelabs-row-text">
                                            <strong><?php echo esc_html( $type_obj->labels->singular_name ); ?></strong>
                                            <span class="desheelabs-editor-muted"><?php echo esc_html__( 'Enable Classic Editor for', 'desheelabs-editor-switch' ); ?> <?php echo esc_html( $type_obj->labels->name ); ?></span>
                                        </div>
                                    </div>
                                    <label class="desheelabs-toggle" aria-label="<?php echo esc_attr__( 'Enable Classic', 'desheelabs-editor-switch' ); ?>">
                                        <input type="hidden" name="desheelabs_editor_post_type_status[<?php echo esc_attr( $type_name ); ?>]" value="0" />
                                        <input type="checkbox" name="desheelabs_editor_post_type_status[<?php echo esc_attr( $type_name ); ?>]" value="1" <?php checked( 1, (int) $post_type_status[ $type_name ], true ); ?> />
                                        <span class="desheelabs-slider"></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>

                            <div class="desheelabs-row desheelabs-divider">
                                <div class="desheelabs-row-left">
                                    <span class="desheelabs-row-icon"><span class="dashicons dashicons-cart"></span></span>
                                    <div class="desheelabs-row-text">
                                        <strong><?php echo esc_html__( 'WooCommerce Smart Mode', 'desheelabs-editor-switch' ); ?></strong>
                                        <span class="desheelabs-editor-muted"><?php echo esc_html__( 'Automatically sets Product → Block, Post → Classic (when WooCommerce is active).', 'desheelabs-editor-switch' ); ?></span>
                                    </div>
                                </div>
                                <label class="desheelabs-toggle" aria-label="<?php echo esc_attr__( 'WooCommerce Smart Mode', 'desheelabs-editor-switch' ); ?>">
                                    <input type="hidden" name="desheelabs_editor_wc_smart_mode" value="0" />
                                    <input type="checkbox" name="desheelabs_editor_wc_smart_mode" value="1" <?php checked( 1, $wc_smart_mode, true ); ?> />
                                    <span class="desheelabs-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:16px;">
                        <div class="desheelabs-editor-card" style="padding:14px;border-radius:10px;">
                            <h2 style="margin:0 0 10px 0;"><?php echo esc_html__( 'Role Wise Control', 'desheelabs-editor-switch' ); ?></h2>
                            <p class="desheelabs-editor-muted" style="margin-top:0;"><?php echo esc_html__( 'Set default editor preference by role (overrides post type rules).', 'desheelabs-editor-switch' ); ?></p>

                            <div class="desheelabs-row">
                                <div class="desheelabs-row-left">
                                    <span class="desheelabs-row-icon"><span class="dashicons dashicons-admin-users"></span></span>
                                    <div class="desheelabs-row-text">
                                        <strong><?php echo esc_html__( 'Admin', 'desheelabs-editor-switch' ); ?></strong>
                                        <span class="desheelabs-editor-muted"><?php echo esc_html__( 'Admin → Block', 'desheelabs-editor-switch' ); ?></span>
                                    </div>
                                </div>
                                <label class="desheelabs-toggle" aria-label="<?php echo esc_attr__( 'Admin uses Block Editor', 'desheelabs-editor-switch' ); ?>">
                                    <input type="hidden" name="desheelabs_editor_role_rules[administrator]" value="" />
                                    <input type="checkbox" name="desheelabs_editor_role_rules[administrator]" value="block" <?php checked( 'block', (string) $role_rules['administrator'], true ); ?> />
                                    <span class="desheelabs-slider"></span>
                                </label>
                            </div>

                            <div class="desheelabs-row">
                                <div class="desheelabs-row-left">
                                    <span class="desheelabs-row-icon"><span class="dashicons dashicons-admin-users"></span></span>
                                    <div class="desheelabs-row-text">
                                        <strong><?php echo esc_html__( 'Author', 'desheelabs-editor-switch' ); ?></strong>
                                        <span class="desheelabs-editor-muted"><?php echo esc_html__( 'Author → Classic', 'desheelabs-editor-switch' ); ?></span>
                                    </div>
                                </div>
                                <label class="desheelabs-toggle" aria-label="<?php echo esc_attr__( 'Author uses Classic Editor', 'desheelabs-editor-switch' ); ?>">
                                    <input type="hidden" name="desheelabs_editor_role_rules[author]" value="" />
                                    <input type="checkbox" name="desheelabs_editor_role_rules[author]" value="classic" <?php checked( 'classic', (string) $role_rules['author'], true ); ?> />
                                    <span class="desheelabs-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:16px;">
                        <div class="desheelabs-editor-card" style="padding:14px;border-radius:10px;">
                            <h2 style="margin:0 0 10px 0;"><?php echo esc_html__( 'Editor Lock Mode', 'desheelabs-editor-switch' ); ?></h2>
                            <p class="desheelabs-editor-muted" style="margin-top:0;"><?php echo esc_html__( 'When locked, users cannot override the editor choice.', 'desheelabs-editor-switch' ); ?></p>

                            <div class="desheelabs-row">
                                <div class="desheelabs-row-left">
                                    <span class="desheelabs-row-icon"><span class="dashicons dashicons-lock"></span></span>
                                    <div class="desheelabs-row-text">
                                        <strong><?php echo esc_html__( 'Allow users to switch editor', 'desheelabs-editor-switch' ); ?></strong>
                                        <span class="desheelabs-editor-muted"><?php echo esc_html__( 'If enabled, users can add a URL parameter to switch for that request.', 'desheelabs-editor-switch' ); ?></span>
                                    </div>
                                </div>
                                <label class="desheelabs-toggle" aria-label="<?php echo esc_attr__( 'Allow users to switch editor', 'desheelabs-editor-switch' ); ?>">
                                    <input type="hidden" name="desheelabs_editor_allow_user_switch" value="0" />
                                    <input type="checkbox" name="desheelabs_editor_allow_user_switch" value="1" <?php checked( 1, $allow_user_switch, true ); ?> />
                                    <span class="desheelabs-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:16px;">
                        <div class="desheelabs-editor-card" style="padding:14px;border-radius:10px;">
                            <h2 style="margin:0 0 10px 0;"><?php echo esc_html__( 'Performance', 'desheelabs-editor-switch' ); ?></h2>
                            <p class="desheelabs-editor-muted" style="margin-top:0;"><?php echo esc_html__( 'Conditionally remove unused block CSS on the frontend when a page has no blocks.', 'desheelabs-editor-switch' ); ?></p>

                            <div class="desheelabs-row">
                                <div class="desheelabs-row-left">
                                    <span class="desheelabs-row-icon"><span class="dashicons dashicons-performance"></span></span>
                                    <div class="desheelabs-row-text">
                                        <strong><?php echo esc_html__( 'Optimize block CSS', 'desheelabs-editor-switch' ); ?></strong>
                                        <span class="desheelabs-editor-muted"><?php echo esc_html__( 'Only affects non-block themes and only when no blocks are detected.', 'desheelabs-editor-switch' ); ?></span>
                                    </div>
                                </div>
                                <label class="desheelabs-toggle" aria-label="<?php echo esc_attr__( 'Optimize block CSS', 'desheelabs-editor-switch' ); ?>">
                                    <input type="hidden" name="desheelabs_editor_optimize_block_css" value="0" />
                                    <input type="checkbox" name="desheelabs_editor_optimize_block_css" value="1" <?php checked( 1, $optimize_block_css, true ); ?> />
                                    <span class="desheelabs-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="desheelabs-savebar">
                        <div class="desheelabs-editor-muted">
                            <code>?desheelabs-editor=classic</code>
                            <span style="margin:0 6px;"><?php echo esc_html__( 'or', 'desheelabs-editor-switch' ); ?></span>
                            <code>?desheelabs-editor=block</code>
                        </div>
                        <?php submit_button( esc_html__( 'Save Changes', 'desheelabs-editor-switch' ), 'primary', 'submit', false ); ?>
                    </div>
                </form>
            </div>

            <div class="desheelabs-editor-card">
                <h2><?php echo esc_html__( 'Status', 'desheelabs-editor-switch' ); ?></h2>
                <?php if ( $status === 1 ) : ?>
                    <p><strong><?php echo esc_html__( 'Classic Editor is enabled.', 'desheelabs-editor-switch' ); ?></strong></p>
                    <p class="desheelabs-editor-muted"><?php echo esc_html__( 'Your site will prefer the classic editor experience where applicable.', 'desheelabs-editor-switch' ); ?></p>
                <?php else : ?>
                    <p><strong><?php echo esc_html__( 'Block Editor is enabled.', 'desheelabs-editor-switch' ); ?></strong></p>
                    <p class="desheelabs-editor-muted"><?php echo esc_html__( 'Your site will use the default WordPress block editor.', 'desheelabs-editor-switch' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}

function desheelabs_editor_switch_admin_bar_menu( $wp_admin_bar ) {
    if ( ! $wp_admin_bar instanceof WP_Admin_Bar ) {
        return;
    }

    $allow = (int) desheelabs_editor_switch_get_option_cached( 'desheelabs_editor_allow_user_switch', 0 );
    if ( $allow !== 1 ) {
        return;
    }

    if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
        return;
    }

    if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
        return;
    }

    $request_uri = esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) );
    $base_url    = esc_url_raw( remove_query_arg( array( 'desheelabs-editor', 'desheelabs_editor_nonce' ), $request_uri ) );
    $nonce       = wp_create_nonce( 'desheelabs_editor_user_override' );

    $classic_url = add_query_arg(
        array(
            'desheelabs-editor'       => rawurlencode( 'classic' ),
            'desheelabs_editor_nonce' => rawurlencode( $nonce ),
        ),
        $base_url
    );

    $block_url = add_query_arg(
        array(
            'desheelabs-editor'       => rawurlencode( 'block' ),
            'desheelabs_editor_nonce' => rawurlencode( $nonce ),
        ),
        $base_url
    );

    $clear_url = $base_url;

    $wp_admin_bar->add_node(
        array(
            'id'    => 'desheelabs-editor-switch',
            'title' => esc_html__( 'Editor Switch', 'desheelabs-editor-switch' ),
            'href'  => false,
        )
    );

    $wp_admin_bar->add_node(
        array(
            'id'     => 'desheelabs-editor-switch-classic',
            'parent' => 'desheelabs-editor-switch',
            'title'  => esc_html__( 'Use Classic', 'desheelabs-editor-switch' ),
            'href'   => esc_url( $classic_url ),
        )
    );

    $wp_admin_bar->add_node(
        array(
            'id'     => 'desheelabs-editor-switch-block',
            'parent' => 'desheelabs-editor-switch',
            'title'  => esc_html__( 'Use Block', 'desheelabs-editor-switch' ),
            'href'   => esc_url( $block_url ),
        )
    );

    $wp_admin_bar->add_node(
        array(
            'id'     => 'desheelabs-editor-switch-clear',
            'parent' => 'desheelabs-editor-switch',
            'title'  => esc_html__( 'Clear Override', 'desheelabs-editor-switch' ),
            'href'   => esc_url( $clear_url ),
        )
    );
}
add_action( 'admin_bar_menu', 'desheelabs_editor_switch_admin_bar_menu', 100 );
