<?php
namespace Src\Controller;
use Src\TableGateways\EventGateway;

class EventController
{
    private $db;
    private $requestMethod;
    private $userId;
    private $EventGateway;
    public function __construct($db, $requestMethod, $userId)
    {
        $this->db = $db;
        $this->EventGateway = new EventGateway($this->db);
        $this->requestMethod = $requestMethod;
        $this->userId = $userId;
    }
    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                if ($this->userId) {
                    $response = $this->getEvent($this->userId);
                } else {
                    $response = $this->getAllEvent();
                }
                break;
            case 'POST':
                $response = $this->createEventFromRequest();
                break;
            case 'PUT':
                $response = $this->updateEventFromRequest($this->userId);
                break;
            case 'DELETE':
                $response = $this->deleteEvent($this->userId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }
        header($response['status_code_header']);
        echo $response['body'];
    }
    private function getAllEvent()
    {
        $result = $this->EventGateway->findAll();
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function getEvent($id)
    {
        $result = $this->EventGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function createEventFromRequest()
    {
        $input = json_decode(file_get_contents('php://input'), true); // Decode the JSON input into an associative array
        if (!$this->validateEvent($input)) {
            return $this->unprocessableEntityResponse();
        }
        $this->EventGateway->insert($input);
        $response['status_code_header'] = 'HTTP/1.1 201 Created';
        $response['body'] = json_encode([
            'message' => 'Person created successfully'
        ]);
        return $response;
    }
    private function updateEventFromRequest($id)
    {
        $result = $this->EventGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $input = (array) json_decode(file_get_contents('php://input'), TRUE);

        if (!$this->validateEvent($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->EventGateway->update($id, $input);

        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode(['msg' => 'update']);

        return $response;
    }
    private function deleteEvent($id)
    {
        $result = $this->EventGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $this->EventGateway->delete($id);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Person deleted successfully'
        ]);
        return $response;
    }
    private function validateEvent($input)
    {
        if (!isset($input)) {
            return false;
        }



        return true;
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