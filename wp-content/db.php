<?php
/**
 * Main integration file corrected for Render.
 */

// Definimos que vamos a usar SQLite
define( 'DB_ENGINE', 'sqlite' );

// Ruta a la carpeta del plugin
$sqlite_dir = __DIR__ . '/plugins/sqlite-database-integration';

// Requerir los archivos necesarios con la ruta correcta
require_once $sqlite_dir . '/constants.php';

if ( ! extension_loaded( 'pdo' ) || ! extension_loaded( 'pdo_sqlite' ) ) {
    // Si faltan extensiones, dejamos que WordPress lo maneje o falle con gracia
}

require_once $sqlite_dir . '/wp-includes/sqlite/class-wp-sqlite-lexer.php';
require_once $sqlite_dir . '/wp-includes/sqlite/class-wp-sqlite-query-rewriter.php';
require_once $sqlite_dir . '/wp-includes/sqlite/class-wp-sqlite-translator.php';
require_once $sqlite_dir . '/wp-includes/sqlite/class-wp-sqlite-token.php';
require_once $sqlite_dir . '/wp-includes/sqlite/class-wp-sqlite-pdo-user-defined-functions.php';
require_once $sqlite_dir . '/wp-includes/sqlite/class-wp-sqlite-db.php';
require_once $sqlite_dir . '/wp-includes/sqlite/install-functions.php';

// Inicializar la base de datos SQLite
$GLOBALS['wpdb'] = new WP_SQLite_DB();
