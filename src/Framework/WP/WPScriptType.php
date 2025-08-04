<?php

namespace App\Framework\WP;

enum WPScriptType: string {
  case Admin = 'admin_enqueue_scripts';
  case Frontend = 'wp_enqueue_scripts';
  case Block = 'enqueue_block_assets';
}