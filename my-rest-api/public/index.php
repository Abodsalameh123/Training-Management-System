<?php
use Src\Controller\CourseController;
use Src\Controller\CourseEventController;
use Src\Controller\TrainingCoursesController;
use Src\Controller\PersonController;
use Src\Controller\NewsController;
use Src\Controller\JobController;
use Src\Controller\EventController;
use Src\Controller\ReciptionJobController;
use Src\Controller\FeedbackController;
use Src\Controller\PolicyPrivacyController;
use Src\Controller\MessagesController;
require_once __DIR__ . '/../bootstrap.php';

// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS, GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
// Parse URL
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = explode('/', $url);
$requestMethod = $_SERVER["REQUEST_METHOD"];
$route = $_GET['route'] ?? ($url[1] ?? null);
if ($route == "person") {

    // Get User ID
    $userId = isset($url[2]) ? (int) $url[2] : null;

    // Get Request Method

    $controller = new PersonController(
        $dbConnector,
        $requestMethod,
        $userId
    );

    // Process Request
    $controller->processRequest();
} elseif ($route == "news") {

    // Method Override
    if (
        $requestMethod === 'POST' &&
        isset($_POST['_method'])
    ) {
        $requestMethod = strtoupper($_POST['_method']);
    }

    // Get News ID
    $userId = isset($url[2]) ? (int) $url[2] : null;

    $controller = new NewsController(
        $dbConnector,
        $requestMethod,
        $userId
    );

    // Process Request
    $controller->processRequest();
} elseif ($route == "TrainingCourses") {

    // Method Override
    if (
        $requestMethod === 'POST' &&
        isset($_POST['_method'])
    ) {
        $requestMethod = strtoupper($_POST['_method']);
    }

    // Get News ID
    $userId = isset($url[2]) ? (int) $url[2] : null;

    $controller = new TrainingCoursesController(
        $dbConnector,
        $requestMethod,
        $userId
    );





    // Process Request
    $controller->processRequest();
} elseif ($route == "Event") {

    // Method Override
    if (
        $requestMethod === 'POST' &&
        isset($_POST['_method'])
    ) {
        $requestMethod = strtoupper($_POST['_method']);
    }

    // Get News ID
    $userId = isset($_GET['id']) ? (int) $_GET['id'] : (isset($url[2]) ? (int) $url[2] : null);

    $controller = new EventController(
        $dbConnector,
        $requestMethod,
        $userId
    );





    // Process Request
    $controller->processRequest();
} elseif ($route == "Course") {

    // Method Override

    $requestMethod = $_SERVER['REQUEST_METHOD'];


    // Get News ID
    $userId = isset($url[2]) ? (int) $url[2] : null;

    $controller = new CourseController(
        $dbConnector,
        $requestMethod,
        $userId
    );





    // Process Request
    $controller->processRequest();
} elseif ($route == "CourseEvent") {

    $courseEventId = isset($url[2]) ? (int) $url[2] : null;

    $controller = new CourseEventController(
        $dbConnector,
        $requestMethod,
        $courseEventId
    );

    $controller->processRequest();
} elseif ($route == "Job") {

    if (
        $requestMethod === 'POST' &&
        isset($_POST['_method'])
    ) {
        $requestMethod = strtoupper($_POST['_method']);
    }

    $jobId = isset($url[2]) ? (int) $url[2] : null;

    $controller = new JobController(
        $dbConnector,
        $requestMethod,
        $jobId
    );

    $controller->processRequest();
} elseif ($route == "ReciptionJob") {

    $controller = new ReciptionJobController(
        $dbConnector,
        $requestMethod
    );

    $controller->processRequest();
} elseif ($route == "Feedback") {

    $feedbackId = isset($url[2]) ? (int) $url[2] : null;

    $controller = new FeedbackController(
        $dbConnector,
        $requestMethod,
        $feedbackId
    );

    $controller->processRequest();
} elseif ($route == "PolicyPrivacy") {

    $policyPrivacyId = isset($url[2]) ? (int) $url[2] : null;

    $controller = new PolicyPrivacyController(
        $dbConnector,
        $requestMethod,
        $policyPrivacyId
    );

    $controller->processRequest();
} elseif ($route == "Messages") {

    $messageId = isset($url[2]) ? (int) $url[2] : null;

    $controller = new MessagesController(
        $dbConnector,
        $requestMethod,
        $messageId
    );

    $controller->processRequest();
}

// course
else {
    http_response_code(404);

    echo json_encode([
        'message' => 'Route not found'
    ]);

    exit();
}
