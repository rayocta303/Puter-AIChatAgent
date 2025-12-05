<?php

function baseUrl(): string {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $protocol . '://' . $host;
}

function asset(string $path): string {
    return baseUrl() . '/assets/' . ltrim($path, '/');
}

function view(string $name, array $data = []): void {
    extract($data);
    $viewPath = __DIR__ . '/../views/' . $name . '.php';
    if (file_exists($viewPath)) {
        include $viewPath;
    } else {
        echo "View not found: $name";
    }
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function formatDate(string $date): string {
    return date('d M Y, H:i', strtotime($date));
}

function truncate(string $text, int $length = 100): string {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}
