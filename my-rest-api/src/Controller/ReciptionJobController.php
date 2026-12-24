<?php
namespace Src\Controller;

use Src\TableGateways\ReciptionJobGateway;

class ReciptionJobController
{
    private $requestMethod;
    private $reciptionJobGateway;

    public function __construct($db, $requestMethod)
    {
        $this->reciptionJobGateway = new ReciptionJobGateway($db);
        $this->requestMethod = $requestMethod;
    }

    public function processRequest()
    {
        if ($this->requestMethod !== 'GET') {
            header('Allow: GET');
            http_response_code(405);
            echo json_encode(['message' => 'Method not allowed']);
            return;
        }

        http_response_code(200);
        echo json_encode($this->reciptionJobGateway->findAll());
    }
}