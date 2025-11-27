<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'u944066710_1Gsrt' );

/** Database username */
define( 'DB_USER', 'u944066710_oNjDN' );

/** Database password */
define( 'DB_PASSWORD', 'rl57ZvYR4k' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '=o~IPx1UM=tj@5TRlc-TC0V Nq=J8SVB0AGYo21-v2s+9/jnIqxuWPc<Vaer(1@<' );
define( 'SECURE_AUTH_KEY',   '^ai=H^(;APy(^[6p4!O-G(swP+1t<y6#csJ,T2,ZN`<]T44.Ed(yF$h/WJ8RwqtF' );
define( 'LOGGED_IN_KEY',     '4nk1Q]c_+:a`6JJR}q!dmS>$}Etz8Um)}`5o/6mCD&=tg_]@Pqhn$Et}=/IuEG&e' );
define( 'NONCE_KEY',         '?:Wq81G5Y=D7^~ynr&=J}722T[B.)Lw@g-.e5r):w&tG[GEf_&BeuicyHccc>]7&' );
define( 'AUTH_SALT',         'GP:4TcM S|4,o~$wM}u3W3-MLeq96Oh #RuRip,QZCjw^/Ra2%:{tsIyoI9Au!#?' );
define( 'SECURE_AUTH_SALT',  '+k*0J1SqT;-};x/PC6I/K5R2 ^{Xh)/-_G@7h$7HK*6X&t*&G6&OQcd_b$XW[?f)' );
define( 'LOGGED_IN_SALT',    '>4;USll8-C,qnZk:>={n,Uc.JbyBCCLf$6I( `uNIT%64`1.F/I-HUCrIRDb|/,>' );
define( 'NONCE_SALT',        '=K^msPppEI%#zSz@@CrpOMCTF?+-F1A#-uiO%3r`9g.k[pAyGIQ|/@51w)5(y86j' );
define( 'WP_CACHE_KEY_SALT', 'VTa%JVyo4 %3Fc[psm1o$:Xk(+6atH{NbNbDvAK d[eu&L>eoFzyv2<z0>pcbS=w' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '008f3a4bee2ceab4f3a814064bd76310' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
