<?php
/**
 * Plugin Name: Bobiwobie
 * Description: Functionality of the ITB X belluzzifioravanti
 * Author: Chyann
 * Text Domain: Bobiwobie-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
    
}

// Load Calls module
require_once plugin_dir_path(__FILE__) . 'modules/calls/calls.php';
require_once plugin_dir_path(__FILE__) . 'modules/homepage/homepage.php';
