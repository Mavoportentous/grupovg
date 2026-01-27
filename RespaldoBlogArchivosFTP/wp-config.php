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
define( 'DB_NAME', 'accesosg_azsu1' );

/** Database username */
define( 'DB_USER', 'accesosg_azsu1' );

/** Database password */
define( 'DB_PASSWORD', 'R.W64cPMYWmRiVCK1sE09' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define('AUTH_KEY',         'lLwJQ4kfbOgB7OUfQfgYCxunCygUEwx7NMV8kMVyTlE8VYg0dHG06LuyCGc13zk9');
define('SECURE_AUTH_KEY',  'JvmuUNouo3oLIQPJQ3C4Q8oQDkMftlU5qrgs5b8LQMFkXD56ag3uXYoEap0sDaXS');
define('LOGGED_IN_KEY',    'iYpNChGg2P5G1wMAxw6ugh42nzwiRjDcrZkdguV3qy7YBbjyD6DBeQtMEu6es3Z3');
define('NONCE_KEY',        'T3Ld9zKnT3ZuO5SAAZQFypMJoOM7kHYgNxJg8jU9Xjt9UcryRvL8fk1EW0RY5rB4');
define('AUTH_SALT',        'UeVt4M2vmgz0ZCjVBq4wylFGJRgbd07ImDsjLHOW6Y5zVDgtFt8eoyn2BuhNbDrv');
define('SECURE_AUTH_SALT', '5LCWoSEXmxuSj3vh4eoj8w6UAz5oQ5wqLvIH1RXGQtoz4mQoDJH3JShhArqy9huc');
define('LOGGED_IN_SALT',   '0JZJotbUYhOptpGcbWdsocinOXpwqnrmvGGnG1Z6eL4aaOmlud5I8osaf5cl040W');
define('NONCE_SALT',       'nYNZXC8CilVg731tBBQLnxEOdlshvIWMiX2gjzKFqxacK0i34SQNrewSiziqOIO0');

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
$table_prefix = 'ibib_';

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



define( 'DISALLOW_FILE_EDIT', true );
define( 'CONCATENATE_SCRIPTS', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
