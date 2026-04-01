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
define( 'DB_NAME', 'wordpress_db' );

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
define( 'AUTH_KEY',         'hwhU3Z1gO..,#mr( $NnZ>n>:M0V*R^*B<s%.t-xA+%**J:1_eBldBdfBoO-G-5w' );
define( 'SECURE_AUTH_KEY',  'g.>~Ks[ObjO:Lse6QBFdLS<j+Z#3._J-_H+K()T:XV3,%N(f 8,O[J_q?5sq/!Ma' );
define( 'LOGGED_IN_KEY',    'HyRtuR?493Ry2gOCq9gdbqP~Um4JO[^O+PPU}/A@U[3I{n;MheAWg1Z8264+*J4B' );
define( 'NONCE_KEY',        '-A6S##my]S_]`95vmP(%ri<$jaH+%nRceW{ZdgUB3BWJ!6QwN#EmS!7,j7khZ>;g' );
define( 'AUTH_SALT',        'd;9K=TU0Wb=]CoY@-qP9Iql1@|Ut3-RCAZ#i7PK@iqOLUH T$-g7&[n QrVZx0>c' );
define( 'SECURE_AUTH_SALT', 'qLT<E<||1]uDWs]g2f3~L]<X&M%-?QDTN1diTlFKgO57L<J7Bn7 ?4VD,4^54]* ' );
define( 'LOGGED_IN_SALT',   'Wk]Dvo|Ya{)e!1<oYVT<i,sINa;Mwz(:=s`X(OYV!u5AZa~p4SMa.2irnL=e):K ' );
define( 'NONCE_SALT',       '^XQ$hX|AkpK^3M 4.my.A(;WGm@/G{;<?)o2Gz9%DwIV<Povx>RsnqDqekA)e[@ ' );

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
