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
define( 'DB_NAME', 'academystore' );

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
define( 'AUTH_KEY',         'E#/&L@J1>[k>(/OpS?JsEcUv8?(HleUcaDw+zq:iV2l2!MBysDp0lcAPN {{[^l6' );
define( 'SECURE_AUTH_KEY',  'l}a~p%`GY/p:b?>k2g(X7:gTHZkfFjVgD=ky>_ec_Nt~>Db`|(UR]6=O?ig%>]-x' );
define( 'LOGGED_IN_KEY',    '#J=i:yTgcriv^M5QEX|<b,>Rp5g)1V=F*UB:<Kch&*~;=]3~lT[ +Rqt#.1wJtm%' );
define( 'NONCE_KEY',        '_.VP?a&HiqDJ{oxyqWxiL|5.N4TaTNoSR(>nJ}>r6r41C OnDET2LL27L$Fyy?F]' );
define( 'AUTH_SALT',        'vs(94L&DZOvW:<uA.b./`gQEi=uVX7$+hM/}+-Ve|z).r2tof{xN7Ey[3$$~*6{;' );
define( 'SECURE_AUTH_SALT', 'lmJF2W!i{lh$d)9&g0[<;JcWaY2_x*C$`Si*Anv/0MM_wAWz>U^UPm^6OqxbIe).' );
define( 'LOGGED_IN_SALT',   ']n?y<rl oz#ep=w@/I{tz`|Wt:l6/z^HtG8J-=QvY;X:P/NVQFSq[] gD?2+}*TS' );
define( 'NONCE_SALT',       'Q&1v-YL|jyfq|JI^q<:w?h:P*RyBMbF#z&U;)4>F0H Pa@_~t<#v3=D@M=ON$j|D' );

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
