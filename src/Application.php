<?php

namespace App;

require_once plugin_dir_path(__FILE__) . '../vendor/autoload.php';

use App\Components\AdminPages\MainPage;
use App\Components\AdminPages\SettingsPage;
use App\Components\GutenbergBlocks\Block;


/**
 * Plugin
 * 
 * Main entry for the Wordpress plugin application.
 */
class Application
{

  public function __construct()
  {
    $this->app();
  }

  public function app()
  {
    $main_menu_page = new MainPage;
    $main_menu_page->RegisterMenuPage();

    $settingsPage = new SettingsPage;
    $settingsPage->RegisterSettingsPage();

    $block = new Block;
    $block->RegisterBlock();
  }
}
