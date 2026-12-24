<?php
namespace Src\TableGateways;

use PDO;

class ReciptionJobGateway
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = $this->db->query('SELECT * FROM job_applications');

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}