<?php
require_once __DIR__ . '/bootstrap.php';
$ctrl = new AuthController();
$action = $_GET['action'] ?? '';
if ($action === 'register') $ctrl->handleRegister();
else $ctrl->showRegister();
