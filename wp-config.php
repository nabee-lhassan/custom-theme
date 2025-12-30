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
define( 'DB_NAME', 'custom-theme' );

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
define( 'AUTH_KEY',         '):BAlT(~1d:wA!9uPMGO_#B`^;H~QQVlLjom^n``Q66dht{=jD^-&m|MrQ0|xM9p' );
define( 'SECURE_AUTH_KEY',  '` s[PCdc$SVjYrA(n1n<OKs>yZ)0Z^N&s,_C>UGGS~<GUAkQ@OO:|.^m$^~ELVc.' );
define( 'LOGGED_IN_KEY',    'G|zLB|=/.yfgQum~$ra`&sOpDZ[dv&,Lq.{.k;cWM%+) <xSJ[aRer9|cH{(vxSn' );
define( 'NONCE_KEY',        '^Ipl>c9Jr{Nevh:6B_xB-u!f>GqT7fEpZRIpI8=`8Z%5Lw&~S*:EN6;S/$jd+s7f' );
define( 'AUTH_SALT',        'T3ZFk!megpcX&!cL{1X`D6&oZd4;%w-ROr@.0Rz{22DXTn|PBo$?Ats#s*l/FoyZ' );
define( 'SECURE_AUTH_SALT', '&c;[pQ_8OsdT#v}71NQDa0Y2z_Lbc<Nv/`rzeCc{ vwanxVcv@]<Yvfa`6~;5>PQ' );
define( 'LOGGED_IN_SALT',   '4L-.[ jGNiKMTeZJ*GI)da=9MOgN=DKw/yB^r@QTMUrzrgz[TahF<(X5kPH]Gn R' );
define( 'NONCE_SALT',       '9_ogd*mrtV5H_<=P`:hy<6%OGK^F!R|&0@=$n@Q([d;WLSPVH~Xo&rHR<PTru0+/' );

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
