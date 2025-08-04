<?php

namespace App\Framework\Register;

use App\Framework\Register\RegisterScript;
use App\Framework\WP\WPScriptDep;
use App\Framework\WP\WPScriptType;

class RegisterBlockType
{

  private string $handle;
  private $callback_function;

  /**
   * Register Block Type Construct
   * 
   * @param string $handle A unique identifier for the script.
   * @param $callback_function The name of the function that renders the block front-end content.
   */
  public function __construct($handle, $callback_function)
  {
    $this->handle = $handle;
    $this->callback_function = $callback_function;
  }

  public function register()
  {

    add_action('init', function () {

      $block_script = new RegisterScript($this->handle, 'index.js', 'eikon-plugin.php', [WPScriptDep::WP_Blocks, WPScriptDep::WP_Editor, WPScriptDep::WP_Element], WPScriptType::Block);
      $block_script->register();

      register_block_type('eikon/' . $this->handle, [
        'editor_script' => $this->handle,
        'render_callback' => $this->callback_function
      ]);
    });
  }
}
