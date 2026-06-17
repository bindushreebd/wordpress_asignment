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
define( 'AUTH_KEY',          '0iizDex7 2<[|yO@p>P~%rp b&a,ZAoV)]BOGN[$o+sE2$u25punXxh05,f.h_d*' );
define( 'SECURE_AUTH_KEY',   'I KeyH]yJs)1mc.*wyMzq;DAl88+xR#kTtL$SuUgQ(UqQn7%Z29~@.E#8)RFQ34_' );
define( 'LOGGED_IN_KEY',     'M!@-z{;d5&~?:lO!)<4aoOw}hXx&%I[S*9ldY^v(>sA*rO=(7Ry]i/>aQySYHqAg' );
define( 'NONCE_KEY',         'qq%)?qlFlbC5D8SC_ XCgi)TZ&_ru [eQmw*h{F5}J0<} `x[G@<Z&/vHkN:CZ83' );
define( 'AUTH_SALT',         's#DdUSi(t?pWrPBIBT;Hd&7mc]/JX65N8+f1jO+$i6MMB8-M?0[Q!Uuvam8]UQ8V' );
define( 'SECURE_AUTH_SALT',  ' `H$Q;0qi&Wc}J}_Y=RL(/.%J|pB]B;b2X-:s$WCmML8.R]*$Zm0Uo], h5tR~1i' );
define( 'LOGGED_IN_SALT',    'k4Qce@Cj#A$,ShQffMJz:?YrYX&.Z!Ds!RHa0~>RT+}y{DgTKJ7Xf/J57f7/8X3]' );
define( 'NONCE_SALT',        'JC=Xs5A/u8J:mS*I5;^RIC`s9kC)7Xb_[T=XlqNUB6<H+$HBVjm+G6rbh?*` Cog' );
define( 'WP_CACHE_KEY_SALT', '_H0UV!KGE#S0,Pz3OGC[;8NCT9?U*bF_#Q W+|LUa*HhA`XBu_bP`W;,A-jRmuKq' );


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
