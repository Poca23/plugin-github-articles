<?php
/**
 * Plugin Name: GitHub vers articles
 * Description: Publie des articles Markdown d'un depot GitHub via webhook.
 * Version: 1.1.0
 * Requires PHP: 8.1
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}
require_once __DIR__ . '/src/wordpress.php';