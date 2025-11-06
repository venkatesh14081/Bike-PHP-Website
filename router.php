<?php
session_start();

$basePath = '/Hye2/'; // Adjust this if your project path differs

// Route definitions
$routes = [
    '' => 'index.html',
    'index' => 'index1.html',
    'login' => 'login.php',
    'register' => 'register.php',
    'profile' => 'profile.php',
    'logout' => 'logout.php',
    'cart' => 'cart.php',
    'bike1' => 'bike1.jpg',
    'bike2' => 'bike2.jpg',
    'style' => 'style.css',
    'style1' => 'style1.css',
];

// Extract route from the request
$route = trim(str_replace($basePath, '', strtok($_SERVER['REQUEST_URI'], '?')), '/');

// Route matching
if (array_key_exists($route, $routes)) {
    require $routes[$route];
} else {
    http_response_code(404);
    echo "<h1>404 Not Found</h1><p>The page you are looking for does not exist.</p>";
}
?>
