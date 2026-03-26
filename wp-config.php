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
define( 'DB_NAME', 'portfolio_db' );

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
define( 'AUTH_KEY',         '.7H%d?1-5`v#UDW;9[;(L(n/5q(_`C`*RtnEk6, CNYwt&3K$ag^`SmSiWoa2D9#' );
define( 'SECURE_AUTH_KEY',  'Gk^9/6qa[S|>U!33JlrwTT|2A}=AVDj7wRs/e#>Skey|;)gCdA?|!1=0:G>bHWGB' );
define( 'LOGGED_IN_KEY',    '#9]z]@6^k:P!5flkOcmM8pn7S;wOr%Wj{ks8E5x$d`<JNgqPdJ/%#bk@T#/3`:69' );
define( 'NONCE_KEY',        'c4Vb#>,9rD|=T}yq4+tw*tW;leAE)H LwmnAVGP{,LR|5/=#wF`D#q0)``c0a=`]' );
define( 'AUTH_SALT',        'TmL]<:iEY|Y7og7L,lGj!XcM%dOrZhI;U<)+{.XnH)1ytcAKgN4%J4qJx_:co/26' );
define( 'SECURE_AUTH_SALT', '|nUihekLE!F-nsbo&RS`9,m;Uh! Y1[f?HD.~PsI(}{U1*W (n58 Zx8bb3=FS:T' );
define( 'LOGGED_IN_SALT',   '(YOb:=NM)h?}kMX/ZA$z`z<#M<:ads-FqdgQDbxAsj0[/$XWCzE4<xOh$cR$Nci[' );
define( 'NONCE_SALT',       '5tA-`ac3O!jbZ0.[C*E!< *>0ZI_S|jMBE2qF>!EUe<0u@C3V<p$?+TDw2uTW~rs' );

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
