<?php

namespace App\Components\AdminPages;

use App\Framework\Admin\AddSubmenuPage;
use App\Framework\WP\WPCapability;
use App\Framework\Register\RegisterScript;
use App\Framework\Renertia\Renertia;
use App\Framework\Utilities\Config;
use App\Framework\WP\WPScriptType;

class SettingsPage
{

  private $parent;
  private $config;

  public function __construct()
  {
    $this->config = Config::getPageConfig(1, 'settings_page');
    $this->parent = Config::getPageConfig(0, 'main_page');
  }

  public function RegisterSettingsPage()
  {

    $register_settings_page_script = new RegisterScript($this->config['register_script_handle'], $this->config['build_output'], $this->config['project_file'], [], WPScriptType::Admin);
    $register_settings_page_script->register();

    $settings_page = new AddSubmenuPage(
      parent_slug: $this->parent['menu_slug'],
      page_title: 'Settings Page',
      menu_title: 'Settings',
      capability: WPCapability::EditPosts,
      menu_slug: $this->config['menu_slug'],
      callback_function: [$this, 'RenderSettingsPage']
    );
    $settings_page->register();
  }

  public function RenderSettingsPage()
  {
    Renertia::render($this->config['component_name'], []);
  }
}
