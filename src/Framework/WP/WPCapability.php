<?php

namespace App\Framework\WP;

enum WPCapability: string {
  case ManageOptions = 'manage_options';
  case EditPosts = 'edit_posts';
  case PublishPosts = 'publish_posts';
}