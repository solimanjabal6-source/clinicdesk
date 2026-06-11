<?php
require_once __DIR__ . '/../bootstrap.php';
$action = $_GET['action'] ?? '';
$ctrl   = new AppointmentController();
if ($action === 'book') $ctrl->book();
else $ctrl->showBooking();
