<?php
// Allow the specific origin of your Vue app
header("Access-Control-Allow-Origin: http://localhost:5173");

// Allow the Content-Type header which is causing the current crash
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Allow common HTTP methods
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE, PUT");

// Handle the "Preflight" request (OPTIONS) and exit early
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$container = require_once 'backend/bootstrap.php';

require_once 'backend/controllers/GroupController.php';

$controller = new GroupController(
    $container->resolve(RuleAssignmentService::class)
);

$action = $_GET['action'] ?? '';
$jsonString = json_decode(file_get_contents('php://input'), true);
switch ($action) {
    case 'assign':
        $controller->assign($jsonString);
        break;

    case 'view':
        $controller->view(isset($_GET['group_id']) ? $_GET['group_id'] : '');
        break;

    case 'update':
        $controller->edit($jsonString);
        break;

    case 'delete':
        $controller->delete($jsonString['id']);
        break;

    case 'rules':
        $controller->getMainRules();
        break;

    default:
        echo "Invalid action";
}
