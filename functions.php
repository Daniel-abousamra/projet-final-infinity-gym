<?php
function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function baseUrl() {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    return ($base === '' || $base === '.') ? '' : $base;
}

function url($slug = '') {
    return baseUrl() . '/' . ltrim($slug, '/');
}

function asset($path = '') {
    return baseUrl() . '/' . ltrim($path, '/');
}

function redirect($slug = '') {
    header('Location: ' . url($slug));
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}


function currentPage() {
    $slug = trim($_GET['slug'] ?? '', '/');
    if ($slug === '') {
        $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        if ($base && strpos($requestUri, $base) === 0) {
            $requestUri = substr($requestUri, strlen($base));
        }
        $slug = trim($requestUri, '/');
        if ($slug === 'index.php') { $slug = ''; }
    }
    return $slug === '' ? 'home' : $slug;
}

function navActive($slug) {
    return currentPage() === $slug ? ' class="active" aria-current="page"' : '';
}
