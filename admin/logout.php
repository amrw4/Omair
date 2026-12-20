<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Helpers/bootstrap.php';

use App\Core\Auth;
use App\Core\Csrf;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verify($_POST['_csrf'] ?? null)) {
    http_response_code(403); exit('طلب غير صالح');
}
Auth::logout();
header('Location: login.php', true, 303);
exit;
