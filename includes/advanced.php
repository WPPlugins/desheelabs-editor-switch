<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Personal preferences are scoped to the current WordPress site. */
function desheelabs_editor_switch_user_key( $suffix ) {
    global $wpdb;
    return $wpdb->get_blog_prefix() . 'desheelabs_editor_' . $suffix;
}

function desheelabs_editor_switch_personal_preference() {
    if ( 1 !== (int) get_option( 'desheelabs_editor_allow_user_switch', 0 ) || ! is_user_logged_in() ) {
        return '';
    }
    $user_id = get_current_user_id();
    $mode = get_user_meta( $user_id, desheelabs_editor_switch_user_key( 'preference' ), true );
    if ( 'remember' === $mode ) {
        $mode = get_user_meta( $user_id, desheelabs_editor_switch_user_key( 'last_choice' ), true );
    }
    return in_array( $mode, array( 'classic', 'block' ), true ) ? $mode : '';
}

function desheelabs_editor_switch_profile( $user ) {
    if ( get_current_user_id() !== (int) $user->ID || 1 !== (int) get_option( 'desheelabs_editor_allow_user_switch', 0 ) ) {
        return;
    }
    $mode = get_user_meta( $user->ID, desheelabs_editor_switch_user_key( 'preference' ), true );
    ?>
    <h2><?php esc_html_e( 'DesheeLabs Editor Preferences', 'desheelabs-editor-switch' ); ?></h2>
    <?php wp_nonce_field( 'desheelabs_editor_profile', 'desheelabs_editor_profile_nonce' ); ?>
    <table class="form-table" role="presentation"><tr>
        <th><label for="desheelabs-personal-editor"><?php esc_html_e( 'Personal editor preference', 'desheelabs-editor-switch' ); ?></label></th>
        <td><select id="desheelabs-personal-editor" name="desheelabs_editor_personal">
            <option value="" <?php selected( '', $mode ); ?>><?php esc_html_e( 'Inherit', 'desheelabs-editor-switch' ); ?></option>
            <option value="classic" <?php selected( 'classic', $mode ); ?>><?php esc_html_e( 'Classic', 'desheelabs-editor-switch' ); ?></option>
            <option value="block" <?php selected( 'block', $mode ); ?>><?php esc_html_e( 'Block (if supported)', 'desheelabs-editor-switch' ); ?></option>
            <option value="remember" <?php selected( 'remember', $mode ); ?>><?php esc_html_e( 'Remember last explicit switch', 'desheelabs-editor-switch' ); ?></option>
        </select><p class="description"><?php esc_html_e( 'Saved per-post and role rules take priority. Remember mode stores your last toolbar or post-list editor selection on this site.', 'desheelabs-editor-switch' ); ?></p></td>
    </tr></table>
    <?php
}
add_action( 'show_user_profile', 'desheelabs_editor_switch_profile' );

function desheelabs_editor_switch_save_profile( $user_id ) {
    if ( get_current_user_id() !== (int) $user_id || ! current_user_can( 'edit_user', $user_id ) || 1 !== (int) get_option( 'desheelabs_editor_allow_user_switch', 0 ) ) {
        return;
    }
    if ( ! isset( $_POST['desheelabs_editor_profile_nonce'], $_POST['desheelabs_editor_personal'] ) || ! is_string( $_POST['desheelabs_editor_profile_nonce'] ) || ! is_string( $_POST['desheelabs_editor_personal'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['desheelabs_editor_profile_nonce'] ) ), 'desheelabs_editor_profile' ) ) {
        return;
    }
    $mode = sanitize_key( wp_unslash( $_POST['desheelabs_editor_personal'] ) );
    if ( ! in_array( $mode, array( '', 'classic', 'block', 'remember' ), true ) ) {
        return;
    }
    if ( '' === $mode ) {
        delete_user_meta( $user_id, desheelabs_editor_switch_user_key( 'preference' ) );
        delete_user_meta( $user_id, desheelabs_editor_switch_user_key( 'last_choice' ) );
    } else {
        update_user_meta( $user_id, desheelabs_editor_switch_user_key( 'preference' ), $mode );
    }
}
add_action( 'personal_options_update', 'desheelabs_editor_switch_save_profile' );

