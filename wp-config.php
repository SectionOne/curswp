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
define( 'AUTH_KEY',          '])5?^H1iFd0f43W7%yhz%(,NG1&/P)8QrO~sQ$=:R]?p{g,7szT G)qcurQ:$haQ' );
define( 'SECURE_AUTH_KEY',   'qN3J6FeA%#>JK05*^:[|3<%~Y@a;VL~*Nl<tL#,8:e1X`SJ<n0N(D2[-fIo/C@N)' );
define( 'LOGGED_IN_KEY',     '`,M;~(KAUyd~`02B+|.2u}Zs(lfLD%G#%5=ch 7z!%5sL;cRcLMtA)QF~V(TM.6L' );
define( 'NONCE_KEY',         'V`#B23W3dh%T#/(Bv-!J|Qc#Wi8Z*]^c]fy!q0Z;u&-3gU3-MO1vZ,lC]|bm!it)' );
define( 'AUTH_SALT',         '0df.fr7lK @[TD+|s=q/1Aq.J%Ul#UQ.iO^]58>$zR_G=@_Q2ls0)e|)sEkaN0,`' );
define( 'SECURE_AUTH_SALT',  '=?m=*:oQ9|A#KN>gR{(!@|Vq>xP8u8q->yew2b]) !pH8YpI26 F&={vvOR7c-Kj' );
define( 'LOGGED_IN_SALT',    'f3Y]o9$G?lcb@=8Hyam;c3q3L&b?PLm%h68b(pOCH+u<(RF_A~8s+B$6>.Ec=x x' );
define( 'NONCE_SALT',        'T*NJ?DVRJf<IW^>q3PQFbi@yCR3__OGm%_O-%IHixD5juz+CyP{_^))wJWXPj:i.' );
define( 'WP_CACHE_KEY_SALT', 'bEEWR*Zv,NoCzq8z0RLz{D?n%:.U%5D0s5fO?scC#aG5wO;pzWLE.DvcDoHSm=P)' );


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
