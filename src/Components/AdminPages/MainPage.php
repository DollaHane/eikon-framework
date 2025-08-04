<?php

namespace App\Components\AdminPages;

use App\Framework\Admin\AddMenuPage;
use App\Framework\WP\WPCapability;
use App\Framework\Register\RegisterScript;
use App\Framework\Renertia\Renertia;
use App\Framework\WP\WPScriptType;
use App\Framework\Utilities\Config;

class MainPage
{
    private $config;

    public function __construct()
    {
        $this->config = Config::getPageConfig(0, 'main_page');
    }

    public function RegisterMenuPage()
    {
        $add_menu_page = new AddMenuPage(
            page_title: 'Eikon Plugin Main Page',
            menu_title: 'Eikon',
            capability: WPCapability::EditPosts,
            menu_slug: $this->config['menu_slug'],
            callback_function: [$this, 'RenderMenuPage'],
            icon_url: 'dashicons-admin-tools',
            position: 21
        );
        $add_menu_page->register();

        $register_main_menu_script = new RegisterScript($this->config['register_script_handle'], $this->config['build_output'], $this->config['project_file'], [], WPScriptType::Admin);
        $register_main_menu_script->register();
    }


    public function RenderMenuPage()
    {
        $data = [
            [
                'title' => 'Getting Started',
                'description' => 'Paste the "eikon" directory containing the plugin files into your Wordpress plugins folder'
            ],
            [
                'title' => 'Installation',
                'description' => 'In your Wordpress admin dashboard, navigate to "Plugins" and activate Eikon.'
            ],
        ];

        Renertia::render($this->config['component_name'], $data);
    }
}
