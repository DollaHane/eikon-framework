<?php

/**
 * Plugin Name: Eikon Plugin Starter
 * Description: Eikon Wordpress plugin developement starter kit.
 * Author: Shane Hubsch
 * Version: 1.0.0
 * Text Domain: eikon-plugin
 */


if (!defined('ABSPATH')) {
    exit;
}

require_once plugin_dir_path(__FILE__) . 'src/Application.php';

use App\Application;

new Application();

