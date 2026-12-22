<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function desheelabs_editor_switch_add_menu() {
    add_options_page(
        __( 'DesheeLabs Editor Switch Settings', 'desheelabs-editor-switch' ),
        __( 'DesheeLabs Editor Switch', 'desheelabs-editor-switch' ),
        'manage_options',
        'desheelabs-editor',
        'desheelabs_editor_switch_settings_page'
    );
}
add_action( 'admin_menu', 'desheelabs_editor_switch_add_menu' );

function desheelabs_editor_switch_admin_assets( $hook ) {
    if ( 'settings_page_desheelabs-editor' !== $hook ) {
        return;
    }
    wp_enqueue_style( 'desheelabs-editor-switch-admin', plugins_url( 'assets/admin.css', dirname( __DIR__ ) . '/desheelabs-editor-switch.php' ), array(), '1.3.0' );
    wp_enqueue_script( 'desheelabs-editor-switch-admin', plugins_url( 'assets/admin.js', dirname( __DIR__ ) . '/desheelabs-editor-switch.php' ), array(), '1.3.0', true );
    wp_localize_script( 'desheelabs-editor-switch-admin', 'desheeLabsEditorStrings', array(
        'classic' => __( 'Classic Editor', 'desheelabs-editor-switch' ),
        'block' => __( 'Block Editor', 'desheelabs-editor-switch' ),
        'unsupported' => __( 'Block editor unavailable; WordPress decides the fallback.', 'desheelabs-editor-switch' ),
        'temporary' => __( 'Temporary switch', 'desheelabs-editor-switch' ),
        'post' => __( 'Per-post override', 'desheelabs-editor-switch' ),
        'role' => __( 'Role rule', 'desheelabs-editor-switch' ),
        'woo' => __( 'WooCommerce smart mode', 'desheelabs-editor-switch' ),
        'type' => __( 'Post type preference', 'desheelabs-editor-switch' ),
        'default' => __( 'WordPress default', 'desheelabs-editor-switch' ),
        'unsaved' => __( 'Unsaved changes', 'desheelabs-editor-switch' ),
        'saved' => __( 'No unsaved changes', 'desheelabs-editor-switch' ),
    ) );
}
add_action( 'admin_enqueue_scripts', 'desheelabs_editor_switch_admin_assets' );

function desheelabs_editor_switch_option_defaults() {
    return array(
        'desheelabs_editor_status' => 0,
        'desheelabs_editor_allow_user_switch' => 0,
        'desheelabs_editor_optimize_block_css' => 0,
        'desheelabs_editor_wc_smart_mode' => 0,
        'desheelabs_editor_widgets_mode' => 'inherit',
        'desheelabs_editor_role_rules' => array(),
        'desheelabs_editor_post_type_status' => array(),
    );
}

function desheelabs_editor_switch_register_settings() {
    foreach ( desheelabs_editor_switch_option_defaults() as $name => $default ) {
        $callback = 'desheelabs_editor_switch_sanitize_status';
        if ( 'desheelabs_editor_role_rules' === $name ) {
            $callback = 'desheelabs_editor_switch_sanitize_role_rules';
        } elseif ( 'desheelabs_editor_post_type_status' === $name ) {
            $callback = 'desheelabs_editor_switch_sanitize_post_type_status';
        }
        if ( 'desheelabs_editor_widgets_mode' === $name ) {
            $callback = 'desheelabs_editor_switch_sanitize_widgets_mode';
        }
        register_setting( 'desheelabs_editor_settings_group', $name, array(
            'type' => is_array( $default ) ? 'array' : ( is_string( $default ) ? 'string' : 'integer' ),
            'default' => $default,
            'sanitize_callback' => $callback,
        ) );
    }
}
add_action( 'admin_init', 'desheelabs_editor_switch_register_settings' );

function desheelabs_editor_switch_sanitize_status( $value ) {
    return in_array( $value, array( 1, '1', true ), true ) ? 1 : 0;
}

function desheelabs_editor_switch_sanitize_widgets_mode( $value ) {
    return in_array( $value, array( 'inherit', 'classic', 'default' ), true ) ? $value : 'inherit';
}

