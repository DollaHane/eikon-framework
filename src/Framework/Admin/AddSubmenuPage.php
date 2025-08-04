<?php

namespace App\Framework\Admin;

use App\Framework\WP\WPCapability;

class AddSubmenuPage {

  private string $parent_slug;
  private string $page_title;
  private string $menu_title;
  private WPCapability $capability;
  private string $menu_slug;
  private $callback_function;

  /**
   * SubmenuPage Constructor.
   * 
   * @param string $parent_slug The slug used for this menus parent (eg. 'my_app_main_menu').
   * @param string $page_title The title that will appear at the top of the page.
   * @param string $menu_title The text displayed in the WordPress admin menu tab.
   * @param WPCapability $capability The user capability required to access the menu (e.g., manage_options).
   * @param string $menu_slug A unique slug for the menu page (e.g., 'your_app_sub_menu_page').
   * @param callable $callback_function The function that renders the page content.
   */
  public function __construct($parent_slug, $page_title, $menu_title, $capability, $menu_slug, $callback_function) {
    $this->parent_slug = $parent_slug;
    $this->page_title = $page_title;
    $this->menu_title = $menu_title;
    $this->capability = $capability;
    $this->menu_slug = $menu_slug;
    $this->callback_function = $callback_function;
  }

  public function register(): void 
  {
    add_action('admin_menu', function () {
      add_submenu_page(
        $this->parent_slug,
        $this->page_title,
        $this->menu_title,
        $this->capability->value,
        $this->menu_slug,
        $this->callback_function
      );
    });
  }
}