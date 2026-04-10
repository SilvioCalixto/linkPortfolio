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
define( 'DB_NAME', 'link' );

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
define( 'AUTH_KEY',         'hik3aj@ $3Di+;G_y|L4nv-f=n%yWlS$q?Z!aN*HU.2P-:6,f.]]DMp^hGOM  9w' );
define( 'SECURE_AUTH_KEY',  'w(Vv1E w{);zhA2T;}_~% li{5S$~&iVGf:;&JSOOj)2/,z-P.<69^!9(:QfM{(K' );
define( 'LOGGED_IN_KEY',    '`mnM[SaXW`1la]5G{YXflva=Rx2TJm7FO]H`L!X7kLA*$+bO@J-&|bkEM_}_>FP!' );
define( 'NONCE_KEY',        'GN+SMdOb~$$A@Mt$or)E`G!dgcuk.S!*_M%K;.88VCYdZgO66+{];,EO`^{P<;=7' );
define( 'AUTH_SALT',        'q.2:-Vx+otg1{+66sF7Rx2zz`*OWlI#b7hg_r2MU,!7+eDLUdSzpc,vG9n9RY%wF' );
define( 'SECURE_AUTH_SALT', 'qdLGG3ci0y2L-QF[I8Dv0%sTjGd&X]n$C<Hih5/$ EUz|zxWct8?hc?H<BesQ+1C' );
define( 'LOGGED_IN_SALT',   '9f,:5Y^@I`qw?pX ?!}[*40Y6(%3+|R.A ]SP$p.yHo/6?$;6R2@A&TBw!p@zS2W' );
define( 'NONCE_SALT',       '#rgas20[d/phPG%)sOvmZzm6]Ifa9<Q2VPiR7wtL0>u,kr^eMhmCx_slWHIw*(e`' );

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
