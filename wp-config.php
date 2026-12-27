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
define( 'AUTH_KEY',          '~GZmOa/*Q}4#}NBA|?`_h[6Qxvkge~p|`rD>)3}HO3b~MdQp8WzFTbFsTi|JHB=y' );
define( 'SECURE_AUTH_KEY',   'Up],(R>h+cJj=|?#ehSa11EGT+g!#pEX5F*arvp>!I<%t33z4A!Um%+i71AT;J}Q' );
define( 'LOGGED_IN_KEY',     '}h`RaNKc ,KAjR%CB3zjct[Ru3:J37y2S[#S.2GlqBkm(-$Y;Uy!rzPd-YK,AfQ:' );
define( 'NONCE_KEY',         'p3%Spt`G>5^DN(D <CnpoQQvxp4|#K!6Bg*Qzw/@bR1g<OGtMbKc2(9[%awKa:rA' );
define( 'AUTH_SALT',         '!-?rH1GVmEx1F&sEbN=7- !![ h+^-je`furo;Y=bv@?wI!{<M+xQE2OGY-doalx' );
define( 'SECURE_AUTH_SALT',  '-{9u|cuKppa]wBW&gJZ<5@])6>1qEGUXb8SM,h+_OE.XZ;jH `2~NI( ~BTdD,C`' );
define( 'LOGGED_IN_SALT',    'JF GpRNV%%$RNwT,*HH#}(Ez^5TwzD+ZOQXIO5=6!URV|l(_Hru%YQfcC~,%oM*p' );
define( 'NONCE_SALT',        '5gzv)tm|xF4OT%{mdl!%ov]7It(>(?vImx4E%!ENl{e>ye9Gkzr[kqJrD9raP,3Q' );
define( 'WP_CACHE_KEY_SALT', 'd_68^yqL[obLS-AXIEK $qE<0svAS+TfRI}t[RlW` $P=d+kuIE+r,`!=JeSb5YF' );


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
