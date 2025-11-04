<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/FieldModel.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $fieldModel = new FieldModel();

    $fields = $fieldModel->getAll();
    echo json_encode($fields);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
