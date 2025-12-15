<?php

define('ENVIRONMENT', 'production');
define('BASE_PATH', __DIR__);
define('BASE_URL', 'http://brindes.alianca.ind.br');

define('DB_TYPE', 'mysql');
define('DB_PATH', BASE_PATH . '/brindes.db');
define('DB_HOST', 'localhost');
define('DB_USER', 'aliancaind_brindes');
define('DB_PASS', 'lAigr#^p6Ub=');
define('DB_NAME', 'aliancaind_brindes');
define('DB_PORT', 3306);
define('LOG_FILE', BASE_PATH . '/data_log.csv');

if (ENVIRONMENT === 'production') {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 0);
    ini_set('session.use_strict_mode', 1);
}

define('BG_COLOR', '#000080');
define('FG_COLOR', '#FFD700');
define('LOGO_URL', BASE_URL . '/imgs/logo.png');

if (!defined('BG_IMAGE_URL')) {
    define('BG_IMAGE_URL', './imgs/fundo.png');
}

$RH_USERS = [
    'rhadmin' => 'rhadmin1927',
    'jose.neto' => 'alianca1927',
    'sara.guimaraes' => 'alianca1927',
    'patricia.simoes' => 'alianca1927',
    'liberato.silva' => 'alianca1927',
    'julia.santos' => 'alianca1927',
    'amanda.dinardo' => 'alianca1927',
    'sirlene.sales' => 'alianca1927',
    'douglas.passos' => 'alianca1927',
    'anderson.nascimento' => 'alianca1927',
    'gabriel.carneiro' => 'alianca1927',
    'yasmin.silva' => 'alianca1927',
    'anna.santos' => 'alianca1927',
    'mauro.silva' => 'alianca1927'
];

define('QR_SIZE', 300);
define('QR_TIMEOUT', 5);
define('ENABLE_LOGGING', true);

if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', BASE_PATH . '/php_errors.log');
}

date_default_timezone_set('America/Sao_Paulo');

?>