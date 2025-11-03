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
define('DB_NAME', 'maximump_maxpow');

/** MySQL database username */
define('DB_USER', 'maximump_maxpow');

/** MySQL database password */
define('DB_PASSWORD', 'F3p()0eES5');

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
define('AUTH_KEY',         '7xywwnsexw89yqnryfdzii8xotrzvhbarifi8lkeopwo48vnd55emtxomqn1grrp');
define('SECURE_AUTH_KEY',  'tmagvvtqjko509erjafzvfwzaglwqisqq8pczzq1tkel5gb8afzla1zhbel4k09g');
define('LOGGED_IN_KEY',    '81nrobkjydec4kjz8gorenikkl0gxyd532op1olmpney5u3bp68kj69ky6dja14k');
define('NONCE_KEY',        '7ds0tvephfsej8vslzvxfwucgn2b5rii3rvlto0gqjseowlyxcxg7owsihkfhvby');
define('AUTH_SALT',        'rhh89otbno1aiiueqzqwxl0jh8yjhvl4stw1jcybcfxyouvfjj9qkawg2dyp6tyo');
define('SECURE_AUTH_SALT', 'j3m4af9pptravvgmkyxhcqgfxmfhwmmlcyknppq2yscm51xlenrnyppmo7rwuneb');
define('LOGGED_IN_SALT',   'erpnqggrjwb5pjmhprchsgz3xn7syu9rcvho4sxxlbtagrhd8m1xw0dgarrcumdp');
define('NONCE_SALT',       'qpvvqwliqpraylnd3uw72onsgwsl2axwxryiuvy22gq2lbmi2fo2ko8pjxzmxwr8');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'maxp_';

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