function desheelabs_editor_switch_clean_map( $value, $role_map ) {
    $out = array();
    if ( ! is_array( $value ) ) {
        return $out;
    }
    foreach ( $value as $key => $rule ) {
        if ( ! is_string( $key ) || '' === $key || sanitize_key( $key ) !== $key ) {
            continue;
        }
        if ( $role_map ) {
            if ( in_array( $rule, array( '', 'classic', 'block' ), true ) ) {
                $out[ $key ] = $rule;
            }
        } elseif ( in_array( $rule, array( 0, 1, '0', '1', false, true ), true ) ) {
            $out[ $key ] = desheelabs_editor_switch_sanitize_status( $rule );
        }
    }
    return $out;
}

function desheelabs_editor_switch_sanitize_post_type_status( $value ) {
    return desheelabs_editor_switch_clean_map( $value, false );
}

function desheelabs_editor_switch_sanitize_role_rules( $value ) {
    return desheelabs_editor_switch_clean_map( $value, true );
}

function desheelabs_editor_switch_settings_snapshot() {
    $out = array();
    foreach ( desheelabs_editor_switch_option_defaults() as $name => $default ) {
        $value = get_option( $name, $default );
        if ( 'desheelabs_editor_role_rules' === $name ) {
            $out[ $name ] = desheelabs_editor_switch_sanitize_role_rules( $value );
        } elseif ( 'desheelabs_editor_post_type_status' === $name ) {
            $out[ $name ] = desheelabs_editor_switch_sanitize_post_type_status( $value );
        } elseif ( 'desheelabs_editor_widgets_mode' === $name ) {
            $out[ $name ] = desheelabs_editor_switch_sanitize_widgets_mode( $value );
        } else {
            $out[ $name ] = desheelabs_editor_switch_sanitize_status( $value );
        }
    }
    return $out;
}

function desheelabs_editor_switch_toggle( $name, $value, $label, $description ) {
    ?>
    <label class="desheelabs-row">
        <span><strong><?php echo esc_html( $label ); ?></strong><small><?php echo esc_html( $description ); ?></small></span>
        <span class="desheelabs-toggle">
            <input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0">
            <input type="checkbox" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( 1, $value ); ?>>
            <span class="desheelabs-slider" aria-hidden="true"></span>
        </span>
    </label>
    <?php
}