/** Only remember an explicit, nonce-protected switch on an editable post. */
function desheelabs_editor_switch_remember_choice() {
    if ( ! is_user_logged_in() || 'remember' !== get_user_meta( get_current_user_id(), desheelabs_editor_switch_user_key( 'preference' ), true ) ) {
        return;
    }
    $choice = desheelabs_editor_switch_user_override_editor();
    if ( '' === $choice || ! isset( $_GET['post'] ) || ! is_string( $_GET['post'] ) ) {
        return;
    }
    // The explicit switch nonce is verified by desheelabs_editor_switch_user_override_editor().
    $post_id = absint( wp_unslash( $_GET['post'] ) );
    $post = get_post( $post_id );
    if ( ! $post instanceof WP_Post || ! current_user_can( 'edit_post', $post_id ) || ! post_type_supports( $post->post_type, 'editor' ) ) {
        return;
    }
    if ( 'block' === $choice && ! use_block_editor_for_post_type( $post->post_type ) ) {
        return;
    }
    update_user_meta( get_current_user_id(), desheelabs_editor_switch_user_key( 'last_choice' ), $choice );
}
add_action( 'load-post.php', 'desheelabs_editor_switch_remember_choice' );

function desheelabs_editor_switch_bulk_columns( $columns ) {
    $columns['desheelabs_editor_rule'] = __( 'Editor rule', 'desheelabs-editor-switch' );
    return $columns;
}

function desheelabs_editor_switch_bulk_column_value( $column, $post_id ) {
    if ( 'desheelabs_editor_rule' !== $column ) {
        return;
    }
    $mode = desheelabs_editor_switch_get_per_post_override( $post_id );
    if ( 'classic' === $mode ) {
        esc_html_e( 'Classic', 'desheelabs-editor-switch' );
    } elseif ( 'block' === $mode ) {
        esc_html_e( 'Block (if supported)', 'desheelabs-editor-switch' );
    } else {
        esc_html_e( 'Inherit', 'desheelabs-editor-switch' );
    }
}

function desheelabs_editor_switch_bulk_actions( $actions ) {
    $actions['desheelabs_editor_classic'] = __( 'Editor rule: Classic', 'desheelabs-editor-switch' );
    $actions['desheelabs_editor_block'] = __( 'Editor rule: Block', 'desheelabs-editor-switch' );
    $actions['desheelabs_editor_inherit'] = __( 'Editor rule: Inherit', 'desheelabs-editor-switch' );
    return $actions;
}

function desheelabs_editor_switch_handle_bulk( $redirect, $action, $ids ) {
    $rules = array( 'desheelabs_editor_classic' => 'classic', 'desheelabs_editor_block' => 'block', 'desheelabs_editor_inherit' => '' );
    if ( ! isset( $rules[ $action ] ) || ! is_array( $ids ) ) {
        return $redirect;
    }
    check_admin_referer( 'bulk-posts' );
    $count = 0;
    $screen = get_current_screen();
    foreach ( array_unique( array_map( 'absint', $ids ) ) as $id ) {
        $post = get_post( $id );
        if ( ! $post instanceof WP_Post || ! $screen || $screen->post_type !== $post->post_type ||
            ! current_user_can( 'edit_post', $id ) || ! post_type_supports( $post->post_type, 'editor' ) ||
            'trash' === $post->post_status || wp_is_post_revision( $id ) || wp_is_post_autosave( $id ) ) {
            continue;
        }
        $before = desheelabs_editor_switch_get_per_post_override( $id );
        $choice = $rules[ $action ];
        if ( $before === $choice ) {
            continue;
        }
        $changed = '' === $choice ? delete_post_meta( $id, '_desheelabs_editor_override' ) : update_post_meta( $id, '_desheelabs_editor_override', $choice );
        if ( $changed ) {
            ++$count;
        }
    }
    if ( $count ) {
        desheelabs_editor_switch_audit( 'bulk', $count );
    }
    set_transient( 'desheelabs_editor_bulk_' . get_current_user_id(), $count + 1, 60 );
    return $redirect;
}

