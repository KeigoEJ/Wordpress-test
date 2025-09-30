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
define( 'DB_NAME', 'belajar_wp' );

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
define( 'AUTH_KEY',         '%^8Bpos#6S&(u=o8rRruT1D!Dg}y2ti7X:j%7ChFXUhXwB0gCJS#n04ChvmH)OtX' );
define( 'SECURE_AUTH_KEY',  'Q%UlQxc)wB+S`Bt81}NDF`T hHGVvPA9ghz qc~Y:/.mhYc:sOT^{nTl0?UuLX@!' );
define( 'LOGGED_IN_KEY',    'iQlLx/FIL7q|{!;XE,1/-IqhFM> %0hz&FEt&_{6]doNR9!ly1u]uqm)5M {)ylE' );
define( 'NONCE_KEY',        ' ?dsGWIDW+%ADD3#}#T|`Fg|=C^}6%M?f0~yJYp<Nq_;kCK,wmC5#BAOq01%(/fK' );
define( 'AUTH_SALT',        'a+Px}AHw;6d*u6>kmcb/h9M@FB82C (TvL`oqiw}%njmmH+Md[8tgOEp:3K~JjdR' );
define( 'SECURE_AUTH_SALT', '%LCage3K4Sh>rSayO;-:a^>,|w8FCMHK3b&h{7GD_q4T*X-kvHYHBy?;kY[!@+FN' );
define( 'LOGGED_IN_SALT',   'nv;:L#SZt4Qz~1EVF.46Zj=3Y&r20K#N0INq6z;*sU*CV14.OvNdP]|GHnyTg5<b' );
define( 'NONCE_SALT',       'zaq_$Bgk,<_B7iFasahr1e0/xL##imDL2Fp3*)z;=}9]#S{c]w%Kw)x2JSj <#5%' );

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
