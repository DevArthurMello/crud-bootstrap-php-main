<?php
// As constantes e caminhos originais permanecem disponíveis.
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}
define('ABSPATH', __DIR__ . '/');
//if (is_file(ABSPATH . 'config.infinityfree.php')) require ABSPATH . 'config.infinityfree.php';
if (!defined('DB_NAME')) define('DB_NAME', 'if0_43544030_vetcare');
if (!defined('DB_USER')) define('DB_USER', 'if0_43544030');
if (!defined('DB_PASSWORD')) define('DB_PASSWORD', 'Tk0SPYTy7Dt8JsM');
if (!defined('DB_HOST')) define('DB_HOST', 'sql213.infinityfree.com');
if (!defined('DB_PORT')) define('DB_PORT', 3306);
if (!defined('BASEURL')) {
    $file = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
    $root = str_replace('\\', '/', ABSPATH);
    $relative = strpos($file, $root) === 0 ? substr($file, strlen($root)) : '';
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $base = $relative && substr($script, -strlen($relative)) === $relative ? substr($script, 0, -strlen($relative)) : '/';
    define('BASEURL', rtrim($base, '/') . '/');
}
define('DBAPI', ABSPATH . 'inc/database.php');
const HEADER_TEMPLATE = ABSPATH . 'inc/header.php';
const FOOTER_TEMPLATE = ABSPATH . 'inc/footer.php';
require_once ABSPATH . 'inc/auth.php';
