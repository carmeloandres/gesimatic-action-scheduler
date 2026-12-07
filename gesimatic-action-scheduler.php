<?php
/**
 * Plugin Name: Gesimatic Action Scheduler
 * Plugin URI: https://gesimatic.com/wordpress/plugin/gesimatic-action-scheduler
 * Update URI: https://gesimatic.com/wordpress/plugin/gesimatic-action-scheduler
 * Description: Provides Action Scheduler for Gesimatic plugins that run background jobs.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Requires Plugins: gesimatic
 * Author: Carmelo Andrés
 * Author URI: https://carmeloandres.com
 * Text Domain: gesimatic-action-scheduler
 * Domain Path: /languages
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

use Gesimatic\ActionScheduler\Core\Core;

defined('ABSPATH') || exit;

define('GESIMATIC_ACTION_SCHEDULER_PATH', plugin_dir_path(__FILE__));

add_action('plugins_loaded', static function (): void {
    $autoload_file = GESIMATIC_ACTION_SCHEDULER_PATH . 'vendor/autoload.php';

    if (!is_readable($autoload_file)) {
        return;
    }

    require_once $autoload_file;

    Core::instance();
}, -10);