function desheelabs_editor_switch_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $s = desheelabs_editor_switch_settings_snapshot();
    $types = desheelabs_editor_switch_get_supported_post_types();
    $roles = wp_roles()->roles;
    $role_rules = $s['desheelabs_editor_role_rules'];
    $type_rules = $s['desheelabs_editor_post_type_status'];
    ?>
    <div class="wrap desheelabs-editor-wrap">
        <h1><?php esc_html_e( 'DesheeLabs Editor Switch', 'desheelabs-editor-switch' ); ?></h1>
        <?php settings_errors(); ?>
        <?php desheelabs_editor_switch_tools_notice(); ?>
        <div class="desheelabs-hero" id="desheelabs-overview">
            <div class="desheelabs-hero-content">
                <div class="desheelabs-brand"><span class="dashicons dashicons-editor-code" aria-hidden="true"></span> DesheeLabs · 1.3.0</div>
                <h2><?php esc_html_e( 'Editor workspace', 'desheelabs-editor-switch' ); ?></h2>
                <p><?php esc_html_e( 'Choose how your team creates and edits content.', 'desheelabs-editor-switch' ); ?></p>
                <span class="desheelabs-pill"><span class="desheelabs-dot"></span><?php echo $s['desheelabs_editor_status'] ? esc_html__( 'Classic preferred', 'desheelabs-editor-switch' ) : esc_html__( 'WordPress default', 'desheelabs-editor-switch' ); ?></span>
            </div>
            <div class="desheelabs-hero-art" aria-hidden="true">
                <div class="desheelabs-window"><span class="dashicons dashicons-editor-kitchensink"></span><i></i><i></i><i></i></div>
                <span class="dashicons dashicons-leftright desheelabs-swap"></span>
                <div class="desheelabs-window blocks"><span class="dashicons dashicons-screenoptions"></span><i></i><i></i><i></i></div>
            </div>
        </div>
        <div class="desheelabs-metrics">
            <div><span class="dashicons dashicons-admin-post" aria-hidden="true"></span><small><?php esc_html_e( 'Supported post types', 'desheelabs-editor-switch' ); ?></small><strong><?php echo esc_html( number_format_i18n( count( $types ) ) ); ?></strong></div>
            <div><span class="dashicons dashicons-admin-users" aria-hidden="true"></span><small><?php esc_html_e( 'Registered roles', 'desheelabs-editor-switch' ); ?></small><strong><?php echo esc_html( number_format_i18n( count( $roles ) ) ); ?></strong></div>
            <div><span class="dashicons dashicons-lock" aria-hidden="true"></span><small><?php esc_html_e( 'Temporary switching', 'desheelabs-editor-switch' ); ?></small><strong><?php echo $s['desheelabs_editor_allow_user_switch'] ? esc_html__( 'Allowed', 'desheelabs-editor-switch' ) : esc_html__( 'Locked', 'desheelabs-editor-switch' ); ?></strong></div>
            <div><span class="dashicons dashicons-cart" aria-hidden="true"></span><small><?php esc_html_e( 'WooCommerce', 'desheelabs-editor-switch' ); ?></small><strong><?php echo class_exists( 'WooCommerce' ) || function_exists( 'WC' ) ? esc_html__( 'Detected', 'desheelabs-editor-switch' ) : esc_html__( 'Not active', 'desheelabs-editor-switch' ); ?></strong></div>
        </div>
        <div class="desheelabs-layout">
            <nav class="desheelabs-nav" aria-label="<?php esc_attr_e( 'Editor settings navigation', 'desheelabs-editor-switch' ); ?>">
                <a href="#desheelabs-overview"><span class="dashicons dashicons-dashboard" aria-hidden="true"></span><?php esc_html_e( 'Overview', 'desheelabs-editor-switch' ); ?></a>
                <a href="#desheelabs-editor-rules"><span class="dashicons dashicons-edit" aria-hidden="true"></span><?php esc_html_e( 'Editor rules', 'desheelabs-editor-switch' ); ?></a>
                <a href="#desheelabs-types"><span class="dashicons dashicons-admin-post" aria-hidden="true"></span><?php esc_html_e( 'Post types', 'desheelabs-editor-switch' ); ?></a>
                <a href="#desheelabs-roles"><span class="dashicons dashicons-admin-users" aria-hidden="true"></span><?php esc_html_e( 'User roles', 'desheelabs-editor-switch' ); ?></a>
                <a href="#desheelabs-performance"><span class="dashicons dashicons-performance" aria-hidden="true"></span><?php esc_html_e( 'Performance', 'desheelabs-editor-switch' ); ?></a>
                <a href="#desheelabs-preview"><span class="dashicons dashicons-visibility" aria-hidden="true"></span><?php esc_html_e( 'Rule simulator', 'desheelabs-editor-switch' ); ?></a>
                <a href="#desheelabs-backup"><span class="dashicons dashicons-database" aria-hidden="true"></span><?php esc_html_e( 'Backup & reset', 'desheelabs-editor-switch' ); ?></a>
            </nav>
            <div class="desheelabs-grid">
            <form method="post" action="options.php" class="desheelabs-main" id="desheelabs-settings-form">
                <?php settings_fields( 'desheelabs_editor_settings_group' ); ?>
                <section class="desheelabs-card" id="desheelabs-editor-rules">
                    <h2><?php esc_html_e( 'Editor preference', 'desheelabs-editor-switch' ); ?></h2>
                    <?php desheelabs_editor_switch_toggle( 'desheelabs_editor_status', $s['desheelabs_editor_status'], __( 'Enable Classic Editor', 'desheelabs-editor-switch' ), __( 'Prefer Classic Editor unless a more specific rule applies.', 'desheelabs-editor-switch' ) ); ?>
                    <?php desheelabs_editor_switch_toggle( 'desheelabs_editor_allow_user_switch', $s['desheelabs_editor_allow_user_switch'], __( 'Allow temporary editor switching', 'desheelabs-editor-switch' ), __( 'Show secure editor-switch links while editing content. Turn off to lock temporary switching.', 'desheelabs-editor-switch' ) ); ?>
                </section>
                <section class="desheelabs-card" id="desheelabs-types">
                    <h2><?php esc_html_e( 'Post types', 'desheelabs-editor-switch' ); ?></h2>
                    <p><?php esc_html_e( 'Choose where the Classic preference applies. Unchecked types use the WordPress default.', 'desheelabs-editor-switch' ); ?></p>
                    <?php foreach ( $types as $name => $type ) : ?>
                        <?php desheelabs_editor_switch_toggle( 'desheelabs_editor_post_type_status[' . $name . ']', isset( $type_rules[ $name ] ) ? $type_rules[ $name ] : 1, $type->labels->singular_name, __( 'Prefer Classic when enabled globally.', 'desheelabs-editor-switch' ) ); ?>
                    <?php endforeach; ?>
                    <?php foreach ( array_diff_key( $type_rules, $types ) as $name => $value ) : ?>
                        <input type="hidden" name="desheelabs_editor_post_type_status[<?php echo esc_attr( $name ); ?>]" value="<?php echo esc_attr( $value ); ?>">
                    <?php endforeach; ?>
                    <?php desheelabs_editor_switch_toggle( 'desheelabs_editor_wc_smart_mode', $s['desheelabs_editor_wc_smart_mode'], __( 'WooCommerce Smart Mode', 'desheelabs-editor-switch' ), __( 'When Classic preference and WooCommerce are active, prefer Classic for posts and the default editor for products.', 'desheelabs-editor-switch' ) ); ?>
                </section>
                <section class="desheelabs-card" id="desheelabs-roles">
                    <h2><?php esc_html_e( 'User roles', 'desheelabs-editor-switch' ); ?></h2>
                    <p><?php esc_html_e( 'Role rules override post type preferences. For users with multiple roles, the first explicit role rule applies.', 'desheelabs-editor-switch' ); ?></p>
                    <?php foreach ( $roles as $name => $role ) : ?>
                        <label class="desheelabs-row">
                            <strong><?php echo esc_html( translate_user_role( $role['name'] ) ); ?></strong>
                            <select name="desheelabs_editor_role_rules[<?php echo esc_attr( $name ); ?>]">
                                <?php $rule = isset( $role_rules[ $name ] ) ? $role_rules[ $name ] : ''; ?>
                                <option value="" <?php selected( '', $rule ); ?>><?php esc_html_e( 'Inherit', 'desheelabs-editor-switch' ); ?></option>
                                <option value="classic" <?php selected( 'classic', $rule ); ?>><?php esc_html_e( 'Classic', 'desheelabs-editor-switch' ); ?></option>
                                <option value="block" <?php selected( 'block', $rule ); ?>><?php esc_html_e( 'Block (if supported)', 'desheelabs-editor-switch' ); ?></option>
                            </select>
                        </label>
                    <?php endforeach; ?>
                    <?php foreach ( array_diff_key( $role_rules, $roles ) as $name => $value ) : ?>
                        <input type="hidden" name="desheelabs_editor_role_rules[<?php echo esc_attr( $name ); ?>]" value="<?php echo esc_attr( $value ); ?>">
                    <?php endforeach; ?>
                </section>
                <section class="desheelabs-card" id="desheelabs-performance">
                    <h2><?php esc_html_e( 'Performance', 'desheelabs-editor-switch' ); ?></h2>
                    <?php desheelabs_editor_switch_toggle( 'desheelabs_editor_optimize_block_css', $s['desheelabs_editor_optimize_block_css'], __( 'Optimize block CSS', 'desheelabs-editor-switch' ), __( 'Requests separate core block styles on classic themes where supported. Global styles are retained.', 'desheelabs-editor-switch' ) ); ?>
                    <label class="desheelabs-row">
                        <span><strong><?php esc_html_e( 'Widgets editor', 'desheelabs-editor-switch' ); ?></strong><small><?php esc_html_e( 'Choose independently from the post editor preference.', 'desheelabs-editor-switch' ); ?></small></span>
                        <select name="desheelabs_editor_widgets_mode">
                            <option value="inherit" <?php selected( 'inherit', $s['desheelabs_editor_widgets_mode'] ); ?>><?php esc_html_e( 'Follow global editor', 'desheelabs-editor-switch' ); ?></option>
                            <option value="classic" <?php selected( 'classic', $s['desheelabs_editor_widgets_mode'] ); ?>><?php esc_html_e( 'Classic widgets', 'desheelabs-editor-switch' ); ?></option>
                            <option value="default" <?php selected( 'default', $s['desheelabs_editor_widgets_mode'] ); ?>><?php esc_html_e( 'WordPress default', 'desheelabs-editor-switch' ); ?></option>
                        </select>
                    </label>
                </section>
                <div class="desheelabs-save"><span id="desheelabs-save-status" role="status"><?php esc_html_e( 'No unsaved changes', 'desheelabs-editor-switch' ); ?></span><?php submit_button( __( 'Save changes', 'desheelabs-editor-switch' ), 'primary', 'submit', false ); ?></div>
            </form>
            <aside class="desheelabs-side">
                <section class="desheelabs-card desheelabs-simulator" id="desheelabs-preview" data-woocommerce="<?php echo class_exists( 'WooCommerce' ) || function_exists( 'WC' ) ? '1' : '0'; ?>">
                    <h2><?php esc_html_e( 'Rule simulator', 'desheelabs-editor-switch' ); ?></h2>
                    <p><?php esc_html_e( 'Preview the current form rules for a hypothetical single-role user. No content or settings are changed.', 'desheelabs-editor-switch' ); ?></p>
                    <noscript><p><?php esc_html_e( 'Enable JavaScript to use the rule simulator.', 'desheelabs-editor-switch' ); ?></p></noscript>
                    <label for="desheelabs-sim-type"><?php esc_html_e( 'Post type', 'desheelabs-editor-switch' ); ?></label>
                    <select id="desheelabs-sim-type">
                        <?php foreach ( $types as $name => $type ) : ?>
                            <option value="<?php echo esc_attr( $name ); ?>" data-compatible="<?php echo ! empty( $type->show_in_rest ) ? '1' : '0'; ?>"><?php echo esc_html( $type->labels->singular_name ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="desheelabs-sim-role"><?php esc_html_e( 'User role', 'desheelabs-editor-switch' ); ?></label>
                    <select id="desheelabs-sim-role"><option value=""><?php esc_html_e( 'No explicit role', 'desheelabs-editor-switch' ); ?></option>
                        <?php foreach ( $roles as $name => $role ) : ?>
                            <option value="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( translate_user_role( $role['name'] ) ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="desheelabs-sim-post"><?php esc_html_e( 'Per-post override', 'desheelabs-editor-switch' ); ?></label>
                    <select id="desheelabs-sim-post"><option value=""><?php esc_html_e( 'Inherit', 'desheelabs-editor-switch' ); ?></option><option value="classic"><?php esc_html_e( 'Classic', 'desheelabs-editor-switch' ); ?></option><option value="block"><?php esc_html_e( 'Block (if supported)', 'desheelabs-editor-switch' ); ?></option></select>
                    <label for="desheelabs-sim-temp"><?php esc_html_e( 'Temporary switch', 'desheelabs-editor-switch' ); ?></label>
                    <select id="desheelabs-sim-temp"><option value=""><?php esc_html_e( 'Inherit', 'desheelabs-editor-switch' ); ?></option><option value="classic"><?php esc_html_e( 'Classic', 'desheelabs-editor-switch' ); ?></option><option value="block"><?php esc_html_e( 'Block (if supported)', 'desheelabs-editor-switch' ); ?></option></select>
                    <label class="desheelabs-confirm"><input type="checkbox" id="desheelabs-sim-compatible" checked> <?php esc_html_e( 'Block editor allowed by other plugins', 'desheelabs-editor-switch' ); ?></label>
                    <div class="desheelabs-result" role="status" aria-live="polite"><small><?php esc_html_e( 'Predicted editor', 'desheelabs-editor-switch' ); ?></small><strong id="desheelabs-sim-result">—</strong><span id="desheelabs-sim-reason"></span></div>
                </section>
                <section class="desheelabs-card">
                    <h2><?php esc_html_e( 'Rule priority', 'desheelabs-editor-switch' ); ?></h2>
                    <ol><li><?php esc_html_e( 'WordPress and plugin compatibility', 'desheelabs-editor-switch' ); ?></li><li><?php esc_html_e( 'Temporary editor switch', 'desheelabs-editor-switch' ); ?></li><li><?php esc_html_e( 'Per-post override', 'desheelabs-editor-switch' ); ?></li><li><?php esc_html_e( 'User role', 'desheelabs-editor-switch' ); ?></li><li><?php esc_html_e( 'WooCommerce / post type preference', 'desheelabs-editor-switch' ); ?></li></ol>
                    <p><?php esc_html_e( 'Per-post overrides are available in the editor meta box and take effect when the editor is reopened.', 'desheelabs-editor-switch' ); ?></p>
                </section>
                <section class="desheelabs-card" id="desheelabs-backup">
                    <h2><?php esc_html_e( 'Settings backup', 'desheelabs-editor-switch' ); ?></h2>
                    <p><?php esc_html_e( 'Export or restore global plugin settings. Individual post overrides are not included.', 'desheelabs-editor-switch' ); ?></p>
                    <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
                        <input type="hidden" name="action" value="desheelabs_editor_export">
                        <?php wp_nonce_field( 'desheelabs_editor_export' ); ?>
                        <?php submit_button( __( 'Export JSON', 'desheelabs-editor-switch' ), 'secondary', 'submit', false ); ?>
                    </form>
                    <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
                        <input type="hidden" name="action" value="desheelabs_editor_import">
                        <?php wp_nonce_field( 'desheelabs_editor_import' ); ?>
                        <label for="desheelabs-import"><?php esc_html_e( 'Paste exported JSON', 'desheelabs-editor-switch' ); ?></label>
                        <textarea id="desheelabs-import" name="desheelabs_editor_import_json" rows="6" required maxlength="65536"></textarea>
                        <label class="desheelabs-confirm"><input type="checkbox" name="desheelabs_editor_confirm" value="1" required> <?php esc_html_e( 'Replace current settings', 'desheelabs-editor-switch' ); ?></label>
                        <?php submit_button( __( 'Import settings', 'desheelabs-editor-switch' ), 'secondary', 'submit', false ); ?>
                    </form>
                    <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
                        <input type="hidden" name="action" value="desheelabs_editor_reset">
                        <?php wp_nonce_field( 'desheelabs_editor_reset' ); ?>
                        <label class="desheelabs-confirm"><input type="checkbox" name="desheelabs_editor_confirm" value="1" required> <?php esc_html_e( 'Reset global settings to defaults', 'desheelabs-editor-switch' ); ?></label>
                        <?php submit_button( __( 'Reset settings', 'desheelabs-editor-switch' ), 'secondary', 'submit', false ); ?>
                    </form>
                </section>
            </aside>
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

    $screen = is_admin() ? get_current_screen() : null;
    $post = get_post();
    if ( ! $screen || 'post' !== $screen->base || ! $post instanceof WP_Post || ! current_user_can( 'edit_post', $post->ID ) ) {
        return;
    }

    $base_url = get_edit_post_link( $post->ID, 'raw' );
    if ( ! $base_url ) {
        return;
    }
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

function desheelabs_editor_switch_row_actions( $actions, $post ) {
    if ( ! is_admin() || ! $post instanceof WP_Post || ! current_user_can( 'edit_post', $post->ID ) ||
        1 !== (int) get_option( 'desheelabs_editor_allow_user_switch', 0 ) || 'trash' === $post->post_status ||
        ! post_type_supports( $post->post_type, 'editor' ) ) {
        return $actions;
    }
    $type = get_post_type_object( $post->post_type );
    $base = get_edit_post_link( $post->ID, 'raw' );
    if ( ! $type || empty( $type->show_in_rest ) || ! $base ) {
        return $actions;
    }
    foreach ( array( 'classic' => __( 'Edit in Classic', 'desheelabs-editor-switch' ), 'block' => __( 'Edit in Block (if supported)', 'desheelabs-editor-switch' ) ) as $mode => $label ) {
        $url = add_query_arg( array( 'desheelabs-editor' => $mode, 'desheelabs_editor_nonce' => wp_create_nonce( 'desheelabs_editor_user_override' ) ), $base );
        $actions[ 'desheelabs_' . $mode ] = '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
    }
    return $actions;
}
add_filter( 'post_row_actions', 'desheelabs_editor_switch_row_actions', 10, 2 );
add_filter( 'page_row_actions', 'desheelabs_editor_switch_row_actions', 10, 2 );

function desheelabs_editor_switch_plugin_links( $links ) {
    array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=desheelabs-editor' ) ) . '">' . esc_html__( 'Settings', 'desheelabs-editor-switch' ) . '</a>' );
    return $links;
}
add_filter( 'plugin_action_links_desheelabs-editor-switch/desheelabs-editor-switch.php', 'desheelabs_editor_switch_plugin_links' );
