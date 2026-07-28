<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
// TODO: Change to use environment variable for security				
define('DB_NAME', getenv('DB_NAME'));

/** MySQL database username */
define('DB_USER', getenv('DB_USER'));

/** MySQL database password */
define('DB_PASSWORD', getenv('DB_PASSWORD'));

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'dwqwaftc4jvgne4ohwqksqtbehxclnblbpnxaiiydegotsn7x1h4817fvql7gxko');
define('SECURE_AUTH_KEY',  'dmybkakhuyzltgyz9etuc5t8wasrcfqo4d9y4tk7hv4mvuslkq4vtkngeihgtzkm');
define('LOGGED_IN_KEY',    '9try6hibsmnlikk0v2ghjtguuqczrse01ilifyafbfgzxtgx4dal0fpy6urg5gbf');
define('NONCE_KEY',        'jlnrotmze4enoz0dq73ys1rxq727ocbsl9hgrrp4xrxpn7tpkvmstawpwumvlxqp');
define('AUTH_SALT',        'dhcfryywutbliwcfsmtjlh6peocp5c81lh4mlno6e6q1jlmvfodiwplscobjm4ls');
define('SECURE_AUTH_SALT', 'wapzrymxdxoypkmyl80pnkkn9xdvcwu237sri8708mjijoz3lewsewcisflcikny');
define('LOGGED_IN_SALT',   'ft2h41d5pxyvollgqk39o17swe8mcirafud3iectmhvpjvwppprmghpalqdvuboq');
define('NONCE_SALT',       '9aeuhf4kodliveg9eygkmkx0zldlzzcfwpsrlsim8ezbqcris9cm48ocoh5ddhvc');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp7u_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
