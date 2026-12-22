<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/admin.php';
require_once __DIR__ . '/plugin-list.php';
require_once __DIR__ . '/tools.php';
require_once __DIR__ . '/editor.php';
require_once __DIR__ . '/performance.php';
require_once __DIR__ . '/meta.php';
require_once __DIR__ . '/advanced.php';

function desheelabs_editor_switch_load_translations() {
    load_plugin_textdomain( 'desheelabs-editor-switch', false, dirname( plugin_basename( dirname( __DIR__ ) . '/desheelabs-editor-switch.php' ) ) . '/languages' );
}
add_action( 'init', 'desheelabs_editor_switch_load_translations' );
