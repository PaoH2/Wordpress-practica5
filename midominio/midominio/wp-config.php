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
define( 'DB_NAME', 'bd_midominio' );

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
define( 'AUTH_KEY',         '@sFs]vX*d7Dw>WomI|W?vWd{lRQU<:)lw@i]:PG.OAq12vlVA7IBJA#OUCY4]?2A' );
define( 'SECURE_AUTH_KEY',  'JRw}}We-8HhkvB*t(wXxa44OSZ-6V3F7M8?,QAjfjTcM%<HIBc.aY]>Vq_tNALCb' );
define( 'LOGGED_IN_KEY',    'y&q1&C0x`_U*(IQxxYUC-#I7n_.lq`7H9e CJ&xyb9SVgqB_OP(3wj.A[gL*r|:$' );
define( 'NONCE_KEY',        'HCg+9u&d!k}dYmHsC<gPrb6tK,GZmaGJU?PJ1A4w hmO3R,[GA,[E/`r|%dAV~Ga' );
define( 'AUTH_SALT',        'x^XVBzX|#CG:#^65:59d$O=h.K[zX-XD|x.Z02;!(if+xeRbvsQDENf?|z4/%$@W' );
define( 'SECURE_AUTH_SALT', 'oPFA)1/R$B[>8>R6n2VQ5iqY6c5MUQ:]N2rmeK`>%nDc75c6[9oM(t=(yBZA A8 ' );
define( 'LOGGED_IN_SALT',   '?aTkMGYJO)piUT.1{%I(F-hNJ}KA7/V=OUhlQH5K_~y2lWSGKRE|v*8#/Yt~8bP|' );
define( 'NONCE_SALT',       'p:mv5]{(CwnSWMnO&P.O<q.kWVC<Xjt&8,prm``94TF/QI0p[Qh9GT-QW-a~]Q(v' );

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
