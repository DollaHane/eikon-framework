<?php

namespace App\Framework\WP;

enum WPScriptDep: string {
  case WP_Blocks = 'wp-blocks';
  case WP_Element = 'wp-element';
  case WP_Editor = 'wp-editor';
}