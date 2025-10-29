<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'dbs14899470' );

/** Database username */
define( 'DB_USER', 'dbu2554687' );

/** Database password */
define( 'DB_PASSWORD', 'YsWusNlAzsJce1dUGW6238AMXsedxvCYtop' );

/** Database hostname */
define( 'DB_HOST', 'database-5018886218.webspace-host.com' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'GPCE1KVuNDeEZ6ybFQkJOfdV981KJK6QY7ZWH9QSamCKkwCyQfG8kBW5zfCDIR4T');
define('SECURE_AUTH_KEY',  '0SIJYCVzZLia7hnzi9n0vJTQU72VgtzPQ9rXfzv6zX4uA7vbcQzYfiSNJvOe85t0');
define('LOGGED_IN_KEY',    '4lo3cbLzC6LGjWx96T3Rsv1KEgJUFt1K3cmsqQOMYrCoLXWHw9q1EIpWupyLOAg5');
define('NONCE_KEY',        'Ea7VRN5uMXI6LoUpLz9asGF5ECtJlzhyMpJJ6P5QdG5FfhVeL6W8XU2gN3U9KzML');
define('AUTH_SALT',        'FZbv1fDatktvGlELyfVV8z5DX0fyT8nbrlmbUSj6n5fHq4wpRk7fo3ZkBiBDKei8');
define('SECURE_AUTH_SALT', '4MoPRI7hPwhgJNHuhyIwU4fodC1lxTA6m8JkIxtqvKkI5wc72U7tVykSH1wzxB8P');
define('LOGGED_IN_SALT',   'taYP1ZzvMyjFAlpSu3t8XlurDKUsEkj4sdVXHRoe2sp5vR6rfSA9dcgyemoqbsDT');
define('NONCE_SALT',       'eivVGTgJpWClE1HZGAxk95NHLYSucPbARAEWknvOMcCFDJAuz75YfZgTkmiSf1En');

/**
 * Other customizations.
 */
define('WP_TEMP_DIR',dirname(__FILE__).'/wp-content/uploads');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'gtmu_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

define( "WP_AUTO_UPDATE_CORE", true );