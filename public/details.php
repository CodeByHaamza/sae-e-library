<?php
require_once '../src/config/database.php';
require_once '../src/controllers/DetailsController.php';

$controller = new DetailsController();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$controller->show($pdo, $id);
