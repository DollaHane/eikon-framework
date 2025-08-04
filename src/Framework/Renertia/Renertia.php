<?php

namespace App\Framework\Renertia;

class Renertia
{
  /**
   * Renders a React component with the given props.
   *
   * @param string $componentName The name of the React component (must match exported key in JS).
   * @param array $data The props to pass to the React component.
   * @param string|null $component_id Optional ID for the mount point. If omitted, a unique one is generated.
   */
  public static function render(string $componentName, array $data = []): void
  {

    $component_id = 'renertia-' . uniqid();
    $component_id_safe = esc_attr($component_id);

    $payload = [
      'component' => $componentName,
      'props' => ['data' => $data],
    ];

    $json = wp_json_encode($payload);
    $json_escaped = esc_attr($json); 

    echo "<div id='{$component_id_safe}' data-page='{$json_escaped}' data-renertia='true'></div>";
  }
}
