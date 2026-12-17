<?php
/**
 * Vercel / ServerlessWP configuration for ccjsite.
 * Loaded from wp-config.php when the site runs on Vercel.
 */

if (isset($_ENV['DATABASE'])) {
  define( 'DB_NAME', $_ENV['DATABASE'] );
}
if (isset($_ENV['USERNAME'])) {
  define( 'DB_USER', $_ENV['USERNAME'] );
}
if (isset($_ENV['PASSWORD'])) {
  define( 'DB_PASSWORD', $_ENV['PASSWORD'] );
}
if (isset($_ENV['HOST'])) {
  define( 'DB_HOST', $_ENV['HOST'] );
}

define( 'DB_CHARSET', 'utf8' );

if (isset($_ENV['DB_COLLATE'])) {
  define( 'DB_COLLATE', $_ENV['DB_COLLATE'] );
} else {
  if (isset($_ENV['HOST']) && str_contains($_ENV['HOST'], 'tidbcloud.com')) {
    define( 'DB_COLLATE', 'utf8mb4_general_ci' );
  } else {
    define( 'DB_COLLATE', '' );
  }
}

define( 'AUTH_KEY',         '#ki@%zwE}34{$8BqLCCK$bc^A!t_8NmIes{KBUQjtLeX&eMQ@0g$M7Enj}QY^Bej' );
define( 'SECURE_AUTH_KEY',  'VM@Y!ON(4l-+HBbNk2KXL*p}t15@YmAWy3oc8BBN]z!ta%rCP(RVVdduOPj^CnBd' );
define( 'LOGGED_IN_KEY',    '4wgu6&^MX$Wd^!6*&d5wNrQq8UXEq}Wf+Q!pJ}6B}MY$xX_]CkSwjRT5@yTx(ZB#' );
define( 'NONCE_KEY',        'XvI$S(xA!832t-hF6^S})>A^Yg&#^zCHvc1z&zYz=TI]nRST}v9@e2NQ6X$]MhWY' );
define( 'AUTH_SALT',        '+s[neg>_CT_7xtSwREq5#I%Qnh+cEo)<*sJ{lAGoPSor7KxU%KD+^5VIIAN04$P3' );
define( 'SECURE_AUTH_SALT', '7sm[X=[<^7tj{2*CVL>Pt+D7)3le^Jue]ykL]T=paROFXz!6JrDlV=!C6*NYLnHV' );
define( 'LOGGED_IN_SALT',   'EONdyDd{Rib}=ZE<o2WQc9WMA@js(7ujU@sqOHy_o94sXO*lkilC8MOm^KM%]qP9' );
define( 'NONCE_SALT',       'DxG1uWFP%%tOUYbI78lhfG)&dJV<P6dswa<8jNG$QiNvblHPRUVjbn6v_vF$nJ%e' );

$table_prefix = isset($_ENV['TABLE_PREFIX']) ? $_ENV['TABLE_PREFIX'] : 'wp_';

define( 'WP_DEBUG', false );

if (!isset($_ENV['SKIP_MYSQL_SSL'])) {
  define( 'MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL );
}

$_SERVER['HTTPS'] = 'on';

// Inject the true host.
$headers = getallheaders();
if (isset($headers['injectHost'])) {
  $_SERVER['HTTP_HOST'] = $headers['injectHost'];
}

define( 'WP_SITEURL', 'https://' . $_SERVER['HTTP_HOST'] );
define( 'WP_HOME', 'https://' . $_SERVER['HTTP_HOST'] );

// Disable file modification because the changes won't be persisted.
define( 'DISALLOW_FILE_EDIT', true );
define( 'DISALLOW_FILE_MODS', true );

// SQLite (S3 or Vercel Blob) instead of MySQL/MariaDB. Node owns this
// decision and signals it with the header below.
if (!empty($_SERVER['HTTP_X_SERVERLESSWP_SQLITE_FILE'])) {
  define( 'DB_DIR', '/tmp' );
  // Per-invocation working file so concurrent requests don't share one.
  define( 'DB_FILE', basename($_SERVER['HTTP_X_SERVERLESSWP_SQLITE_FILE']) );
  define( 'DB_NAME', 'wp-sqlite' );

  // Force the rollback journal mode. The Node sqlite plugin uploads the
  // single .sqlite file to remote storage at the end of each request.
  define( 'SQLITE_JOURNAL_MODE', 'DELETE' );

  // Auto-cron can cause db race conditions on these urls, don't bother with it.
  if (strpos($_SERVER['REQUEST_URI'], 'wp-admin') !== false || strpos($_SERVER['REQUEST_URI'], 'wp-login') !== false) {
    define( 'DISABLE_WP_CRON', true );
  }

  // Increase time between cron runs (2 hours) to reduce DB writes.
  define( 'WP_CRON_LOCK_TIMEOUT', 7200 );

  // Limit revisions.
  define( 'WP_POST_REVISIONS', 3 );
}

if ( ! defined( 'ABSPATH' ) ) {
  define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
