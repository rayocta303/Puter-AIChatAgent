<?php

error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../controllers/APIController.php';

$controller = new APIController();
$controller->handleRequest();
