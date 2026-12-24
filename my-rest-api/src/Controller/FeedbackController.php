<?php
namespace Src\Controller;

use Src\TableGateways\FeedbackGateway;

class FeedbackController
{
    private $requestMethod;
    private $feedbackId;
    private $feedbackGateway;

    public function __construct($db, $requestMethod, $feedbackId)
    {
        $this->feedbackGateway = new FeedbackGateway($db);
        $this->requestMethod = $requestMethod;
        $this->feedbackId = $feedbackId;
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->feedbackId
                    ? $this->getFeedback($this->feedbackId)
                    : $this->getAllFeedback();
                break;
            case 'POST':
                $response = $this->createFeedback();
                break;
            case 'PUT':
                $response = $this->updateFeedback($this->feedbackId);
                break;
            case 'DELETE':
                $response = $this->deleteFeedback($this->feedbackId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }

        http_response_code($response['status_code']);
        echo $response['body'];
    }

    private function getAllFeedback()
    {
        return [
            'status_code' => 200,
            'body' => json_encode($this->feedbackGateway->findAll()),
        ];
    }

    private function getFeedback($id)
    {
        $result = $this->feedbackGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        return [
            'status_code' => 200,
            'body' => json_encode($result),
        ];
    }

    private function createFeedback()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateFeedback($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->feedbackGateway->insert($input);

        return [
            'status_code' => 201,
            'body' => json_encode(['message' => 'Feedback created successfully']),
        ];
    }

    private function updateFeedback($id)
    {
        $result = $this->feedbackGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateFeedback($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->feedbackGateway->update($id, $input);

        return [
            'status_code' => 200,
            'body' => json_encode(['message' => 'Feedback updated successfully']),
        ];
    }

    private function deleteFeedback($id)
    {
        $result = $this->feedbackGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        $this->feedbackGateway->delete($id);

        return [
            'status_code' => 200,
            'body' => json_encode(['message' => 'Feedback deleted successfully']),
        ];
    }

    private function validateFeedback($input)
    {
        if (!is_array($input)) {
            return false;
        }

        return isset($input['user_id'])
            && filter_var($input['user_id'], FILTER_VALIDATE_INT) !== false
            && (int) $input['user_id'] > 0
            && isset($input['feedback'])
            && is_string($input['feedback'])
            && trim($input['feedback']) !== '';
    }

    private function notFoundResponse()
    {
        return [
            'status_code' => 404,
            'body' => json_encode(['error' => 'Feedback not found']),
        ];
    }

    private function unprocessableEntityResponse()
    {
        return [
            'status_code' => 422,
            'body' => json_encode(['error' => 'Invalid feedback data']),
        ];
    }
}