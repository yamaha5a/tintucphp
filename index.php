<?php
require_once __DIR__ . '/model/connection.php';
require_once __DIR__ . '/model/NewsModel.php';
require_once __DIR__ . '/controller/NewsController.php';

$newsModel = new NewsModel($conn);
$controller = new NewsController($newsModel);

$action = $_GET['action'] ?? 'home';

function render(string $view, array $data = []) {
    extract($data);
    include __DIR__ . "/view/${view}.php";
}

switch ($action) {
    case 'list':
        $data = $controller->list();
        render('list', $data);
        break;
    case 'detail':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $data = $controller->detail($id);
        render('detail', $data);
        break;
    case 'home':
    default:
        $data = $controller->home();
        render('home', $data);
        break;
}
?>


