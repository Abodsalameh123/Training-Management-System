<?php
namespace Src\Controller;

use Src\TableGateways\PolicyPrivacyGateway;

class PolicyPrivacyController
{
    private $requestMethod;
    private $policyPrivacyId;
    private $policyPrivacyGateway;

    public function __construct($db, $requestMethod, $policyPrivacyId)
    {
        $this->policyPrivacyGateway = new PolicyPrivacyGateway($db);
        $this->requestMethod = $requestMethod;
        $this->policyPrivacyId = $policyPrivacyId;
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->policyPrivacyId
                    ? $this->getPolicyPrivacy($this->policyPrivacyId)
                    : $this->getAllPolicyPrivacy();
                break;
            case 'POST':
                $response = $this->createPolicyPrivacy();
                break;
            case 'PUT':
                $response = $this->updatePolicyPrivacy($this->policyPrivacyId);
                break;
            case 'DELETE':
                $response = $this->deletePolicyPrivacy($this->policyPrivacyId);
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

    private function getAllPolicyPrivacy()
    {
        return [
            'status_code' => 200,
            'body' => json_encode($this->policyPrivacyGateway->findAll()),
        ];
    }

    private function getPolicyPrivacy($id)
    {
        $result = $this->policyPrivacyGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        return [
            'status_code' => 200,
            'body' => json_encode($result),
        ];
    }

    private function createPolicyPrivacy()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateInput($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->policyPrivacyGateway->insert($input);

        return [
            'status_code' => 201,
            'body' => json_encode(['message' => 'Policy privacy created successfully']),
        ];
    }

    private function updatePolicyPrivacy($id)
    {
        if (!$id || !$this->policyPrivacyGateway->find($id)) {
            return $this->notFoundResponse();
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$this->validateInput($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->policyPrivacyGateway->update($id, $input);

        return [
            'status_code' => 200,
            'body' => json_encode(['message' => 'Policy privacy updated successfully']),
        ];
    }

    private function deletePolicyPrivacy($id)
    {
        if (!$id || !$this->policyPrivacyGateway->find($id)) {
            return $this->notFoundResponse();
        }

        $this->policyPrivacyGateway->delete($id);

        return [
            'status_code' => 200,
            'body' => json_encode(['message' => 'Policy privacy deleted successfully']),
        ];
    }

    private function validateInput($input)
    {
        return is_array($input)
            && isset($input['title'])
            && is_string($input['title'])
            && trim($input['title']) !== ''
            && preg_match('/\A.{1,255}\z/us', $input['title']) === 1;
    }

    private function notFoundResponse()
    {
        return [
            'status_code' => 404,
            'body' => json_encode(['error' => 'Policy privacy not found']),
        ];
    }

    private function unprocessableEntityResponse()
    {
        return [
            'status_code' => 422,
            'body' => json_encode(['error' => 'Invalid title']),
        ];
    }
}
