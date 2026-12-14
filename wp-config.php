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
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'BSl0D+Bmg)*4{@`|s%H<c;yFiop&gz,~Svwz3/OgI`UHXfrWIY62nZVyr)_5yV?c' );
define( 'SECURE_AUTH_KEY',   '{v]7!D4rYXl>9I{VQ%*NPr.4-qNY2zW>90NHmw|Y^4HXEKFHD;3qinZ:K8Eioqqj' );
define( 'LOGGED_IN_KEY',     'F|&(19xR74Q%<fu,WD}+>)R8wgx/;/%fFM@#MZ2^`@C^^]0l[X_2v2vqe#RL698^' );
define( 'NONCE_KEY',         'bgOuU&zh]m_au0(AD>6O27$6dw:hhqd1gV^k|#tWlIlr^4#OKp%}*AOq^Z!KHehv' );
define( 'AUTH_SALT',         ',|2NV~?oF,P1HzDpO Q!)sFSIfM}%Nb>=@zGSP@O;H5^z{u*A[ivqnbF<UPi%(&f' );
define( 'SECURE_AUTH_SALT',  '8[~1Au|+pg K8<RljPE+-X@]JUz,5X2zx5=+$2pFh}h+~*[_{[xGP%H,JZCg!m`(' );
define( 'LOGGED_IN_SALT',    '3Jq_q|,O-v?(>3fo7w>|a![T>9R9V2Cw_og|*J2&^=@F:%z]/naey:j83 _<mC+X' );
define( 'NONCE_SALT',        '>fiN0#0qMx/X=]*8+t}*|{dkr}$khF[-[:!d|0d_BB8%)M[P.LvhS;>v`!@HTh[|' );
define( 'WP_CACHE_KEY_SALT', '0^m_&J@)Wn~):O6IUKO9Nt`n->c&V`HJ[90na@ tp?~!W)z5R!o>6jU?OHEH;AmN' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
