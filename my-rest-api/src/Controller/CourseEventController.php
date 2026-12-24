<?php
namespace Src\Controller;

use Src\TableGateways\CourseEventGateway;

class CourseEventController
{
    private $requestMethod;
    private $courseEventId;
    private $courseEventGateway;

    public function __construct($db, $requestMethod, $courseEventId)
    {
        $this->courseEventGateway = new CourseEventGateway($db);
        $this->requestMethod = $requestMethod;
        $this->courseEventId = $courseEventId;
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->courseEventId
                    ? $this->getCourseEvent($this->courseEventId)
                    : $this->getAllCourseEvents();
                break;
            case 'POST':
                $response = $this->createCourseEvent();
                break;
            case 'PUT':
                $response = $this->updateCourseEvent($this->courseEventId);
                break;
            case 'DELETE':
                $response = $this->deleteCourseEvent($this->courseEventId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }

        http_response_code($response['status_code']);
        header('Content-Type: application/json; charset=UTF-8');
        echo $response['body'];
    }

    private function getAllCourseEvents()
    {
        return [
            'status_code' => 200,
            'body' => json_encode($this->courseEventGateway->findAll()),
        ];
    }

    private function getCourseEvent($id)
    {
        $result = $this->courseEventGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        return [
            'status_code' => 200,
            'body' => json_encode($result),
        ];
    }

    private function createCourseEvent()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateCourseEvent($input)) {
            return $this->unprocessableEntityResponse();
        }

        if ($this->courseEventGateway->insert($input) === false) {
            return $this->eventNameNotFoundResponse();
        }

        return [
            'status_code' => 201,
            'body' => json_encode(['message' => 'Course event created successfully']),
        ];
    }

    private function updateCourseEvent($id)
    {
        $result = $this->courseEventGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateCourseEvent($input)) {
            return $this->unprocessableEntityResponse();
        }

        if ($this->courseEventGateway->update($id, $input) === false) {
            return $this->eventNameNotFoundResponse();
        }

        return [
            'status_code' => 200,
            'body' => json_encode(['message' => 'Course event updated successfully']),
        ];
    }

    private function deleteCourseEvent($id)
    {
        $result = $this->courseEventGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        $this->courseEventGateway->delete($id);

        return [
            'status_code' => 200,
            'body' => json_encode(['message' => 'Course event deleted successfully']),
        ];
    }

    private function validateCourseEvent($input)
    {
        if (!is_array($input)) {
            return false;
        }

        if (
            !isset($input['event_name']) ||
            !is_string($input['event_name']) ||
            trim($input['event_name']) === ''
        ) {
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
            !isset($input['event_id']) ||
            filter_var($input['event_id'], FILTER_VALIDATE_INT) === false ||
            (int) $input['event_id'] <= 0
        ) {
            return false;
        }

        return true;
    }

    private function unprocessableEntityResponse()
    {
        return [
            'status_code' => 422,
            'body' => json_encode(['error' => 'Invalid input']),
        ];
    }

    private function notFoundResponse()
    {
        return [
            'status_code' => 404,
            'body' => json_encode(['error' => 'Course event not found']),
        ];
    }

    private function eventNameNotFoundResponse()
    {
        return [
            'status_code' => 404,
            'body' => json_encode(['error' => 'Event name not found or is ambiguous']),
        ];
    }
}