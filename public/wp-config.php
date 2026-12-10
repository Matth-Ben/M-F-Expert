<?php
declare(strict_types=1);

$root = dirname(__DIR__);

// 1) Charger .env (sans dépendance externe)
$envFile = $root . '/.env';
if (is_readable($envFile)) {
  foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
    [$name, $value] = array_map('trim', explode('=', $line, 2));
    $value = trim($value, "\"'");
    if (!getenv($name)) {
      putenv("$name=$value");
      $_ENV[$name] = $value;
    }
  }
}

function env(string $key, $default = null) {
  $value = getenv($key);
  return ($value === false || $value === '') ? $default : $value;
}

define('WP_ENVIRONMENT_TYPE', env('APP_ENV', 'production'));

// Production : WordPress et les plugins sont livrés par la CI (branche `production`).
// Pas de mise à jour ni d'installation depuis l'admin (conflit avec git) : composer update en local.
if (WP_ENVIRONMENT_TYPE === 'production') {
    define('DISALLOW_FILE_MODS', true);
}

define('DB_NAME', env('DB_NAME'));
define('DB_USER', env('DB_USER'));
define('DB_PASSWORD', env('DB_PASSWORD'));
define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');
$table_prefix = env('DB_PREFIX', 'wp_');

define('WP_HOME', env('WP_HOME'));
define('WP_SITEURL', env('WP_SITEURL', rtrim(env('WP_HOME'), '/') . '/wordpress'));

// Important : déplacer wp-content
define('WP_CONTENT_DIR', dirname(__FILE__) . '/app');
define('WP_CONTENT_URL', rtrim(env('WP_HOME'), '/') . '/app');

define('WP_DEBUG', filter_var(env('WP_DEBUG', false), FILTER_VALIDATE_BOOLEAN));
if (WP_DEBUG) {
  define('WP_DEBUG_LOG', true);
  define('WP_DEBUG_DISPLAY', true);
} else {
  // Never print PHP errors (server paths) to visitors; they still go to the server log.
  ini_set('display_errors', '0');
}

// Salts (à remplir)
define('AUTH_KEY', env('AUTH_KEY', 'change-me'));
define('SECURE_AUTH_KEY', env('SECURE_AUTH_KEY', 'change-me'));
define('LOGGED_IN_KEY', env('LOGGED_IN_KEY', 'change-me'));
define('NONCE_KEY', env('NONCE_KEY', 'change-me'));
define('AUTH_SALT', env('AUTH_SALT', 'change-me'));
define('SECURE_AUTH_SALT', env('SECURE_AUTH_SALT', 'change-me'));
define('LOGGED_IN_SALT', env('LOGGED_IN_SALT', 'change-me'));
define('NONCE_SALT', env('NONCE_SALT', 'change-me'));

// Langue du site
define('WPLANG', 'fr_FR');

// Behind Cloudflare (proxied DNS): restore the visitor's IP (logs, Wordfence, Matomo, Simple History),
// only when the request really comes from Cloudflare, so the header cannot be spoofed.
// Ranges: https://www.cloudflare.com/ips (checked 2026-12-10).
(static function (): void {
  $remote  = $_SERVER['REMOTE_ADDR'] ?? '';
  $visitor = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '';
  if ($remote === '' || $visitor === '' || !filter_var($visitor, FILTER_VALIDATE_IP)) return;
  $ranges = [
    '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18',
    '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17',
    '162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
    '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32',
    '2a06:98c0::/29', '2c0f:f248::/32',
  ];
  $ip = @inet_pton($remote);
  if ($ip === false) return;
  foreach ($ranges as $range) {
    [$subnet, $bits] = explode('/', $range);
    $net = inet_pton($subnet);
    if (strlen($net) !== strlen($ip)) continue;
    $bytes = intdiv((int) $bits, 8);
    $rest  = (int) $bits % 8;
    if (substr($ip, 0, $bytes) !== substr($net, 0, $bytes)) continue;
    if ($rest && ((ord($ip[$bytes]) ^ ord($net[$bytes])) & (0xFF << (8 - $rest)) & 0xFF)) continue;
    $_SERVER['REMOTE_ADDR'] = $visitor;
    return;
  }
})();

// Forcer la méthode directe pour les mises à jour (pas de FTP)
define('FS_METHOD', 'direct');

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/wordpress/');
}
require_once ABSPATH . 'wp-settings.php';
