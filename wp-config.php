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
define( 'DB_NAME', 'our_shop' );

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
define( 'AUTH_KEY',         '}L$HXUp_mU@;e/6sV$}L>f)z_Pk:]I0(ZH&NZ|?yjA;p1OnTWw<lJEG5y$FrvQp.' );
define( 'SECURE_AUTH_KEY',  '<~!V$C}T~@w7R<yN`>`M[`sI^2/QNx[W 2+Uw9!mDW%Mu!|;|2xPS{A1yb7up`CL' );
define( 'LOGGED_IN_KEY',    '--]6dMcV#`FGl9*q!yz%+?G*-YZ-e+UQGg:.wK_Rg.GBXf7{PIde)g%G4#mGCVE+' );
define( 'NONCE_KEY',        'd5TkAo^@kS*X+_dC({oME`1qn*znL{HWTMQA.WGkR=IpPVLo26@%%dn~4(jZ/0*E' );
define( 'AUTH_SALT',        ' o]k/PBuep;hR|D?e2,P-hD<}C%`A55h-cNO&4+w50O.k eM{cm,m?JzlUHtV7H#' );
define( 'SECURE_AUTH_SALT', 'Ty8bZ9a TFUo#CI*c6kCOC(;zEQ3ccGb%;.a^`#>(t/AT4Acl>=Skjxe/<]zXN`~' );
define( 'LOGGED_IN_SALT',   'HdV(^Zk:[|VC=pNd$#P#fCB%X>gJT,)-RbN }zb1hPnf4hN,t{[mo^$l=cKk23ZU' );
define( 'NONCE_SALT',       'W#m#|-Ok7Zal(dN^86># GtT79w>|m;`4:pd&6-U+IqGo $<}x6;5jixT-+/Thh$' );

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
