<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

if (isset($_SERVER["PATH_INFO"]) && $_SERVER["PATH_INFO"] !== "") {
    $path = $_SERVER["PATH_INFO"];
} else {
    $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    $rel = ($base !== "" && strpos($uri, $base) === 0) ? substr($uri, strlen($base)) : $uri;
    $rel = preg_replace('#^/index\.php#', '', $rel);
    $path = ($rel === "" || $rel === "/") ? "/artikel/index" : $rel;
}

$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"
];

$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>
