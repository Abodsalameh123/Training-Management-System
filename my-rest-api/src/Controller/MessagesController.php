<?php
namespace Src\Controller;

use Src\TableGateways\MessagesGateway;

class MessagesController
{
    private $requestMethod;
    private $messageId;
    private $messagesGateway;

    public function __construct($db, $requestMethod, $messageId)
    {
        $this->messagesGateway = new MessagesGateway($db);
        $this->requestMethod = $requestMethod;
        $this->messageId = $messageId;
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->messageId
                    ? $this->getMessage($this->messageId)
                    : $this->getAllMessages();
                break;
            case 'POST':
                $response = $this->createMessage();
                break;
            case 'PUT':
                $response = $this->updateMessage($this->messageId);
                break;
            case 'DELETE':
                $response = $this->deleteMessage($this->messageId);
                break;
            default:
                $response = [
                    'status_code' => 405,
                    'body' => json_encode(['error' => 'Method not allowed']),
                ];
                break;
        }

        http_response_code($response['status_code']);
        header('Content-Type: application/json; charset=UTF-8');
        echo $response['body'];
    }

    private function getAllMessages()
    {
        return [
            'status_code' => 200,
            'body' => json_encode($this->messagesGateway->findAll()),
        ];
    }

    private function getMessage($id)
    {
        $result = $this->messagesGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        return [
            'status_code' => 200,
            'body' => json_encode($result),
        ];
    }

    private function createMessage()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateInput($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->messagesGateway->insert($input);

        return [
            'status_code' => 201,
            'body' => json_encode(['message' => 'Message created successfully']),
        ];
    }

    private function updateMessage($id)
    {
        if (!$id || !$this->messagesGateway->find($id)) {
            return $this->notFoundResponse();
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateInput($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->messagesGateway->update($id, $input);

        return [
            'status_code' => 200,
            'body' => json_encode(['message' => 'Message updated successfully']),
        ];
    }

    private function deleteMessage($id)
    {
        if (!$id || !$this->messagesGateway->find($id)) {
            return $this->notFoundResponse();
        }

        $this->messagesGateway->delete($id);

        return [
            'status_code' => 200,
            'body' => json_encode(['message' => 'Message deleted successfully']),
        ];
    }

    private function validateInput($input)
    {
        if (
            !is_array($input) ||
            !isset($input['message']) ||
            !is_string($input['message']) ||
            trim($input['message']) === '' ||
            !isset($input['receiver_type']) ||
            !in_array($input['receiver_type'], ['single', 'all'], true)
        ) {
            return false;
        }

        $userId = $input['user_id'] ?? null;
        if ($userId === null) {
            return true;
        }

        return (is_int($userId) || is_string($userId))
            && filter_var($userId, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0],
            ]) !== false;
    }

    private function notFoundResponse()
    {
        return [
            'status_code' => 404,
            'body' => json_encode(['error' => 'Message not found']),
        ];
    }

    private function unprocessableEntityResponse()
    {
        return [
            'status_code' => 422,
            'body' => json_encode(['error' => 'Invalid message data']),
        ];
    }
}
