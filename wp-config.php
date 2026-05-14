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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wp_user' );

/** Database password */
define( 'DB_PASSWORD', 'your_password' );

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
define( 'AUTH_KEY',         '`l#h^*2Da8+;gGKWRlj^+)(#uF-.o~_Q~^Z2m%Pv5fzL:U)rxSYu{|n{[|C^>61e' );
define( 'SECURE_AUTH_KEY',  '+mQe7{SV`S]z7g?)Pzf:dYFl=0u4a]DH&XEmw?^O)8{CPPPYSDNxYcG_yoQ;mzC,' );
define( 'LOGGED_IN_KEY',    '&;Jd7tg!d&~1&7z/05xOY]f(3h(F>c$>N8{1uw8|!Jf2<Y^Ex 22vN#6c>[5YYPE' );
define( 'NONCE_KEY',        'uaxSqOI>SI|XgP7=)[^@6h,&q2.&r/`g{2 `vx>Vluz/Ix>ad6CP`[Ic4Z)!Q*j;' );
define( 'AUTH_SALT',        '9P)(`wGH9R{GjaQ:CJ~rRYX2a/Pu`Z7<F}0+CK~yE m:~_<qe7y9Ve^|)b?j^QDc' );
define( 'SECURE_AUTH_SALT', '-5epC>)7$Nes+eN@E#B.g,>%hqm@e)K5s<oxSJO!dNNJC)hmjt`7VpVjx$/.+wa}' );
define( 'LOGGED_IN_SALT',   'GG;]j!E,^V8eiONAfBtc]?Dp0+,U~cTK$C/m2y&bh,(`;D7uQ>b2jk85~Gk79boP' );
define( 'NONCE_SALT',       '0>ZT9xH25@p0O&<_M#(&*Kvj*YN@x9AUCh88bRqKx%wU7F(lu04Ns/G]%% 7S5dT' );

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
