<?php
require_once __DIR__ . '/model/AdminNewsModel.php';
require_once __DIR__ . '/controller/AdminNewsController.php';

$model = new AdminNewsModel($conn);
$controller = new AdminNewsController($model);

$action = $_GET['action'] ?? 'add';

switch ($action) {
    case 'add':
    default:
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $controller->addSubmit();
        } else {
            $data = $controller->addForm();
        }
        extract($data);
        include __DIR__ . '/view/add.php';
        break;
}
?>


