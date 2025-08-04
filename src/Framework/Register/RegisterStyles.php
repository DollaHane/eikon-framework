<?php

namespace App\Framework\Register;

use App\Framework\Utilities\Utilities;
use App\Framework\WP\WPScriptType;

class RegisterStyles
{

  public string $handle;
  public string $file_name;
  public string $project_file_name;
  public WPScriptType $type;

  /**
   * Register Styles Constructor
   * 
   * @param string $handle A unique identifier for the style.
   * @param string $file_name Name of the JavaScript file in the build folder (eg. index.js).
   * @param string $project_file_name Name of the plugin applications main php file in the project root directory (eg. 'my-plugin-main.php') 
   * @param WPScriptType $type Operation the script will be used for (eg. admin page, block type);
   */
  public function __construct($handle, $file_name, $project_file_name, $type)
  {
    $this->handle = $handle;
    $this->file_name = $file_name;
    $this->project_file_name = $project_file_name;
    $this->type = $type;
  }

  public function register()
  {

    add_action($this->type->value, function () {
      $paths = Utilities::getScriptPaths($this->file_name, $this->project_file_name, $this->type);
      $script_url = $paths['script_url'];
      $script_file_path = $paths['script_file_path'];
      
      wp_enqueue_style(
        $this->handle,
        $script_url,
        [],
        filemtime($script_file_path)
      );

    });
  }
}
