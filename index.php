<?php
session_start();

spl_autoload_register(function ($class) {
    $path = __DIR__ . '/classes/' . $class . '.php';

        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
);

header('Location: pages/home.php');
exit;