function desheelabs_editor_switch_register_list_controls() {
    foreach ( desheelabs_editor_switch_get_supported_post_types() as $type => $object ) {
        add_filter( 'manage_' . $type . '_posts_columns', 'desheelabs_editor_switch_bulk_columns' );
        add_action( 'manage_' . $type . '_posts_custom_column', 'desheelabs_editor_switch_bulk_column_value', 10, 2 );
        add_filter( 'bulk_actions-edit-' . $type, 'desheelabs_editor_switch_bulk_actions' );
        add_filter( 'handle_bulk_actions-edit-' . $type, 'desheelabs_editor_switch_handle_bulk', 10, 3 );
    }
}
add_action( 'admin_init', 'desheelabs_editor_switch_register_list_controls' );

function desheelabs_editor_switch_bulk_notice() {
    $screen = get_current_screen();
    if ( ! $screen || 'edit' !== $screen->base ) {
        return;
    }
    $key = 'desheelabs_editor_bulk_' . get_current_user_id();
    $count = get_transient( $key );
    if ( false !== $count ) {
        delete_transient( $key );
        // translators: %s is the number of changed posts.
        printf( '<div class="notice notice-success is-dismissible"><p>%s</p></div>', esc_html( sprintf( __( 'Editor rules updated for %s items.', 'desheelabs-editor-switch' ), number_format_i18n( max( 0, (int) $count - 1 ) ) ) ) );
    }
}
add_action( 'admin_notices', 'desheelabs_editor_switch_bulk_notice' );

/** Optional local log; only event type, UTC timestamp and count. */
function desheelabs_editor_switch_audit( $event, $count = 1 ) {
    if ( 1 !== (int) get_option( 'desheelabs_editor_audit_enabled', 0 ) || ! in_array( $event, array( 'settings', 'bulk' ), true ) ) {
        return;
    }
    $entries = get_option( 'desheelabs_editor_audit_log', array() );
    $entries = is_array( $entries ) ? $entries : array();
    array_unshift( $entries, array( 'time' => time(), 'event' => $event, 'count' => absint( $count ) ) );
    update_option( 'desheelabs_editor_audit_log', array_slice( $entries, 0, 50 ), false );
}

function desheelabs_editor_switch_audit_option( $name ) {
    static $recorded = false;
    if ( ! $recorded && array_key_exists( $name, desheelabs_editor_switch_option_defaults() ) && 1 === (int) get_option( 'desheelabs_editor_audit_enabled', 0 ) ) {
        $recorded = true;
        desheelabs_editor_switch_audit( 'settings' );
    }
}
add_action( 'updated_option', 'desheelabs_editor_switch_audit_option' );
add_action( 'added_option', 'desheelabs_editor_switch_audit_option' );
add_action( 'deleted_option', 'desheelabs_editor_switch_audit_option' );

function desheelabs_editor_switch_clear_log() {
    desheelabs_editor_switch_tools_authorize( 'desheelabs_editor_clear_log' );
    delete_option( 'desheelabs_editor_audit_log' );
    desheelabs_editor_switch_tools_redirect( 'log_cleared' );
}
add_action( 'admin_post_desheelabs_editor_clear_log', 'desheelabs_editor_switch_clear_log' );

