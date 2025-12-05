<?php

error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/../helpers/functions.php';

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$page = $_GET['page'] ?? 'chat';

switch ($page) {
    case 'chat':
        view('chat');
        break;
    case 'admin':
        view('admin');
        break;
    default:
        view('chat');
}
