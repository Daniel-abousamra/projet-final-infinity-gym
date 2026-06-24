<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Gym.php';
require_once __DIR__ . '/controllers/PageController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/core/App.php';

$app = new App();
$app->run();