function desheelabs_editor_switch_conflicts() {
    if ( ! function_exists( 'is_plugin_active' ) ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $known = array( 'classic-editor/classic-editor.php' => 'Classic Editor', 'gutenberg/gutenberg.php' => 'Gutenberg', 'disable-gutenberg/disable-gutenberg.php' => 'Disable Gutenberg', 'classic-editor-and-classic-widgets/classic-editor-and-classic-widgets.php' => 'Classic Editor and Classic Widgets' );
    return array_filter( $known, static function ( $label, $file ) {
        return is_plugin_active( $file );
    }, ARRAY_FILTER_USE_BOTH );
}

function desheelabs_editor_switch_diagnostics_panel() {
    $known = desheelabs_editor_switch_conflicts();
    ?>
    <section class="desheelabs-card" id="desheelabs-diagnostics">
        <h2><?php esc_html_e( 'Compatibility & diagnostics', 'desheelabs-editor-switch' ); ?></h2>
        <dl class="desheelabs-diagnostics">
            <dt>WordPress</dt><dd><?php echo esc_html( get_bloginfo( 'version' ) ); ?></dd>
            <dt>PHP</dt><dd><?php echo esc_html( PHP_VERSION ); ?></dd>
            <dt><?php esc_html_e( 'Theme type', 'desheelabs-editor-switch' ); ?></dt><dd><?php echo desheelabs_editor_switch_is_block_theme_active() ? esc_html__( 'Block', 'desheelabs-editor-switch' ) : esc_html__( 'Classic / other', 'desheelabs-editor-switch' ); ?></dd>
            <dt><?php esc_html_e( 'Site mode', 'desheelabs-editor-switch' ); ?></dt><dd><?php echo is_multisite() ? esc_html__( 'Multisite', 'desheelabs-editor-switch' ) : esc_html__( 'Single site', 'desheelabs-editor-switch' ); ?></dd>
        </dl>
        <?php if ( $known ) : ?>
            <div class="desheelabs-alert"><strong><?php esc_html_e( 'Potential editor conflicts detected', 'desheelabs-editor-switch' ); ?></strong><ul>
            <?php foreach ( $known as $label ) : ?><li><?php echo esc_html( $label ); ?></li><?php endforeach; ?>
            </ul><p><?php esc_html_e( 'These active plugins may affect editor selection. Test both editors before changing plugin activation.', 'desheelabs-editor-switch' ); ?></p></div>
        <?php else : ?>
            <p><?php esc_html_e( 'No known editor-switching plugins detected. This is not a full compatibility test.', 'desheelabs-editor-switch' ); ?></p>
        <?php endif; ?>
        <p><?php esc_html_e( 'Diagnostics are local and do not send site data externally.', 'desheelabs-editor-switch' ); ?></p>
    </section>
    <?php
}

function desheelabs_editor_switch_log_panel() {
    $entries = get_option( 'desheelabs_editor_audit_log', array() );
    $entries = is_array( $entries ) ? array_slice( $entries, 0, 50 ) : array();
    ?>
    <section class="desheelabs-card" id="desheelabs-activity">
        <h2><?php esc_html_e( 'Activity log', 'desheelabs-editor-switch' ); ?></h2>
        <p><?php esc_html_e( 'Optional local log of up to 50 settings and bulk events. No user names or content are recorded.', 'desheelabs-editor-switch' ); ?></p>
        <?php if ( $entries ) : ?>
            <div class="desheelabs-table-scroll"><table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Event', 'desheelabs-editor-switch' ); ?></th><th><?php esc_html_e( 'Time', 'desheelabs-editor-switch' ); ?></th></tr></thead><tbody>
            <?php foreach ( $entries as $entry ) : ?>
                <?php if ( ! is_array( $entry ) || ! isset( $entry['event'], $entry['time'], $entry['count'] ) ) { continue; } ?>
                <tr><td><?php echo 'bulk' === $entry['event'] ? esc_html__( 'Bulk editor rules', 'desheelabs-editor-switch' ) . ' (' . esc_html( number_format_i18n( (int) $entry['count'] ) ) . ')' : esc_html__( 'Settings changed', 'desheelabs-editor-switch' ); ?></td><td><?php echo esc_html( get_date_from_gmt( gmdate( 'Y-m-d H:i:s', (int) $entry['time'] ), get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ); ?></td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
            <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
                <input type="hidden" name="action" value="desheelabs_editor_clear_log">
                <?php wp_nonce_field( 'desheelabs_editor_clear_log' ); ?>
                <?php submit_button( __( 'Clear log', 'desheelabs-editor-switch' ), 'secondary', 'submit', false ); ?>
            </form>
        <?php else : ?><p><?php esc_html_e( 'No recorded activity.', 'desheelabs-editor-switch' ); ?></p><?php endif; ?>
    </section>
    <?php
}

function desheelabs_editor_switch_network_menu() {
    add_submenu_page( 'settings.php', __( 'DesheeLabs Editor Switch', 'desheelabs-editor-switch' ), __( 'DesheeLabs Editor Switch', 'desheelabs-editor-switch' ), 'manage_network_options', 'desheelabs-editor-network', 'desheelabs_editor_switch_network_page' );
}
add_action( 'network_admin_menu', 'desheelabs_editor_switch_network_menu' );

function desheelabs_editor_switch_network_page() {
    if ( ! current_user_can( 'manage_network_options' ) ) {
        return;
    }
    // Read-only pagination; the capability check above limits access to network administrators.
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $page = isset( $_GET['paged'] ) && is_string( $_GET['paged'] ) ? max( 1, min( 10000, absint( wp_unslash( $_GET['paged'] ) ) ) ) : 1;
    $sites = get_sites( array( 'network_id' => get_current_network_id(), 'number' => 21, 'offset' => ( $page - 1 ) * 20, 'deleted' => 0, 'archived' => 0, 'spam' => 0 ) );
    $base = network_admin_url( 'settings.php?page=desheelabs-editor-network' );
    if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $network_active = is_plugin_active_for_network( 'desheelabs-editor-switch/desheelabs-editor-switch.php' );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'DesheeLabs Editor Switch — Network overview', 'desheelabs-editor-switch' ); ?></h1>
        <p><?php esc_html_e( 'Settings are managed independently on each active site. No network-wide rules are applied automatically.', 'desheelabs-editor-switch' ); ?></p>
        <table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Site', 'desheelabs-editor-switch' ); ?></th><th><?php esc_html_e( 'Plugin status', 'desheelabs-editor-switch' ); ?></th><th><?php esc_html_e( 'Settings', 'desheelabs-editor-switch' ); ?></th></tr></thead><tbody>
            <?php foreach ( array_slice( $sites, 0, 20 ) as $site ) : ?>
                <?php $active = $network_active || in_array( 'desheelabs-editor-switch/desheelabs-editor-switch.php', (array) get_blog_option( $site->blog_id, 'active_plugins', array() ), true ); ?>
                <tr><td><?php echo esc_html( $site->domain . $site->path ); ?></td><td><?php echo $active ? esc_html__( 'Active', 'desheelabs-editor-switch' ) : esc_html__( 'Not active', 'desheelabs-editor-switch' ); ?></td><td>
                    <?php if ( $active ) : ?><a href="<?php echo esc_url( get_admin_url( $site->blog_id, 'options-general.php?page=desheelabs-editor' ) ); ?>"><?php esc_html_e( 'Open settings', 'desheelabs-editor-switch' ); ?></a><?php else : ?>—<?php endif; ?>
                </td></tr>
            <?php endforeach; ?>
        </tbody></table>
        <p><?php if ( $page > 1 ) : ?><a class="button" href="<?php echo esc_url( add_query_arg( 'paged', $page - 1, $base ) ); ?>"><?php esc_html_e( 'Previous', 'desheelabs-editor-switch' ); ?></a><?php endif; ?>
        <?php if ( count( $sites ) > 20 ) : ?><a class="button" href="<?php echo esc_url( add_query_arg( 'paged', $page + 1, $base ) ); ?>"><?php esc_html_e( 'Next', 'desheelabs-editor-switch' ); ?></a><?php endif; ?></p>
    </div>
    <?php
}
