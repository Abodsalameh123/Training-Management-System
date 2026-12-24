<?php
namespace Src\Controller;
use Src\TableGateways\CourseGateway;

class CourseController
{
    private $db;
    private $requestMethod;
    private $userId;
    private $CourseGateway;
    public function __construct($db, $requestMethod, $userId)
    {
        $this->db = $db;
        $this->CourseGateway = new CourseGateway($this->db);
        $this->requestMethod = $requestMethod;
        $this->userId = $userId;
    }
    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                if ($this->userId) {
                    $response = $this->getCourse($this->userId);
                } else {
                    $response = $this->getAllCourse();
                }
                break;
            case 'POST':
                $response = $this->createCourseFromRequest();
                break;
            case 'PUT':
                $response = $this->updateCourseFromRequest($this->userId);
                break;
            case 'DELETE':
                $response = $this->deleteCourse($this->userId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }
        header('Content-Type: application/json; charset=UTF-8');
        header($response['status_code_header']);
        echo $response['body'];
    }
    private function getAllCourse()
    {
        $result = $this->CourseGateway->findAll();
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function getCourse($id)
    {
        $result = $this->CourseGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function createCourseFromRequest()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateCourse($input)) {
            return $this->unprocessableEntityResponse();
        }
        $this->CourseGateway->insert($input);
        $response['status_code_header'] = 'HTTP/1.1 201 Created';
        $response['body'] = json_encode([
            'message' => 'Course registration created successfully'
        ]);
        return $response;
    }
    private function updateCourseFromRequest($id)
    {
        $result = $this->CourseGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!$this->validateCourse($input)) {
            return $this->unprocessableEntityResponse();
        }

        $input['action_by'] = $input['action_by'] ?? $result['action_by'];
        $this->CourseGateway->update($id, $input);

        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Course registration updated successfully'
        ]);

        return $response;
    }
    private function deleteCourse($id)
    {
        $result = $this->CourseGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $this->CourseGateway->delete($id);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Course registration deleted successfully'
        ]);
        return $response;
    }
    private function validateCourse($input)
    {
        if (!is_array($input)) {
            return false;
        }

        if (
            !isset($input['user_id']) ||
            filter_var($input['user_id'], FILTER_VALIDATE_INT) === false ||
            (int) $input['user_id'] <= 0
        ) {
            return false;
        }

        if (
            !isset($input['course_name']) ||
            !is_string($input['course_name']) ||
            trim($input['course_name']) === ''
        ) {
            return false;
        }

        if (
            !isset($input['course_id']) ||
            filter_var($input['course_id'], FILTER_VALIDATE_INT) === false ||
            (int) $input['course_id'] <= 0
        ) {
            return false;
        }

        if (
            !isset($input['payment_state']) ||
            !is_string($input['payment_state']) ||
            !in_array($input['payment_state'], ['Cash', 'Online'], true)
        ) {
            return false;
        }

        if (
            !isset($input['registration_status']) ||
            !is_string($input['registration_status']) ||
            trim($input['registration_status']) === ''
        ) {
            return false;
        }

        return !isset($input['action_by']) ||
            (is_string($input['action_by']) && trim($input['action_by']) !== '');
    }
    private function unprocessableEntityResponse()
    {
        $response['status_code_header'] = 'HTTP/1.1 422 Unprocessable Entity';
        $response['body'] = json_encode([
            'error' => 'Invalid input'
        ]);
        return $response;
    }
    private function notFoundResponse()
    {
        $response['status_code_header'] = 'HTTP/1.1 404 Not Found';
        $response['body'] = json_encode([
            'error' => 'Not Found'
        ]);
        return $response;
    }

}