<?php

namespace App\Framework\Utilities;

use App\Framework\WP\WPScriptType;

class Utilities
{

  /**
   * Get the absolute path to the plugin root (returns dirname(__DIR__, 3)).
   */
  public static function getPluginRoot(): string
  {
    return dirname(__DIR__, 3);
  }

  /**
   * Get Javascript script paths for enqueing scripts.
   * 
   * @param string $file_name Name of the JavaScript file in the build folder (eg. index.js).
   * @param string $project_file_name Name of the plugin applications main php file in the project root directory (eg. 'my-plugin-main.php') 
   * @param WPScriptType $type Operation the script will be used for (eg. admin page, block type);
   */
  public static function getScriptPaths($file_name, $project_file_name, $type): array
  {
    
    if ($type === WPScriptType::Admin) {
      $relative_path = 'build-react/' . $file_name;
    }

    if ($type === WPScriptType::Block) {
      $relative_path = 'build/' . $file_name;
    }

    if ($type === WPScriptType::Frontend) {
      $relative_path = 'build-react/' . $file_name;
    }

    $plugin_root = self::getPluginRoot();
    $plugin_main_file = $plugin_root . '/' . $project_file_name;

    $script_url = plugins_url($relative_path, $plugin_main_file);
    $script_file_path = $plugin_root . '/' . $relative_path;

    return [
      'script_url' => $script_url,
      'script_file_path' => $script_file_path,
    ];
  }
}
