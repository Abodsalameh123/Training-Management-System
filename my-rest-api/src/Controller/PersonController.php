<?php
namespace Src\Controller;
use Src\TableGateways\PersonGateway;

class PersonController
{
    private $db;
    private $requestMethod;
    private $userId;
    private $personGateway;
    public function __construct($db, $requestMethod, $userId)
    {
        $this->db = $db;
        $this->personGateway = new PersonGateway($this->db);
        $this->requestMethod = $requestMethod;
        $this->userId = $userId;
    }
    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                if ($this->userId) {
                    $response = $this->getPerson($this->userId);
                } else {
                    $response = $this->getAllPersons();
                }
                break;
            case 'POST':
                $response = $this->createPersonFromRequest();
                break;
            case 'PUT':
                $response = $this->updatePersonFromRequest($this->userId);
                break;
            case 'DELETE':
                $response = $this->deletePerson($this->userId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }
        header($response['status_code_header']);
        echo $response['body'];
    }
    private function getAllPersons()
    {
        $result = $this->personGateway->findAll();
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function getPerson($id)
    {
        $result = $this->personGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function createPersonFromRequest()
    {
        $input = json_decode(file_get_contents('php://input'), true); // Decode the JSON input into an associative array
        if (!$this->validatePerson($input)) {
            return $this->unprocessableEntityResponse();
        }
        $this->personGateway->insert($input);
        $response['status_code_header'] = 'HTTP/1.1 201 Created';
        $response['body'] = json_encode([
            'message' => 'Person created successfully'
        ]);
        return $response;
    }
    private function updatePersonFromRequest($id)
    {
        $result = $this->personGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $input = (array) json_decode(file_get_contents('php://input'), TRUE);

        if (!$this->validatePerson($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->personGateway->update($id, $input);

        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode(['msg' => 'update']);

        return $response;
    }
    private function deletePerson($id)
    {
        $result = $this->personGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $this->personGateway->delete($id);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Person deleted successfully'
        ]);
        return $response;
    }
    private function validatePerson($input)
    {
        if (!isset($input['name'])) {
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