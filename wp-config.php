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
define( 'DB_NAME', 'calouro' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         '*u?@J}%Pie_{j/^Z#Td5Ya~jIU$XdTlm~4#.W#Ly5U(IaZ*wJ0/?Db;>cxE0Ifoa' );
define( 'SECURE_AUTH_KEY',  'ub3Uj-Gm`!74}jXYJYP2|-/av4%1Di;ohU{y<+E>]OBiPdkRTr/s@&[}j2hD4t13' );
define( 'LOGGED_IN_KEY',    'H8?3>?4e.t^2mpOyDy|3>ht7zvt#ETvEU`vzRbLfzkKQcd1QJOHoJLJDD2#.2nr?' );
define( 'NONCE_KEY',        ';]WIp,^$@8#!qt(t~I3e380-9{[z$k(CWfSI{EzJYOn[FJ1Z>E_rop5Y@8*Df+ku' );
define( 'AUTH_SALT',        'Lc{T1xd:I66Z7%=?e7=Sz4PVeem-VzZ}o1^hy~lVGiL~}i=46m+qNHqRUe3v11{e' );
define( 'SECURE_AUTH_SALT', 'D2*t4KUqV]=7+[X;9r_$<:9!t&-N#9NBh_U}6jxluY#Xg$`gxHsQ]]1Yide>xaTB' );
define( 'LOGGED_IN_SALT',   'jqlWt91/e|h.E5&f)cD-.o|l4sOY[b5]D0>>+3q6r5+$UTC}!f2mO/hwDA={dGk^' );
define( 'NONCE_SALT',       'wKiZ,$|$3q/sYt+q/]+gvzpi?vd5ojx[@/R9/=&xsh/V,#1qGj|)u~`^e)d0,^3?' );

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
$table_prefix = 'wp_';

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
