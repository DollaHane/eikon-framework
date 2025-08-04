<?php

namespace App\Framework\Utilities;

class Config
{

  /**
   * Get the page configuration from Application.config.json.
   * 
   * @param int $page_index Index of the config in the pages array within the JSON config file.
   * @param string $page_name Name of the page stipulated in the JSON config file. 
   */
  public static function getPageConfig($page_index, $page_name)
  {

    $config_file = file_get_contents(dirname(__DIR__, 2) . "/Application.config.json", true);
    $config = json_decode($config_file, true);
    $project_file = $config['project_file'];
    $component_id = $config['pages'][$page_index][$page_name]['component_id'];
    $component_name = $config['pages'][$page_index][$page_name]['component_name'];
    $menu_slug = $config['pages'][$page_index][$page_name]['menu_slug'];
    $register_script_handle = $config['pages'][$page_index][$page_name]['register_script_handle'];
    $build_output = $config['pages'][$page_index][$page_name]['build_output'];

    return [
      'project_file' => $project_file,
      'component_id' => $component_id,
      'component_name' => $component_name,
      'menu_slug' => $menu_slug,
      'register_script_handle' => $register_script_handle,
      'build_output' => $build_output
    ];
  }

  /**
   * Get the block configuration from Application.config.json.
   * 
   * @param int $block_index Index of the config in the blocks array within the JSON config file.
   * @param string $block_name Name of the block stipulated in the JSON config file. 
   */
  public static function getBlockConfig($block_index, $block_name)
  {

    $config_file = file_get_contents(dirname(__DIR__, 2) . "/Application.config.json", true);
    $config = json_decode($config_file, true);
    $project_file = $config['project_file'];
    $component_id = $config['blocks'][$block_index][$block_name]['component_id'];
    $component_name = $config['blocks'][$block_index][$block_name]['component_name'];
    $register_script_handle = $config['blocks'][$block_index][$block_name]['register_script_handle'];
    $register_style_handle = $config['blocks'][$block_index][$block_name]['register_style_handle'];
    $register_block_handle = $config['blocks'][$block_index][$block_name]['register_block_handle'];
    $build_output = $config['blocks'][$block_index][$block_name]['build_output'];
    $css_output = $config['blocks'][$block_index][$block_name]['css_output'];

    return [
      'project_file' => $project_file,
      'component_id' => $component_id,
      'component_name' => $component_name,
      'register_script_handle' => $register_script_handle,
      'register_style_handle' => $register_style_handle,
      'register_block_handle' => $register_block_handle,
      'build_output' => $build_output,
      'css_output' => $css_output
    ];
  }
}
