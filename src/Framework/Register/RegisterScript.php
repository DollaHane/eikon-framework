<?php

namespace App\Framework\Register;

use App\Framework\WP\WPScriptDep;
use App\Framework\Utilities\Utilities;
use App\Framework\WP\WPScriptType;

class RegisterScript
{

  private string $handle;
  private string $file_name;
  private string $project_file_name;
  /** @var WPScriptDep[] | null */
  private array|null $dependancies;
  private WPScriptType $type;

  /**
   * Register Script Constructor
   * 
   * @param string $handle A unique identifier for the script.
   * @param string $file_name Name of the JavaScript file in the build folder (eg. index.js).
   * @param string $project_file_name Name of the plugin applications main php file in the project root directory (eg. 'my-plugin-main.php') 
   * @param WPScriptDep[] $dependancies An array of script handles that the script depends on.
   * @param WPScriptType $type Operation the script will be used for (eg. admin page, block type);
   */
  public function __construct($handle, $file_name, $project_file_name, $dependancies, $type)
  {
    $this->handle = $handle;
    $this->file_name = $file_name;
    $this->project_file_name = $project_file_name;
    $this->dependancies = $dependancies;
    $this->type = $type;
  }


  /**
   * Register JavaScript file from /build folder in plugin root.
   */
  public function register(): void
  {
    add_action($this->type->value, function () {

      $paths = Utilities::getScriptPaths($this->file_name, $this->project_file_name, $this->type);

      $script_url = $paths['script_url'];
      $script_file_path = $paths['script_file_path'];

      wp_register_script(
        $this->handle,
        $script_url,
        $this->dependancies
          ? array_map(fn($dep) => $dep->value, $this->dependancies)
          : [],
        filemtime($script_file_path),
        true
      );
      wp_enqueue_script($this->handle);
    });
  }
}
