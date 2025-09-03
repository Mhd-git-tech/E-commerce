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
define( 'DB_NAME', 'E-commerce' );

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
define( 'AUTH_KEY',         'a+y_LFX{wA/cu%6WAcQN;9-P1.l!Jksn*zmoop0WLA%G(j,SR7_#vA~<(@XFyI:F' );
define( 'SECURE_AUTH_KEY',  '9/zJ[0c,rgVTLgq^bb6S@hu~VW/dC26?RAY]m.9NBKlN67Bz+#{DbIOYK)/)iH6}' );
define( 'LOGGED_IN_KEY',    'E>xo]+fDW6(:nU.~!}BqDSkvw `_]-(Zu9E>3(:+^:~ZW8|H!WTO [hXJBLN#8`o' );
define( 'NONCE_KEY',        'WCV)5PT(4#Y(pNNHg=~`/VLvsTO<fTKK5QS-Invz@{pyy+dUSscqQY2H?~@w{,?y' );
define( 'AUTH_SALT',        'AhKp-LQ3/s^=//fi=I1;2E>44XI&OmhP&WBr@`D#I>fTLkzd*@R)gY)(%7oPo,CT' );
define( 'SECURE_AUTH_SALT', 't= ^R&dN*Kg)RBnIqoUo1v2NIS5W$Cfv NXSr4faF5[iK%Dld ~_umTiFVR:+F+J' );
define( 'LOGGED_IN_SALT',   '#F<`a|VT [FX)BbRV{TST;&+8co7yOJ>-Y/A7N$N!cZe@T~T[Ahpf!b17@qrO$>7' );
define( 'NONCE_SALT',       'JzcVe%ev^8Vz;XVmzANyD=]9HuLMt*sV];I] C[qAw.c#[<7Ei|%AwyOw*1:&VDO' );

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
