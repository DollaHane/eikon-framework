<?php

namespace App\Components\GutenbergBlocks;

use App\Framework\Register\RegisterBlockType;
use App\Framework\Register\RegisterScript;
use App\Framework\Register\RegisterStyles;
use App\Framework\Renertia\Renertia;
use App\Framework\Utilities\Config;
use App\Framework\WP\WPScriptDep;
use App\Framework\WP\WPScriptType;

class Block
{
  private $config;

  public function __construct()
  {
    $this->config = Config::getBlockConfig(0, 'eikon_block');
  }

  public function RegisterBlock()
  {
    $register_block = new RegisterBlockType($this->config['register_block_handle'], [$this, 'RenderBlock']);
    $register_block->register();

    $register_block_react_script = new RegisterScript($this->config['register_script_handle'], $this->config['build_output'], $this->config['project_file'], [WPScriptDep::WP_Element], WPScriptType::Frontend);
    $register_block_react_script->register();

    $register_block_styles = new RegisterStyles($this->config['register_style_handle'], $this->config['css_output'], $this->config['project_file'], WPScriptType::Frontend);
    $register_block_styles->register();
  }

  public function RenderBlock()
  {
    $data = [
      [
        'title' => "Listing #1",
        'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod 
        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud 
        exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
      ],
      [
        'title' => "Listing #2",
        'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod 
        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud 
        exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
      ],
      [
        'title' => "Listing #3",
        'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod 
        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud 
        exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
      ],
      [
        'title' => "Listing #4",
        'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod 
        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud 
        exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
      ]
    ];

    ob_start();
?>
    <div>
      <?php Renertia::render($this->config['component_name'], $data) ?>
    </div>
<?php
    return ob_get_clean();
  }
}
