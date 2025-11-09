<?php
define('WP_CACHE', true); // WP-Optimize Cache
/**
 * The base configuration for WordPress by TasteWP.com
 * Generated for site: innocentwindow.s6-tastewp.com
 * Version: 2.1
 */
define('DB_NAME',     'wp_innocentwindow');
define('DB_USER',     'wp_innocentwindow');
define('DB_PASSWORD', 'xU3ZoUO1Ujx0KDBcmUS4l48kn-PP4Jed9ydBHz0xUYE');
define('DB_HOST',     '127.0.0.1');
define('DB_CHARSET',  'utf8mb4');
define('DB_COLLATE',  '');
define('AUTH_KEY',         'yXF899lA30HtDt6tYDTGO8YXE6DXVkBJbPdPjK6i1xrjsBIdtnnrftMBSZHAYDeO');
define('SECURE_AUTH_KEY',  'CO2NNbIuRcR3JDv7o3SBYridgi2EvuNt7JPHfItUTzRse9JGJnkCur9CF15l3Gde');
define('LOGGED_IN_KEY',    'saM4eGStFxSJ0cu9MDnYWqdTKegJeQVjW5lYUntsXomNGyqrRUZaFAurjrMQXnWa');
define('NONCE_KEY',        '1e3cP9NJ3hFvN7ruA7q1gP78O8XAbkUaE53bwTFLmdfxyF6CeksK51lGua9naMWa');
define('AUTH_SALT',        'VqP1gJgNtE9XpC7UQUmMcIPwdYHqHqYPVVyaVF0Adg16YQYOanRerwmlSRPblPgl');
define('SECURE_AUTH_SALT', 'RDlNRjrxahhJpCm39niu7h0iQlSndHdgP24gfVCWmZhaVDQ9dzFiitLMD4jDA1ed');
define('LOGGED_IN_SALT',   'yFh7roFbMK2dX543LJtqiw3ZOxtQLQ2HToi80cwhE38ihFRHbUaf6egbQfESNVsi');
define('NONCE_SALT',       'VWJsUumYfSjrLzYOrKyjuqYp3qGgIrB7V4SxhUWgxXQ7MQc256YhZRdnszE18nBA');
$table_prefix = 'wp_';
define('WP_TEMP_DIR',         '/s6-innocentwindow/wordpress/tmp');
define('FS_METHOD', 'direct');
define('WP_MEMORY_LIMIT',     '128M');
define('WP_MAX_MEMORY_LIMIT', '128M');
define('WP_HOME', 'https://innocentwindow.s6-tastewp.com');
define('WP_SITEURL', 'https://innocentwindow.s6-tastewp.com');
define('WP_DEBUG', false);
define('WP_DEBUG_LOG', '/s6-innocentwindow/wordpress/debug.log');
define('CONCATENATE_SCRIPTS', true);
if (!defined('ABSPATH')) define('ABSPATH', __DIR__ . '/');
require_once ABSPATH . 'wp-settings.php';