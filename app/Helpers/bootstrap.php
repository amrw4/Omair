<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Core/Bootstrap.php';
require_once __DIR__ . '/functions.php';

use App\Repositories\SettingsRepository;

$settingsRepository = new SettingsRepository($pdo, $cache);
$settings = $settingsRepository->all();
