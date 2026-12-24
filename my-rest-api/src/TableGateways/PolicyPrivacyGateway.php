<?php
namespace Src\TableGateways;

use PDO;

class PolicyPrivacyGateway
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = $this->db->query("
            SELECT id, title
            FROM policy_privacy
        ");

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $statement = $this->db->prepare("
            SELECT id, title
            FROM policy_privacy
            WHERE id = :id
        ");
        $statement->execute(['id' => (int) $id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function insert(array $input)
    {
        $statement = $this->db->prepare("
            INSERT INTO policy_privacy (title)
            VALUES (:title)
        ");
        $statement->execute(['title' => $input['title']]);

        return $statement->rowCount();
    }

    public function update($id, array $input)
    {
        $statement = $this->db->prepare("
            UPDATE policy_privacy
            SET title = :title
            WHERE id = :id
        ");
        $statement->execute([
            'id' => (int) $id,
            'title' => $input['title'],
        ]);

        return $statement->rowCount();
    }

    public function delete($id)
    {
        $statement = $this->db->prepare("
            DELETE FROM policy_privacy
            WHERE id = :id
        ");
        $statement->execute(['id' => (int) $id]);

        return $statement->rowCount();
    }
}
