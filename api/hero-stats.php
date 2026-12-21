<?php
error_reporting(0);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/hero-stats.php';

$stats = getHeroStats($dbh);

echo json_encode([
    'success' => true,
    'doctors' => $stats['doctors'],
    'patients' => $stats['patients'],
    'appointments' => $stats['appointments'],
    'updatedAt' => date('c'),
]);

