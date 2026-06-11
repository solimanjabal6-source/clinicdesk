<?php
require_once __DIR__ . '/../bootstrap.php';
$ctrl = new AppointmentController();
$ctrl->listForPatient();
