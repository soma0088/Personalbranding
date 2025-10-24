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
define( 'DB_NAME', 'soraj_dk_db' );

/** Database username */
define( 'DB_USER', 'soraj_dk' );

/** Database password */
define( 'DB_PASSWORD', 'aDegGmkcEh2ftr9xRFp6' );

/** Database hostname */
define( 'DB_HOST', 'mysql113.unoeuro.com' );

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
define('AUTH_KEY',         'FzSy]Uye&n[7JxUW!d#+|/-i+lb]M6xNp&>|wHAo#i4AGqZPB(@iu9_f)xb&govL');
define('SECURE_AUTH_KEY',  'YPIFe(R6(:T+aG{W3QU,#vTMX]uu?k&W8YNWL[_hZ]%eyb8+SgM`VZ%`?W$.Y;Sz');
define('LOGGED_IN_KEY',    'qoFZs#}kpE)>#=&$5D^6%U&yAb/2mw_m.@clI^+Y**VSl~uxS^-$irB4!T2:VGW ');
define('NONCE_KEY',        '^Y%n-+/+`|eeZ_ShD9vgsjvG.q5c:5IWae_g/9G|;}c.IB@46A?cFQ9IGiGV[Gq=');
define('AUTH_SALT',        'bh9 +{o<udOgl%p+{dj|NwO@iLQb/>P8aeil4xF$b+k/,+|Vmuc:U&e+JrS^(+I^');
define('SECURE_AUTH_SALT', '8dRVt-MTLtBnQuAoI]{|3;nb EaAT4|&q!-HT%R,>qK,-*I{<BA]dq|/Gpu3rD|S');
define('LOGGED_IN_SALT',   '/u^f-:GOcqd8VS@F{6Hi|6xU|$Zh|TDv<gDwjIR)FFq{h`]u3z}j@KmBoP3hrGyn');
define('NONCE_SALT',       'Whsl|d.aAXU};z1_5Kk(SP[qt,TKa|kr9hx;`2m+.bo-wE}Aa;Gb[sQ_L|%4A$L;');

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'portfoliowp_';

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
