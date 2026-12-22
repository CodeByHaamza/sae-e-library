<?php
declare(strict_types=1);

/** Point de départ de chaque page : erreurs, classes, session et base ($pdo). */

error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_ENV') === 'development' ? '1' : '0');
ini_set('log_errors', '1');

spl_autoload_register(static function (string $class): void {
    foreach (['controllers', 'models'] as $folder) {
        $file = __DIR__ . "/$folder/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

require __DIR__ . '/config/database.php';
require __DIR__ . '/config/csrf.php';
require __DIR__ . '/config/helpers.php';

set_exception_handler(static function (Throwable $error) use ($pdo): void {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    $known = $error instanceof HttpError;
    if (!$known) {
        error_log((string) $error);
    }
    (new ErrorController($pdo))->show(
        $known ? $error->getCode() : 500,
        $known ? $error->getMessage() : 'Le site a rencontré un problème. Réessaie dans un instant.'
    );
});
