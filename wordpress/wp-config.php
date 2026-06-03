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
define( 'DB_NAME', 'my_website' );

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
define( 'AUTH_KEY',         'G^)oQ(@;IZ<LzlFS[lF]}Uya#ilGK}fi)idrR#4-d:Y,?U]Qbs/GFGAqr8^WI33,' );
define( 'SECURE_AUTH_KEY',  'r%<tV;Yp2+cXt&GPP4CI^JxR?+/fDwyF`RbH<B+(-P~Yz|1rmKwQ@7rn=*DZLdgR' );
define( 'LOGGED_IN_KEY',    'UDywL56nCtdtxCIc<wJ6Gn@TA1.BZ2X`XX2<?&{*lKZ]Gt<kmsQ^bm}d;&jvFFPp' );
define( 'NONCE_KEY',        '4zd7e]ftk:0Ax0uZ!SRMUE[W(q;-q}F:9g=C@cP#C=9J:~Q!`O`R:-1p.$xK4z2k' );
define( 'AUTH_SALT',        'Wle+#&K[mTxH?vfX.60rhabNC!m<X DBE gZNpKcC t@5U*.s<sg^/]KJc/`J_5l' );
define( 'SECURE_AUTH_SALT', ',N~YUQ{*fa:CGd=BHtg(M&+Zr<@);1JO6)~UN;3M-kr:+]~XKy*OUJr!=KGVn|kB' );
define( 'LOGGED_IN_SALT',   '!L%0dcHD$+k8 DZ$Df3UJturcp4T$[-Lp8R}*P.7n|XD7rrWHjL{fU50k!Ziz3yI' );
define( 'NONCE_SALT',       '%vR].|69V)67J?i<mAyFWG1aT$SX(*l=Oy;o0yQY`6m))xW4Tfx^+kI,+Y0JeKi:' );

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
