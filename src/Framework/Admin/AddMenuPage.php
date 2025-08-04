<?php

namespace App\Framework\Admin;

use App\Framework\WP\WPCapability;

class AddMenuPage
{

  private string $page_title;
  private string $menu_title;
  private WPCapability $capability;
  private string $menu_slug;
  private $callback_function;
  private string $icon_url;
  private int $position;

  /**
   * MenuPage Constructor.
   *
   * @param string $page_title The title that will appear at the top of the page.
   * @param string $menu_title The text displayed in the WordPress admin menu tab.
   * @param WPCapability $capability The user capability required to access the menu (e.g., manage_options).
   * @param string $menu_slug A unique slug for the menu page (e.g., 'your_app_main_menu_page').
   * @param callable $callback_function The function that renders the page content.
   * @param string $icon_url The URL to the icon or a dashicon class (e.g., 'dashicons-admin-tools'). Default: ''.
   * @param int|null $position The position in the menu order (e.g., 20). Default: null (appends to bottom).
   */
  public function __construct($page_title, $menu_title, $capability, $menu_slug, $callback_function, $icon_url, $position)
  {
    $this->page_title = $page_title;
    $this->menu_title = $menu_title;
    $this->capability = $capability;
    $this->menu_slug = $menu_slug;
    $this->callback_function = $callback_function;
    $this->icon_url = $icon_url;
    $this->position = $position;
  }

  /**
   * Renders the menu page within Wordpress admin.
   * 
   * @return void
   */
  public function register(): void
  {
    add_action('admin_menu', function () {
      add_menu_page(
        $this->page_title,
        $this->menu_title,
        $this->capability->value,
        $this->menu_slug,
        $this->callback_function,
        'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-paw-print-icon lucide-paw-print"><circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/></svg>'),
        $this->position,
      );
    });
  }
}
