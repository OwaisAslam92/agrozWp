<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'agroz' );

/** MySQL database username */
define( 'DB_USER', 'root' );

/** MySQL database password */
define( 'DB_PASSWORD', '' );

/** MySQL hostname */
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
define( 'AUTH_KEY',         '!Yc=5ZQI/{*Q>&K~_FM<z_tfT67dv=P~St1$j?=q^|]*3[cPhkkMwAMVNypL+Our' );
define( 'SECURE_AUTH_KEY',  'ZFer=>@gb0gXdeN!rYBB[SOe/4*ObMZCX*>ai=$]ArgN&_iwj_V>-8kIt-Xoby O' );
define( 'LOGGED_IN_KEY',    'h%5NChpoFxAuT-0cvgOKd]2)x)Y-nn af]S{k61TAe[w=dVnq@A}WLuPIvor>5SK' );
define( 'NONCE_KEY',        '@q@hh.ZdYJIbkm~^.xPL*ejHC 9@NAQ&+CAW@%_3|tv_E9Fwi /^[IRCG^$h63qW' );
define( 'AUTH_SALT',        'F;^:jYdmj>V~`W*_<YS>]W![WiZY%zz;ei-@ZhM[<3(8P**KhED8t`b$az3t}F9w' );
define( 'SECURE_AUTH_SALT', ':!ja{ q aw$av>X0 A^nR]&#Mfv3:OPD?_y/Pr%&tFoaR?GzC[<GRVZBO4QO1Y7&' );
define( 'LOGGED_IN_SALT',   'eP>oY?4,!^,-Wl^Z?vBck]OwiC#<;p,zMb]X>0}EO8K3<[ibpzs<Ke(:jW@bpZ!0' );
define( 'NONCE_SALT',       '!d:=[3t+zS1k,;}/~Fsgq8AvNlN0Jm[LZG8aWWIU58l)o0qlg^|qNiJrN5sHVovk' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'td_';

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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', true );
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);
/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
